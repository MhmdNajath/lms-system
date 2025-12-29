<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Show checkout page
     */
    public function checkout(Course $course)
    {
        // Check if course is paid
        if ($course->is_free) {
            return redirect()->route('student.courses.show', $course)
                ->with('error', 'This course is free. No payment required.');
        }

        // Check if already enrolled
        $existingEnrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if ($existingEnrollment) {
            return redirect()->route('student.courses.learn', $course)
                ->with('info', 'You are already enrolled in this course.');
        }

        // Get available payment gateways
        $gateways = PaymentService::getAvailableGateways();

        // For demo/development: Allow proceeding without configured gateways
        if (empty($gateways) && config('app.env') === 'local') {
            $gateways = [
                'demo' => 'Demo Payment (Development Only)'
            ];
        }

        if (empty($gateways)) {
            return redirect()->route('student.courses.show', $course)
                ->with('error', 'Payment gateways are not configured. Please contact support.');
        }

        return view('student.payment.checkout', compact('course', 'gateways'));
    }

    /**
     * Process payment
     */
    public function process(Request $request, Course $course)
    {
        // Log that we reached this method
        Log::info('Payment process method called', [
            'course_id' => $course->id,
            'user_id' => Auth::id(),
            'gateway' => $request->input('gateway')
        ]);

        $request->validate([
            'gateway' => 'required|in:stripe,razorpay,demo',
        ]);

        try {
            $user = Auth::user();
            $gateway = $request->gateway;

            Log::info('Processing payment', ['gateway' => $gateway]);

            // Demo mode for development (no real payment)
            if ($gateway === 'demo' && config('app.env') === 'local') {
                Log::info('Demo payment initiated');

                // Create a fake completed payment record
                $payment = Payment::create([
                    'user_id' => $user->id,
                    'course_id' => $course->id,
                    'transaction_id' => 'DEMO_' . time() . '_' . $user->id,
                    'amount' => $course->price,
                    'currency' => 'USD',
                    'payment_status' => 'completed',
                    'payment_method' => 'demo',
                    'payment_details' => [
                        'mode' => 'development',
                        'note' => 'This is a demo payment for testing purposes'
                    ],
                    'paid_at' => now(),
                ]);

                Log::info('Demo payment created', ['payment_id' => $payment->id]);

                // Create enrollment
                $this->createEnrollment($payment);

                Log::info('Enrollment created');

                return redirect()->route('student.courses.learn', $course)
                    ->with('success', 'Demo payment completed! You are now enrolled in the course.');
            }

            // Create payment session
            $session = $this->paymentService->createPaymentSession($course, $user, $gateway);

            if ($gateway === 'stripe') {
                // Redirect to Stripe checkout
                return redirect($session['url']);
            } elseif ($gateway === 'razorpay') {
                // Return Razorpay details for frontend
                return view('student.payment.razorpay', compact('course', 'session'));
            }
        } catch (\Exception $e) {
            Log::error('Payment process failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Payment processing failed. Please try again.');
        }
    }

    /**
     * Handle successful payment
     */
    public function success(Request $request)
    {
        try {
            $sessionId = $request->query('session_id');

            if (!$sessionId) {
                return redirect()->route('student.dashboard')
                    ->with('error', 'Invalid payment session.');
            }

            // Verify Stripe payment
            $payment = $this->paymentService->verifyStripePayment($sessionId);

            if ($payment) {
                // Create enrollment
                $this->createEnrollment($payment);

                return redirect()->route('student.courses.learn', $payment->course)
                    ->with('success', 'Payment successful! Welcome to the course.');
            }

            return redirect()->route('student.dashboard')
                ->with('error', 'Payment verification failed.');
        } catch (\Exception $e) {
            Log::error('Payment success handler failed: ' . $e->getMessage());
            return redirect()->route('student.dashboard')
                ->with('error', 'An error occurred while processing your payment.');
        }
    }

    /**
     * Handle Razorpay payment verification
     */
    public function razorpayVerify(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        try {
            $payment = $this->paymentService->verifyRazorpayPayment(
                $request->razorpay_payment_id,
                $request->razorpay_order_id,
                $request->razorpay_signature
            );

            if ($payment) {
                // Create enrollment
                $this->createEnrollment($payment);

                return response()->json([
                    'success' => true,
                    'redirect' => route('student.courses.learn', $payment->course),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed.',
            ], 400);
        } catch (\Exception $e) {
            Log::error('Razorpay verification failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed.',
            ], 400);
        }
    }

    /**
     * Handle cancelled payment
     */
    public function cancel(Course $course)
    {
        return redirect()->route('student.courses.show', $course)
            ->with('warning', 'Payment was cancelled. You can try again when ready.');
    }

    /**
     * Create enrollment after successful payment
     */
    protected function createEnrollment(Payment $payment)
    {
        DB::transaction(function () use ($payment) {
            // Create enrollment
            Enrollment::firstOrCreate(
                [
                    'user_id' => $payment->user_id,
                    'course_id' => $payment->course_id,
                ],
                [
                    'progress_percentage' => 0,
                ]
            );

            // Update enrolled count
            $payment->course->increment('enrolled_count');
        });
    }

    /**
     * Show payment history
     */
    public function history()
    {
        $payments = Payment::where('user_id', Auth::id())
            ->with('course')
            ->latest()
            ->paginate(15);

        return view('student.payment.history', compact('payments'));
    }
}
