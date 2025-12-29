@extends('layouts.admin')

@section('title', 'Complete Payment - ' . $course->title)

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-sm p-8 text-center">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Complete Your Payment</h2>
        <p class="text-gray-600 mb-6">Click the button below to proceed with Razorpay payment</p>

        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
            <p class="text-sm text-gray-600 mb-2">Course</p>
            <p class="text-lg font-semibold text-gray-800">{{ $course->title }}</p>
            <p class="text-2xl font-bold text-blue-600 mt-2">₹{{ number_format($session['amount'] / 100, 2) }}</p>
        </div>

        <button
            id="rzp-button"
            class="btn-pulse px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition"
        >
            Pay Now with Razorpay
        </button>

        <p class="text-sm text-gray-500 mt-4">
            <a href="{{ route('student.courses.show', $course) }}" class="text-blue-600 hover:text-blue-800">
                Cancel and go back
            </a>
        </p>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    var options = {
        "key": "{{ $session['key'] }}",
        "amount": "{{ $session['amount'] }}",
        "currency": "{{ $session['currency'] }}",
        "name": "{{ config('app.name') }}",
        "description": "{{ $course->title }}",
        "order_id": "{{ $session['order_id'] }}",
        @if($course->thumbnail)
        "image": "{{ url(Storage::url($course->thumbnail)) }}",
        @endif
        "handler": function (response) {
            // Send payment details to server for verification
            fetch("{{ route('student.payment.razorpay.verify') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    razorpay_payment_id: response.razorpay_payment_id,
                    razorpay_order_id: response.razorpay_order_id,
                    razorpay_signature: response.razorpay_signature
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    alert('Payment verification failed. Please contact support.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred. Please contact support.');
            });
        },
        "prefill": {
            "name": "{{ auth()->user()->name }}",
            "email": "{{ auth()->user()->email }}"
        },
        "theme": {
            "color": "#2563eb"
        },
        "modal": {
            "ondismiss": function() {
                window.location.href = "{{ route('student.payment.cancel', $course) }}";
            }
        }
    };

    var rzp = new Razorpay(options);

    document.getElementById('rzp-button').onclick = function(e) {
        rzp.open();
        e.preventDefault();
    }

    // Auto-open payment modal
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(function() {
            rzp.open();
        }, 500);
    });
</script>
@endsection
