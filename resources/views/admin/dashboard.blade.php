@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
<style>
    @keyframes slideInFromLeft {
        0% {
            opacity: 0;
            transform: translateX(-50px);
        }
        100% {
            opacity: 1;
            transform: translateX(0);
        }
    }

    @keyframes fadeInUp {
        0% {
            opacity: 0;
            transform: translateY(20px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes wave {
        0%, 100% {
            transform: rotate(0deg);
        }
        25% {
            transform: rotate(20deg);
        }
        75% {
            transform: rotate(-20deg);
        }
    }

    @keyframes pulse-glow {
        0%, 100% {
            text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
        }
        50% {
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.6);
        }
    }

    .animate-slide-in {
        animation: slideInFromLeft 0.8s ease-out;
    }

    .animate-fade-up {
        animation: fadeInUp 0.8s ease-out 0.3s both;
    }

    .animate-wave {
        display: inline-block;
        animation: wave 1s ease-in-out infinite;
        transform-origin: 70% 70%;
    }

    .animate-pulse-glow {
        animation: pulse-glow 2s ease-in-out infinite;
    }
</style>

<div class="space-y-8">
    <!-- Welcome Header - Professional Design -->
    <div class="bg-white rounded-2xl shadow-md border border-gray-200 p-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Welcome back, Admin! <span class="text-2xl">👋</span>
                </h1>
                <p class="text-gray-600 text-base">Here's what's happening with your LMS today</p>
            </div>
            <div class="hidden md:block">
                <div class="flex items-center space-x-4">
                    <div class="text-right px-4 py-2 bg-gray-50 rounded-lg border border-gray-200">
                        <p class="text-xs text-gray-500 font-medium">Today's Date</p>
                        <p class="text-lg font-semibold text-gray-900">{{ now()->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Primary Stats Grid - Professional Design -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <div class="bg-white rounded-xl shadow-md border border-gray-200 p-6 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-blue-50 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div class="text-right">
                    <p class="text-gray-500 text-xs font-medium uppercase tracking-wide">Total</p>
                    <p class="text-4xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
                </div>
            </div>
            <p class="text-gray-600 text-sm font-medium">Platform Users</p>
            <div class="mt-2 flex items-center">
                <span class="text-xs text-blue-600 font-semibold">● Active</span>
            </div>
        </div>

        <!-- Total Courses -->
        <div class="bg-white rounded-xl shadow-md border border-gray-200 p-6 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-indigo-50 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <div class="text-right">
                    <p class="text-gray-500 text-xs font-medium uppercase tracking-wide">Total</p>
                    <p class="text-4xl font-bold text-gray-900">{{ $stats['total_courses'] }}</p>
                </div>
            </div>
            <p class="text-gray-600 text-sm font-medium">Available Courses</p>
            <div class="mt-2 flex items-center">
                <span class="text-xs text-indigo-600 font-semibold">● Published</span>
            </div>
        </div>

        <!-- Active Students -->
        <div class="bg-white rounded-xl shadow-md border border-gray-200 p-6 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-emerald-50 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div class="text-right">
                    <p class="text-gray-500 text-xs font-medium uppercase tracking-wide">Active</p>
                    <p class="text-4xl font-bold text-gray-900">{{ $stats['active_students'] }}</p>
                </div>
            </div>
            <p class="text-gray-600 text-sm font-medium">Learning Students</p>
            <div class="mt-2 flex items-center">
                <span class="text-xs text-emerald-600 font-semibold">● Enrolled</span>
            </div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white rounded-xl shadow-md border border-gray-200 p-6 hover:shadow-lg transition-all duration-300">
            <div class="flex items-center justify-between mb-4">
                <div class="bg-amber-50 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="text-right">
                    <p class="text-gray-500 text-xs font-medium uppercase tracking-wide">Total</p>
                    <p class="text-4xl font-bold text-gray-900">${{ number_format($stats['total_revenue'], 0) }}</p>
                </div>
            </div>
            <p class="text-gray-600 text-sm font-medium">Platform Revenue</p>
            <div class="mt-2 flex items-center">
                <span class="text-xs text-amber-600 font-semibold">● Earned</span>
            </div>
        </div>
    </div>

    <!-- Secondary Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Published Courses</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['published_courses'] }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-emerald-600 font-semibold">● Live</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-emerald-50 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Total Enrollments</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['total_enrollments'] }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-blue-600 font-semibold">● Growing</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Instructors</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['instructors_count'] }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-indigo-600 font-semibold">● Teaching</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-indigo-50 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition-all duration-300 border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1">Pending Payments</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['pending_payments'] }}</p>
                    <div class="flex items-center mt-2">
                        <span class="text-xs text-amber-600 font-semibold">● Pending</span>
                    </div>
                </div>
                <div class="w-12 h-12 bg-amber-50 rounded-lg flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Enrollments -->
        <div class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">
            <div class="px-6 py-5 bg-gray-50 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Recent Enrollments</h3>
                    </div>
                    <span class="text-xs font-semibold text-blue-600 bg-blue-50 px-3 py-1 rounded-full border border-blue-200">Live</span>
                </div>
            </div>
            <div class="p-6 max-h-96 overflow-y-auto">
                @forelse($recent_enrollments as $enrollment)
                    <div class="flex items-center justify-between py-4 {{ !$loop->last ? 'border-b border-gray-100' : '' }} hover:bg-gray-50 transition-colors duration-200 rounded-lg px-3 -mx-3">
                        <div class="flex items-center space-x-3">
                            <div class="relative">
                                <img src="{{ $enrollment->user->profile_photo_url }}" alt="{{ $enrollment->user->name }}" class="w-12 h-12 rounded-full border-2 border-indigo-200">
                                <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full"></div>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900">{{ $enrollment->user->name }}</p>
                                <p class="text-xs text-gray-600 mt-0.5">{{ Str::limit($enrollment->course->title, 35) }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ $enrollment->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <p class="text-sm text-gray-500">No recent enrollments</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Payments -->
        <div class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">
            <div class="px-6 py-5 bg-gray-50 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-emerald-100 rounded-lg flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-bold text-gray-900">Recent Payments</h3>
                    </div>
                    <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">Tracked</span>
                </div>
            </div>
            <div class="p-6 max-h-96 overflow-y-auto">
                @forelse($recent_payments as $payment)
                    <div class="flex items-center justify-between py-4 {{ !$loop->last ? 'border-b border-gray-100' : '' }} hover:bg-gray-50 transition-colors duration-200 rounded-lg px-3 -mx-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center border border-emerald-100">
                                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-base font-bold text-gray-900">${{ number_format($payment->amount, 2) }}</p>
                                <p class="text-xs text-gray-600 mt-0.5">{{ $payment->user->name }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold mb-1
                                {{ $payment->payment_status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($payment->payment_status) }}
                            </span>
                            <p class="text-xs text-gray-500">{{ $payment->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12">
                        <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="text-sm text-gray-500">No recent payments</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
