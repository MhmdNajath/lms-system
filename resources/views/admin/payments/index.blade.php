@extends('layouts.admin')

@section('title', 'Payments Management')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Payments Management</h2>
    <p class="text-gray-600 mt-1">Monitor and manage all course payments</p>
</div>

<!-- Statistics -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <x-stat-card
        title="Total Revenue"
        :value="'$' . number_format($stats['total_revenue'], 2)"
        icon="currency-dollar"
        color="green"
    />
    <x-stat-card
        title="Completed Payments"
        :value="$stats['total_payments']"
        icon="check-circle"
        color="blue"
    />
    <x-stat-card
        title="Pending Payments"
        :value="$stats['pending_payments']"
        icon="clock"
        color="yellow"
    />
    <x-stat-card
        title="Failed Payments"
        :value="$stats['failed_payments']"
        icon="x-circle"
        color="red"
    />
</div>

<!-- Filters -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <form method="GET" action="{{ route('admin.payments.index') }}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ request('search') }}"
                    placeholder="Search by transaction ID, user, or course..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>

            <!-- Status Filter -->
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select
                    name="status"
                    id="status"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                    <option value="">All Status</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>

            <!-- Payment Method Filter -->
            <div>
                <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">Method</label>
                <select
                    name="payment_method"
                    id="payment_method"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                    <option value="">All Methods</option>
                    <option value="stripe" {{ request('payment_method') === 'stripe' ? 'selected' : '' }}>Stripe</option>
                    <option value="razorpay" {{ request('payment_method') === 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                </select>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-pulse px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Apply Filters
            </button>
            <a href="{{ route('admin.payments.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                Clear
            </a>
        </div>
    </form>
</div>

<!-- Payments Table -->
@if($payments->count() > 0)
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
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
                                <div>{{ $payment->created_at->format('M d, Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $payment->created_at->format('h:i A') }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="font-semibold text-gray-800">{{ $payment->user->name }}</div>
                                <div class="text-gray-500 text-xs">{{ $payment->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="font-semibold text-gray-800">{{ Str::limit($payment->course->title, 30) }}</div>
                                <div class="text-gray-500 text-xs">by {{ $payment->course->instructor->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-600">
                                {{ Str::limit($payment->transaction_id, 15) }}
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
                                <a href="{{ route('admin.payments.show', $payment) }}"
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    View Details
                                </a>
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
        <h3 class="text-lg font-semibold text-gray-800 mb-2">No payments found</h3>
        <p class="text-gray-600">No payment records match your filters</p>
    </div>
@endif
@endsection
