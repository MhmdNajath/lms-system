@extends('layouts.admin')

@section('title', 'Checkout - ' . $course->title)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('student.courses.show', $course) }}" class="text-blue-600 hover:text-blue-800 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Course
        </a>
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Payment Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">Complete Your Purchase</h2>

                <!-- Course Details -->
                <div class="border-b border-gray-200 pb-6 mb-6">
                    <div class="flex gap-4">
                        @if($course->thumbnail)
                            <img
                                src="{{ Storage::url($course->thumbnail) }}"
                                alt="{{ $course->title }}"
                                class="w-24 h-24 object-cover rounded"
                            >
                        @endif
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">{{ $course->title }}</h3>
                            <p class="text-sm text-gray-600 mb-2">by {{ $course->instructor->name }}</p>
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                                {{ $course->lessons->count() }} Lessons
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Gateway Selection -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Select Payment Method</h3>

                    <form action="{{ route('student.payment.process', $course) }}" method="POST" id="payment-form">
                        @csrf

                        <div class="space-y-3">
                            @foreach($gateways as $key => $name)
                                <label class="flex items-center p-4 border-2 border-gray-200 rounded-lg cursor-pointer hover:border-blue-500 transition">
                                    <input
                                        type="radio"
                                        name="gateway"
                                        value="{{ $key }}"
                                        class="w-5 h-5 text-blue-600"
                                        {{ ($key === 'demo' || $loop->first) ? 'checked' : '' }}
                                    >
                                    <div class="ml-4 flex-1">
                                        <div class="flex items-center justify-between">
                                            <span class="font-semibold text-gray-800">{{ $name }}</span>
                                            @if($key === 'stripe')
                                                <div class="flex gap-2">
                                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/b/ba/Stripe_Logo%2C_revised_2016.svg/512px-Stripe_Logo%2C_revised_2016.svg.png" alt="Stripe" class="h-6">
                                                </div>
                                            @elseif($key === 'razorpay')
                                                <div class="flex gap-2">
                                                    <img src="https://razorpay.com/assets/razorpay-glyph.svg" alt="Razorpay" class="h-6">
                                                </div>
                                            @endif
                                        </div>
                                        <p class="text-sm text-gray-600 mt-1">
                                            @if($key === 'stripe')
                                                Secure payment with credit/debit cards
                                            @elseif($key === 'razorpay')
                                                UPI, Cards, NetBanking, and Wallets
                                            @elseif($key === 'demo')
                                                Free demo payment for testing (Development only)
                                            @endif
                                        </p>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        @error('gateway')
                            <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                        @enderror

                        <button
                            type="submit"
                            id="payment-submit-btn"
                            class="btn-pulse w-full mt-6 px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <span id="btn-text">Proceed to Payment</span>
                            <span id="btn-loading" class="hidden">Processing...</span>
                        </button>
                    </form>
                </div>

                <!-- Debug Info (only in local env) -->
                @if(config('app.env') === 'local')
                    <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg text-sm">
                        <p class="font-semibold text-yellow-800 mb-2">Debug Info:</p>
                        <p class="text-yellow-700">Form Action: {{ route('student.payment.process', $course) }}</p>
                        <p class="text-yellow-700">Available Gateways: {{ implode(', ', array_keys($gateways)) }}</p>
                        <p class="text-yellow-700">CSRF Token: {{ csrf_token() }}</p>
                    </div>
                @endif

                <!-- Security Notice -->
                <div class="flex items-start gap-3 p-4 bg-gray-50 rounded-lg">
                    <svg class="w-6 h-6 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <div>
                        <p class="font-semibold text-gray-800">Secure Payment</p>
                        <p class="text-sm text-gray-600">Your payment information is encrypted and secure. We never store your card details.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm p-6 sticky top-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Order Summary</h3>

                <div class="space-y-3 mb-6">
                    <div class="flex justify-between text-gray-600">
                        <span>Course Price</span>
                        <span class="font-semibold">${{ number_format($course->price, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Tax</span>
                        <span class="font-semibold">$0.00</span>
                    </div>
                </div>

                <div class="border-t border-gray-200 pt-4 mb-6">
                    <div class="flex justify-between">
                        <span class="text-lg font-semibold text-gray-800">Total</span>
                        <span class="text-2xl font-bold text-blue-600">${{ number_format($course->price, 2) }}</span>
                    </div>
                </div>

                <!-- What You'll Get -->
                <div class="border-t border-gray-200 pt-4">
                    <h4 class="font-semibold text-gray-800 mb-3">What You'll Get:</h4>
                    <ul class="space-y-2 text-sm text-gray-600">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Lifetime access to course
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            {{ $course->lessons->count() }} lessons
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Progress tracking
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            Certificate of completion
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('payment-form');
    const submitBtn = document.getElementById('payment-submit-btn');
    const btnText = document.getElementById('btn-text');
    const btnLoading = document.getElementById('btn-loading');

    form.addEventListener('submit', function(e) {
        console.log('Form submitted');

        // Disable button and show loading state
        submitBtn.disabled = true;
        btnText.classList.add('hidden');
        btnLoading.classList.remove('hidden');

        // Log selected gateway
        const selectedGateway = form.querySelector('input[name="gateway"]:checked');
        console.log('Selected gateway:', selectedGateway ? selectedGateway.value : 'none');

        // Allow form to submit normally
        return true;
    });

    console.log('Payment form initialized');
});
</script>
@endsection
