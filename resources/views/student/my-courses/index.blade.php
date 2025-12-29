@extends('layouts.admin')

@section('title', 'My Courses')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">My Courses</h2>
    <p class="text-gray-600 mt-1">Track your learning progress and continue your courses</p>
</div>

@if($enrollments->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-6">
        @foreach($enrollments as $enrollment)
            @php
                $course = $enrollment->course;
                $completedLessons = \App\Models\LessonProgress::where('user_id', auth()->id())
                    ->whereIn('lesson_id', $course->lessons->pluck('id'))
                    ->where('is_completed', true)
                    ->count();
                $totalLessons = $course->lessons->count();
            @endphp

            <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden group border border-gray-100">
                <!-- Thumbnail -->
                <div class="relative overflow-hidden">
                    @if($course->thumbnail)
                        <img
                            src="{{ Storage::url($course->thumbnail) }}"
                            alt="{{ $course->title }}"
                            class="w-full h-52 object-cover transform group-hover:scale-110 transition-transform duration-500"
                        >
                    @else
                        <div class="w-full h-52 bg-gradient-to-br from-blue-100 via-indigo-100 to-purple-100 flex items-center justify-center transform group-hover:scale-110 transition-transform duration-500">
                            <svg class="w-20 h-20 text-blue-400 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                    <!-- Completed Badge -->
                    @if($enrollment->completed_at)
                        <div class="absolute top-4 right-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-500/90 text-white shadow-lg backdrop-blur-sm">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Completed
                            </span>
                        </div>
                    @endif
                </div>

                <!-- Content -->
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors duration-200">
                        {{ $course->title }}
                    </h3>

                    <div class="flex items-center mb-4">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-sm mr-2">
                            {{ strtoupper(substr($course->instructor->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Instructor</p>
                            <p class="text-sm font-semibold text-gray-900">{{ $course->instructor->name }}</p>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mb-4 bg-gray-50 rounded-xl p-4">
                        <div class="flex justify-between text-sm font-semibold text-gray-700 mb-2">
                            <span>Progress</span>
                            <span class="text-blue-600">{{ round($enrollment->progress_percentage) }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 h-3 rounded-full transition-all duration-500 shadow-sm" style="width: {{ $enrollment->progress_percentage }}%"></div>
                        </div>
                        <p class="text-xs text-gray-600 mt-2">
                            {{ $completedLessons }} / {{ $totalLessons }} lessons completed
                        </p>
                    </div>

                    <!-- Continue Button -->
                    <a href="{{ route('student.courses.learn', $course) }}"
                       class="btn-pulse block w-full px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-center font-semibold rounded-xl transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg">
                        @if($enrollment->completed_at)
                            <span class="flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Review Course
                            </span>
                        @else
                            <span class="flex items-center justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Continue Learning
                            </span>
                        @endif
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $enrollments->links() }}
    </div>
@else
    <!-- Empty State -->
    <div class="bg-white rounded-lg shadow-sm p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
        </svg>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">No enrolled courses yet</h3>
        <p class="text-gray-600 mb-6">Start your learning journey by enrolling in a course</p>
        <a href="{{ route('student.courses.index') }}" class="btn-pulse inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
            Browse Courses
        </a>
    </div>
@endif

@endsection
