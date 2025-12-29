@extends('layouts.admin')

@section('title', 'Payment History')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Payment History</h2>
    <p class="text-gray-600 mt-1">View all your course purchases and transactions</p>
</div>

@if($payments->count() > 0)
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transaction ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $payment->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="font-semibold text-gray-800">{{ $payment->course->title }}</div>
                                <div class="text-gray-500 text-xs">by {{ $payment->course->instructor->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-600">
                                {{ Str::limit($payment->transaction_id, 20) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-800">
                                {{ strtoupper($payment->currency) }} {{ number_format($payment->amount, 2) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2 py-1 text-xs font-medium rounded
                                    {{ $payment->payment_method === 'stripe' ? 'bg-purple-100 text-purple-800' : '' }}
                                    {{ $payment->payment_method === 'razorpay' ? 'bg-blue-100 text-blue-800' : '' }}">
                                    {{ ucfirst($payment->payment_method) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($payment->payment_status === 'completed')
                                    <span class="px-2 py-1 text-xs font-medium rounded bg-green-100 text-green-800">
                                        Completed
                                    </span>
                                @elseif($payment->payment_status === 'pending')
                                    <span class="px-2 py-1 text-xs font-medium rounded bg-yellow-100 text-yellow-800">
                                        Pending
                                    </span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium rounded bg-red-100 text-red-800">
                                        Failed
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                @if($payment->payment_status === 'completed')
                                    <a href="{{ route('student.courses.learn', $payment->course) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium">
                                        View Course
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $payments->links() }}
    </div>
@else
    <!-- Empty State -->
    <div class="bg-white rounded-lg shadow-sm p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
        </svg>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">No payment history</h3>
        <p class="text-gray-600 mb-6">You haven't made any course purchases yet</p>
        <a href="{{ route('student.courses.index') }}" class="btn-pulse inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            Browse Courses
        </a>
    </div>
@endif
@endsection
