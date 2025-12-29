<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\Course;
use App\Models\User;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Razorpay\Api\Api as RazorpayApi;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PaymentService
{
    protected $gateway;

    public function __construct($gateway = null)
    {
        $this->gateway = $gateway ?? config('payment.default_gateway');
    }

    /**
     * Create a payment session for a course
     */
    public function createPaymentSession(Course $course, User $user, $gateway = null)
    {
        $gateway = $gateway ?? $this->gateway;

        try {
            switch ($gateway) {
                case 'stripe':
                    return $this->createStripeSession($course, $user);
                case 'razorpay':
                    return $this->createRazorpayOrder($course, $user);
                default:
                    throw new \Exception('Unsupported payment gateway');
            }
        } catch (\Exception $e) {
            Log::error('Payment session creation failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Create Stripe checkout session
     */
    protected function createStripeSession(Course $course, User $user)
    {
        Stripe::setApiKey(config('payment.stripe.secret'));

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => config('payment.stripe.currency'),
                    'product_data' => [
                        'name' => $course->title,
                        'description' => $course->description,
                        'images' => $course->thumbnail ? [url(Storage::url($course->thumbnail))] : [],
                    ],
                    'unit_amount' => $course->price * 100, // Convert to cents
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('student.payment.success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('student.payment.cancel', ['course' => $course->id]),
            'customer_email' => $user->email,
            'metadata' => [
                'course_id' => $course->id,
                'user_id' => $user->id,
            ],
        ]);

        // Create pending payment record
        Payment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'transaction_id' => $session->id,
            'amount' => $course->price,
            'currency' => config('payment.stripe.currency'),
            'payment_status' => 'pending',
            'payment_method' => 'stripe',
            'payment_details' => [
                'session_id' => $session->id,
            ],
        ]);

        return [
            'gateway' => 'stripe',
            'session_id' => $session->id,
            'url' => $session->url,
        ];
    }

    /**
     * Create Razorpay order
     */
    protected function createRazorpayOrder(Course $course, User $user)
    {
        $api = new RazorpayApi(
            config('payment.razorpay.key'),
            config('payment.razorpay.secret')
        );

        $order = $api->order->create([
            'amount' => $course->price * 100, // Convert to paise
            'currency' => config('payment.razorpay.currency'),
            'receipt' => 'course_' . $course->id . '_user_' . $user->id . '_' . time(),
            'notes' => [
                'course_id' => $course->id,
                'user_id' => $user->id,
                'course_title' => $course->title,
            ],
        ]);

        // Create pending payment record
        Payment::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'transaction_id' => $order->id,
            'amount' => $course->price,
            'currency' => config('payment.razorpay.currency'),
            'payment_status' => 'pending',
            'payment_method' => 'razorpay',
            'payment_details' => [
                'order_id' => $order->id,
            ],
        ]);

        return [
            'gateway' => 'razorpay',
            'order_id' => $order->id,
            'amount' => $order->amount,
            'currency' => $order->currency,
            'key' => config('payment.razorpay.key'),
        ];
    }

    /**
     * Verify Stripe payment
     */
    public function verifyStripePayment($sessionId)
    {
        try {
            Stripe::setApiKey(config('payment.stripe.secret'));
            $session = StripeSession::retrieve($sessionId);

            if ($session->payment_status === 'paid') {
                $payment = Payment::where('transaction_id', $sessionId)->first();

                if ($payment) {
                    $payment->update([
                        'payment_status' => 'completed',
                        'paid_at' => now(),
                        'payment_details' => array_merge($payment->payment_details ?? [], [
                            'payment_intent' => $session->payment_intent,
                            'customer' => $session->customer,
                        ]),
                    ]);

                    return $payment;
                }
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Stripe payment verification failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Verify Razorpay payment
     */
    public function verifyRazorpayPayment($paymentId, $orderId, $signature)
    {
        try {
            $api = new RazorpayApi(
                config('payment.razorpay.key'),
                config('payment.razorpay.secret')
            );

            // Verify signature
            $attributes = [
                'razorpay_order_id' => $orderId,
                'razorpay_payment_id' => $paymentId,
                'razorpay_signature' => $signature,
            ];

            $api->utility->verifyPaymentSignature($attributes);

            // Update payment record
            $payment = Payment::where('transaction_id', $orderId)->first();

            if ($payment) {
                $razorpayPayment = $api->payment->fetch($paymentId);

                $payment->update([
                    'payment_status' => 'completed',
                    'paid_at' => now(),
                    'payment_details' => array_merge($payment->payment_details ?? [], [
                        'payment_id' => $paymentId,
                        'signature' => $signature,
                        'method' => $razorpayPayment->method,
                    ]),
                ]);

                return $payment;
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Razorpay payment verification failed: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get available payment gateways
     */
    public static function getAvailableGateways()
    {
        $gateways = [];

        foreach (config('payment.gateways') as $key => $gateway) {
            if ($gateway['enabled']) {
                $gateways[$key] = $gateway['name'];
            }
        }

        return $gateways;
    }
}
