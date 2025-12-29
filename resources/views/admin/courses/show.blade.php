@extends('layouts.admin')

@section('title', $course->title)

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.courses.index') }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium mb-2 inline-flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Courses
        </a>
        <div class="flex items-center justify-between mt-2">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">{{ $course->title }}</h1>
                <p class="text-gray-600 mt-1">Course Details & Management</p>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.courses.edit', $course) }}" class="btn-pulse px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-lg hover:bg-indigo-700 transition-colors inline-flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Course
                </a>
                <form action="{{ route('admin.courses.destroy', $course) }}" method="POST" data-confirm-delete="Are you sure you want to delete this course? All lessons and enrollments will be permanently removed.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-pulse-red px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors inline-flex items-center">
                        <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Delete Course
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Course Image -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <x-course-thumbnail :course="$course" class="w-full h-96" />
            </div>

            <!-- Course Info -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Course Information</h2>

                <div class="space-y-4">
                    <!-- Instructor -->
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-1">Instructor</h3>
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-10 w-10">
                                @if($course->instructor->profile_photo_path)
                                    <img class="h-10 w-10 rounded-full object-cover" src="{{ asset('storage/' . $course->instructor->profile_photo_path) }}" alt="{{ $course->instructor->name }}">
                                @else
                                    <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                        <span class="text-indigo-600 font-semibold text-sm">{{ substr($course->instructor->name, 0, 2) }}</span>
                                    </div>
                                @endif
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">{{ $course->instructor->name }}</p>
                                <p class="text-xs text-gray-500">{{ $course->instructor->email }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-1">Description</h3>
                        <p class="text-gray-700 whitespace-pre-line">{{ $course->description }}</p>
                    </div>

                    <!-- Requirements -->
                    @if($course->requirements)
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-2">Requirements</h3>
                            <ul class="list-disc list-inside space-y-1 text-gray-700">
                                @foreach(explode("\n", $course->requirements) as $requirement)
                                    @if(trim($requirement))
                                        <li>{{ trim($requirement) }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- What You Will Learn -->
                    @if($course->what_you_will_learn)
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 mb-2">What You Will Learn</h3>
                            <ul class="list-disc list-inside space-y-1 text-gray-700">
                                @foreach(explode("\n", $course->what_you_will_learn) as $outcome)
                                    @if(trim($outcome))
                                        <li>{{ trim($outcome) }}</li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Lessons -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900">Course Lessons</h2>
                    <span class="text-sm text-gray-500">{{ $course->lessons->count() }} lessons</span>
                </div>

                @if($course->lessons->count() > 0)
                    <div class="space-y-3">
                        @foreach($course->lessons as $lesson)
                            <div class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                <div class="flex-shrink-0 w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                                    <span class="text-indigo-600 font-semibold text-sm">{{ $lesson->order }}</span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="text-sm font-medium text-gray-900">{{ $lesson->title }}</h3>
                                    @if($lesson->duration_minutes)
                                        <p class="text-xs text-gray-500">{{ $lesson->duration_minutes }} minutes</p>
                                    @endif
                                </div>
                                @if($lesson->is_free)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Free
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p class="mt-2 text-sm text-gray-500">No lessons added yet</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Stats -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Statistics</h2>
                <div class="space-y-4">
                    <!-- Status -->
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Status</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $course->status === 'published' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($course->status) }}
                        </span>
                    </div>

                    <!-- Price -->
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Price</span>
                        @if($course->is_free)
                            <span class="text-sm font-semibold text-green-600">FREE</span>
                        @else
                            <span class="text-sm font-semibold text-indigo-600">${{ number_format($course->price, 2) }}</span>
                        @endif
                    </div>

                    <!-- Students -->
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Students Enrolled</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $course->enrollments->count() }}</span>
                    </div>

                    <!-- Lessons -->
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Total Lessons</span>
                        <span class="text-sm font-semibold text-gray-900">{{ $course->lessons->count() }}</span>
                    </div>

                    @if($course->duration_hours)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Duration</span>
                            <span class="text-sm font-semibold text-gray-900">{{ $course->duration_hours }} hours</span>
                        </div>
                    @endif

                    @if($course->level)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-500">Level</span>
                            <span class="text-sm font-semibold text-gray-900">{{ ucfirst($course->level) }}</span>
                        </div>
                    @endif

                    <!-- Created At -->
                    <div class="flex items-center justify-between pt-4 border-t">
                        <span class="text-sm text-gray-500">Created</span>
                        <span class="text-sm text-gray-900">{{ $course->created_at->format('M d, Y') }}</span>
                    </div>

                    <!-- Updated At -->
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-500">Last Updated</span>
                        <span class="text-sm text-gray-900">{{ $course->updated_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>

            <!-- Enrolled Students -->
            @if($course->enrollments->count() > 0)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Enrolled Students</h2>
                    <div class="space-y-3">
                        @foreach($course->enrollments->take(5) as $enrollment)
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-8 w-8">
                                    @if($enrollment->user->profile_photo_path)
                                        <img class="h-8 w-8 rounded-full object-cover" src="{{ asset('storage/' . $enrollment->user->profile_photo_path) }}" alt="{{ $enrollment->user->name }}">
                                    @else
                                        <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center">
                                            <span class="text-indigo-600 font-semibold text-xs">{{ substr($enrollment->user->name, 0, 2) }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-3 flex-1 min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $enrollment->user->name }}</p>
                                    <p class="text-xs text-gray-500">{{ round($enrollment->progress_percentage) }}% complete</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($course->enrollments->count() > 5)
                        <div class="mt-4 text-center">
                            <button class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                                View all {{ $course->enrollments->count() }} students
                            </button>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
