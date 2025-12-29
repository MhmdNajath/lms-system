<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Payment Gateway Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure the payment gateway settings for your application.
    | Both Stripe and Razorpay are supported for processing payments.
    |
    */

    'default_gateway' => env('PAYMENT_GATEWAY', 'stripe'),

    'stripe' => [
        'key' => env('STRIPE_KEY'),
        'secret' => env('STRIPE_SECRET'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET'),
        'currency' => 'usd',
    ],

    'razorpay' => [
        'key' => env('RAZORPAY_KEY'),
        'secret' => env('RAZORPAY_SECRET'),
        'webhook_secret' => env('RAZORPAY_WEBHOOK_SECRET'),
        'currency' => 'INR',
    ],

    /*
    |--------------------------------------------------------------------------
    | Supported Payment Gateways
    |--------------------------------------------------------------------------
    */

    'gateways' => [
        'stripe' => [
            'name' => 'Stripe',
            'enabled' => !empty(env('STRIPE_KEY')) && !empty(env('STRIPE_SECRET')),
        ],
        'razorpay' => [
            'name' => 'Razorpay',
            'enabled' => !empty(env('RAZORPAY_KEY')) && !empty(env('RAZORPAY_SECRET')),
        ],
    ],

];
