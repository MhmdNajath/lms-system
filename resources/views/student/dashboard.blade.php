@extends('layouts.admin')

@section('title', 'Student Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Message -->
    <div class="bg-gradient-to-r from-blue-600 to-cyan-600 rounded-lg shadow-lg p-6 text-white">
        <h2 class="text-2xl font-bold mb-2">Welcome back, {{ Auth::user()->name }}!</h2>
        <p class="text-blue-100">Continue your learning journey today.</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <x-stat-card
            title="Enrolled Courses"
            :value="$stats['enrolled_courses']"
            icon="courses"
            color="blue"
        />

        <x-stat-card
            title="In Progress"
            :value="$stats['in_progress_courses']"
            icon="courses"
            color="orange"
        />

        <x-stat-card
            title="Completed"
            :value="$stats['completed_courses']"
            icon="students"
            color="green"
        />

        <x-stat-card
            title="Lessons Done"
            :value="$stats['completed_lessons']"
            icon="courses"
            color="purple"
        />
    </div>

    <!-- Enrolled Courses -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">My Enrolled Courses</h3>
            <a href="{{ route('student.courses.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                Browse Courses →
            </a>
        </div>
        <div class="p-6">
            @forelse($enrolled_courses as $enrollment)
                <div class="mb-6 p-4 border border-gray-200 rounded-lg hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between">
                        <div class="flex items-start space-x-4 flex-1">
                            @if($enrollment->course->thumbnail)
                                <img src="{{ asset('storage/' . $enrollment->course->thumbnail) }}" alt="{{ $enrollment->course->title }}" class="w-20 h-20 rounded-lg object-cover">
                            @else
                                <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                            @endif
                            <div class="flex-1">
                                <h4 class="text-base font-semibold text-gray-900">{{ $enrollment->course->title }}</h4>
                                <p class="text-sm text-gray-600 mt-1 line-clamp-2">{{ Str::limit($enrollment->course->description, 100) }}</p>

                                <!-- Progress Bar -->
                                <div class="mt-3">
                                    <div class="flex items-center justify-between text-sm mb-1">
                                        <span class="text-gray-600">Progress</span>
                                        <span class="font-medium text-gray-900">{{ $enrollment->progress_percentage }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: {{ $enrollment->progress_percentage }}%"></div>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-4 mt-3">
                                    @if($enrollment->completed_at)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                            Completed
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            In Progress
                                        </span>
                                    @endif
                                    <span class="text-xs text-gray-500">Enrolled {{ $enrollment->enrolled_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('student.courses.show', $enrollment->course) }}" class="ml-4 inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                            Continue
                        </a>
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No enrolled courses yet</h3>
                    <p class="mt-1 text-sm text-gray-500">Start learning by enrolling in a course.</p>
                    <div class="mt-6">
                        <a href="{{ route('student.courses.index') }}" class="btn-pulse inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">
                            Browse Courses
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
