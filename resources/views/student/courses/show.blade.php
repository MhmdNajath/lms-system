@extends('layouts.admin')

@section('title', $course->title)

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('student.courses.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Courses
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Course Header -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden mb-6">
                <!-- Thumbnail -->
                @if($course->thumbnail)
                    <img
                        src="{{ Storage::url($course->thumbnail) }}"
                        alt="{{ $course->title }}"
                        class="w-full h-64 object-cover"
                    >
                @else
                    <div class="w-full h-64 bg-gray-200 flex items-center justify-center">
                        <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                @endif

                <div class="p-6">
                    <!-- Level Badge -->
                    <div class="mb-3">
                        <span class="px-3 py-1 text-sm font-medium rounded
                            {{ $course->level === 'beginner' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $course->level === 'intermediate' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $course->level === 'advanced' ? 'bg-red-100 text-red-800' : '' }}">
                            {{ ucfirst($course->level) }}
                        </span>
                    </div>

                    <!-- Title -->
                    <h1 class="text-3xl font-bold text-gray-800 mb-3">{{ $course->title }}</h1>

                    <!-- Instructor -->
                    <div class="flex items-center text-gray-600 mb-4">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                        <span>Instructor: <strong>{{ $course->instructor->name }}</strong></span>
                    </div>

                    <!-- Description -->
                    <p class="text-gray-700 leading-relaxed">{{ $course->description }}</p>
                </div>
            </div>

            <!-- Course Content Section -->
            @if($course->content)
                <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Course Content</h2>
                    <div class="prose max-w-none text-gray-700">
                        {!! nl2br(e($course->content)) !!}
                    </div>
                </div>
            @endif

            <!-- Lessons Section -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Course Curriculum</h2>

                @if($course->lessons->count() > 0)
                    <div class="space-y-3">
                        @foreach($course->lessons as $lesson)
                            <div class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            <span class="flex items-center justify-center w-8 h-8 bg-blue-100 text-blue-600 font-semibold rounded-full text-sm">
                                                {{ $lesson->order }}
                                            </span>
                                            <h3 class="text-lg font-semibold text-gray-800">
                                                {{ $lesson->title }}
                                            </h3>
                                        </div>

                                        @if($lesson->description)
                                            <p class="text-gray-600 text-sm ml-11">{{ $lesson->description }}</p>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-3 ml-4">
                                        <!-- Duration -->
                                        @if($lesson->duration_minutes)
                                            <span class="text-sm text-gray-500">
                                                {{ $lesson->duration_minutes }} min
                                            </span>
                                        @endif

                                        <!-- Free Preview Badge -->
                                        @if($lesson->is_free)
                                            <span class="px-2 py-1 bg-green-100 text-green-700 text-xs font-medium rounded">
                                                Free Preview
                                            </span>
                                        @else
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                            </svg>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No lessons available yet</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm p-6 sticky top-6">
                <!-- Price -->
                <div class="mb-6">
                    @if($course->is_free)
                        <div class="text-4xl font-bold text-green-600 mb-2">Free</div>
                    @else
                        <div class="text-4xl font-bold text-blue-600 mb-2">${{ number_format($course->price, 2) }}</div>
                    @endif
                </div>

                <!-- Enrollment Status -->
                @if($enrollment)
                    <!-- Already Enrolled -->
                    <div class="mb-4">
                        <div class="px-4 py-3 bg-green-100 border border-green-300 text-green-800 rounded-lg mb-3">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="font-semibold">Enrolled</span>
                            </div>
                        </div>

                        <!-- Progress -->
                        <div class="mb-4">
                            <div class="flex justify-between text-sm text-gray-600 mb-1">
                                <span>Progress</span>
                                <span>{{ round($enrollment->progress_percentage) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ $enrollment->progress_percentage }}%"></div>
                            </div>
                        </div>

                        <a href="{{ route('student.courses.learn', $course) }}" class="btn-pulse block w-full px-4 py-3 bg-blue-600 text-white text-center font-semibold rounded-lg hover:bg-blue-700 transition">
                            Continue Learning
                        </a>
                    </div>
                @else
                    <!-- Enroll Button -->
                    <form action="{{ route('student.courses.enroll', $course) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-pulse w-full px-4 py-3 bg-blue-600 text-white text-center font-semibold rounded-lg hover:bg-blue-700 transition mb-4">
                            @if($course->is_free)
                                Enroll for Free
                            @else
                                Buy Now
                            @endif
                        </button>
                    </form>
                @endif

                <!-- Course Stats -->
                <div class="border-t border-gray-200 pt-4 space-y-3">
                    <div class="flex items-center text-gray-700">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        <span>{{ $course->lessons->count() }} Lessons</span>
                    </div>

                    <div class="flex items-center text-gray-700">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <span>{{ $course->enrolled_count }} Students Enrolled</span>
                    </div>

                    @php
                        $totalDuration = $course->lessons->sum('duration_minutes');
                        $hours = floor($totalDuration / 60);
                        $minutes = $totalDuration % 60;
                    @endphp
                    @if($totalDuration > 0)
                        <div class="flex items-center text-gray-700">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>
                                @if($hours > 0)
                                    {{ $hours }}h {{ $minutes }}m
                                @else
                                    {{ $minutes }}m
                                @endif
                                Total Duration
                            </span>
                        </div>
                    @endif

                    <div class="flex items-center text-gray-700">
                        <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                        </svg>
                        <span>{{ ucfirst($course->level) }} Level</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
