@extends('layouts.admin')

@section('title', 'Payment Details')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.payments.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center mb-4">
        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
        </svg>
        Back to Payments
    </a>
    <h2 class="text-2xl font-bold text-gray-800">Payment Details</h2>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Main Details -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Payment Info -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Payment Information</h3>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Transaction ID</p>
                    <p class="font-mono text-sm text-gray-800">{{ $payment->transaction_id }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-600 mb-1">Status</p>
                    <div>
                        @if($payment->payment_status === 'completed')
                            <span class="px-3 py-1 text-sm font-medium rounded bg-green-100 text-green-800">
                                Completed
                            </span>
                        @elseif($payment->payment_status === 'pending')
                            <span class="px-3 py-1 text-sm font-medium rounded bg-yellow-100 text-yellow-800">
                                Pending
                            </span>
                        @else
                            <span class="px-3 py-1 text-sm font-medium rounded bg-red-100 text-red-800">
                                Failed
                            </span>
                        @endif
                    </div>
                </div>

                <div>
                    <p class="text-sm text-gray-600 mb-1">Amount</p>
                    <p class="text-lg font-bold text-gray-800">{{ strtoupper($payment->currency) }} {{ number_format($payment->amount, 2) }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-600 mb-1">Payment Method</p>
                    <span class="px-3 py-1 text-sm font-medium rounded
                        {{ $payment->payment_method === 'stripe' ? 'bg-purple-100 text-purple-800' : '' }}
                        {{ $payment->payment_method === 'razorpay' ? 'bg-blue-100 text-blue-800' : '' }}">
                        {{ ucfirst($payment->payment_method) }}
                    </span>
                </div>

                <div>
                    <p class="text-sm text-gray-600 mb-1">Date Created</p>
                    <p class="text-sm text-gray-800">{{ $payment->created_at->format('M d, Y h:i A') }}</p>
                </div>

                @if($payment->paid_at)
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Date Completed</p>
                        <p class="text-sm text-gray-800">{{ $payment->paid_at->format('M d, Y h:i A') }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Student Info -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Student Information</h3>

            <div class="flex items-center gap-4">
                @if($payment->user->profile_photo_path)
                    <img src="{{ Storage::url($payment->user->profile_photo_path) }}"
                         alt="{{ $payment->user->name }}"
                         class="w-16 h-16 rounded-full object-cover">
                @else
                    <div class="w-16 h-16 bg-gray-200 rounded-full flex items-center justify-center">
                        <span class="text-2xl font-semibold text-gray-600">
                            {{ substr($payment->user->name, 0, 1) }}
                        </span>
                    </div>
                @endif

                <div>
                    <p class="font-semibold text-gray-800">{{ $payment->user->name }}</p>
                    <p class="text-sm text-gray-600">{{ $payment->user->email }}</p>
                    <a href="{{ route('admin.users.show', $payment->user) }}"
                       class="text-sm text-blue-600 hover:text-blue-800 mt-1 inline-block">
                        View Profile →
                    </a>
                </div>
            </div>
        </div>

        <!-- Course Info -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Course Information</h3>

            <div class="flex gap-4">
                @if($payment->course->thumbnail)
                    <img src="{{ Storage::url($payment->course->thumbnail) }}"
                         alt="{{ $payment->course->title }}"
                         class="w-24 h-24 object-cover rounded">
                @endif

                <div class="flex-1">
                    <h4 class="font-semibold text-gray-800 mb-1">{{ $payment->course->title }}</h4>
                    <p class="text-sm text-gray-600 mb-2">by {{ $payment->course->instructor->name }}</p>
                    <div class="flex items-center gap-4 text-sm text-gray-600">
                        <span>{{ $payment->course->lessons->count() }} Lessons</span>
                        <span>{{ ucfirst($payment->course->level) }}</span>
                    </div>
                    <a href="{{ route('admin.courses.show', $payment->course) }}"
                       class="text-sm text-blue-600 hover:text-blue-800 mt-2 inline-block">
                        View Course →
                    </a>
                </div>
            </div>
        </div>

        <!-- Payment Details (JSON) -->
        @if($payment->payment_details)
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Technical Details</h3>
                <div class="bg-gray-50 rounded p-4 overflow-auto">
                    <pre class="text-xs text-gray-700">{{ json_encode($payment->payment_details, JSON_PRETTY_PRINT) }}</pre>
                </div>
            </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1">
        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>

            <div class="space-y-2">
                <a href="{{ route('admin.users.show', $payment->user) }}"
                   class="block w-full px-4 py-2 bg-blue-600 text-white text-center rounded-lg hover:bg-blue-700 transition">
                    View Student
                </a>
                <a href="{{ route('admin.courses.show', $payment->course) }}"
                   class="btn-pulse block w-full px-4 py-2 bg-blue-600 text-white text-center rounded-lg hover:bg-blue-700 transition">
                    View Course
                </a>
            </div>
        </div>

        <!-- Timeline -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Timeline</h3>

            <div class="space-y-4">
                <div class="flex gap-3">
                    <div class="flex-shrink-0 w-2 h-2 bg-blue-600 rounded-full mt-2"></div>
                    <div>
                        <p class="text-sm font-medium text-gray-800">Payment Initiated</p>
                        <p class="text-xs text-gray-600">{{ $payment->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>

                @if($payment->paid_at)
                    <div class="flex gap-3">
                        <div class="flex-shrink-0 w-2 h-2 bg-green-600 rounded-full mt-2"></div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Payment Completed</p>
                            <p class="text-xs text-gray-600">{{ $payment->paid_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
