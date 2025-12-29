@extends('layouts.admin')

@section('title', $course->title)

@section('content')
<div class="space-y-6">
    <!-- Back Button -->
    <a href="{{ route('instructor.courses.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium inline-flex items-center">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
        </svg>
        Back to Courses
    </a>

    <!-- Course Header -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="md:flex">
            <!-- Thumbnail -->
            <div class="md:w-1/3">
                @if($course->thumbnail)
                    <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="w-full h-64 md:h-full object-cover">
                @else
                    <div class="w-full h-64 md:h-full bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
                        <svg class="w-24 h-24 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                @endif
            </div>

            <!-- Course Info -->
            <div class="md:w-2/3 p-6">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <div class="flex items-center space-x-2 mb-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $course->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($course->status) }}
                            </span>
                            @if($course->level)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ ucfirst($course->level) }}
                                </span>
                            @endif
                        </div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $course->title }}</h1>
                    </div>
                    <a href="{{ route('instructor.courses.edit', $course) }}" class="btn-pulse px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                        Edit Course
                    </a>
                </div>

                <p class="text-gray-600 mb-4">{{ $course->description }}</p>

                <!-- Course Stats -->
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div class="bg-gray-50 rounded-lg p-3">
                        <div class="flex items-center text-gray-600 text-sm mb-1">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            Students
                        </div>
                        <div class="text-2xl font-bold text-gray-900">{{ $course->enrollments->count() }}</div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3">
                        <div class="flex items-center text-gray-600 text-sm mb-1">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Lessons
                        </div>
                        <div class="text-2xl font-bold text-gray-900">{{ $course->lessons->count() }}</div>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-3">
                        <div class="flex items-center text-gray-600 text-sm mb-1">
                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Price
                        </div>
                        <div class="text-2xl font-bold text-gray-900">
                            @if($course->is_free)
                                Free
                            @else
                                ${{ number_format($course->price, 2) }}
                            @endif
                        </div>
                    </div>
                </div>

                @if($course->duration_hours)
                    <div class="text-sm text-gray-600">
                        <span class="font-medium">Duration:</span> {{ $course->duration_hours }} hours
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Course Content Tabs -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="border-b border-gray-200">
            <div class="px-6 py-3 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Course Lessons</h2>
                <a href="{{ route('instructor.courses.lessons.index', $course) }}" class="btn-pulse px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    Manage Lessons
                </a>
            </div>
        </div>

        <div class="p-6">
            @if($course->lessons->count() > 0)
                <div class="space-y-3">
                    @foreach($course->lessons as $lesson)
                        <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-semibold text-sm">
                                    {{ $lesson->order }}
                                </div>
                                <div>
                                    <h4 class="font-medium text-gray-900">{{ $lesson->title }}</h4>
                                    @if($lesson->duration_minutes)
                                        <p class="text-xs text-gray-500">{{ $lesson->duration_minutes }} minutes</p>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center space-x-2">
                                @if($lesson->is_free)
                                    <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded">Free Preview</span>
                                @endif
                                <a href="{{ route('instructor.courses.lessons.edit', [$course, $lesson]) }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                    Edit
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No lessons yet</h3>
                    <p class="mt-1 text-sm text-gray-500">Get started by creating your first lesson.</p>
                    <div class="mt-6">
                        <a href="{{ route('instructor.courses.lessons.create', $course) }}" class="btn-pulse inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Add Lesson
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Enrolled Students -->
    @if($course->enrollments->count() > 0)
        <div class="bg-white rounded-lg shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Enrolled Students</h3>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($course->enrollments as $enrollment)
                        <div class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg">
                            <img src="{{ $enrollment->user->profile_photo_url }}" alt="{{ $enrollment->user->name }}" class="w-10 h-10 rounded-full">
                            <div class="flex-1">
                                <p class="text-sm font-medium text-gray-900">{{ $enrollment->user->name }}</p>
                                <p class="text-xs text-gray-500">Enrolled {{ $enrollment->enrolled_at->diffForHumans() }}</p>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-semibold text-gray-900">{{ $enrollment->progress_percentage }}%</div>
                                <div class="text-xs text-gray-500">Progress</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
