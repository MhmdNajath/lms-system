@extends('layouts.admin')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header with Back Button -->
    <div class="mb-6">
        <a href="{{ route('admin.enrollments.index') }}" class="text-blue-600 hover:text-blue-800 mb-4 inline-flex items-center">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Enrollments
        </a>
        <h1 class="text-3xl font-bold text-gray-900 mt-2">Enrollment Details</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Student Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Student Information</h2>
                <div class="space-y-3">
                    <div class="flex items-center">
                        <div class="h-16 w-16 rounded-full bg-blue-100 flex items-center justify-center mr-4">
                            <span class="text-blue-600 font-bold text-2xl">
                                {{ substr($enrollment->user->name, 0, 1) }}
                            </span>
                        </div>
                        <div>
                            <p class="text-lg font-semibold text-gray-900">{{ $enrollment->user->name }}</p>
                            <p class="text-gray-600">{{ $enrollment->user->email }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Course Information</h2>
                <div class="flex gap-4">
                    @if($enrollment->course->thumbnail)
                        <img src="{{ Storage::url($enrollment->course->thumbnail) }}"
                             alt="{{ $enrollment->course->title }}"
                             class="w-32 h-20 object-cover rounded-lg">
                    @else
                        <div class="w-32 h-20 bg-gray-200 rounded-lg flex items-center justify-center">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                    <div class="flex-1">
                        <h3 class="font-bold text-gray-900">{{ $enrollment->course->title }}</h3>
                        <p class="text-sm text-gray-600 mt-1">{{ $enrollment->course->category }}</p>
                        <p class="text-sm text-gray-500 mt-1">
                            Instructor: {{ $enrollment->course->instructor->name ?? 'No Instructor' }}
                        </p>
                        <div class="flex items-center gap-2 mt-2">
                            @if($enrollment->course->is_free)
                                <span class="px-2 py-1 bg-green-100 text-green-700 text-xs rounded">Free</span>
                            @else
                                <span class="px-2 py-1 bg-blue-100 text-blue-700 text-xs rounded">${{ number_format($enrollment->course->price, 2) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lesson Progress -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Lesson Progress</h2>
                @if($enrollment->course->lessons->count() > 0)
                    <div class="space-y-3">
                        @foreach($enrollment->course->lessons as $lesson)
                            <div class="flex items-center p-3 border border-gray-200 rounded-lg">
                                <div class="flex-shrink-0 mr-3">
                                    @if(isset($lessonProgress[$lesson->id]) && $lessonProgress[$lesson->id])
                                        <div class="h-8 w-8 rounded-full bg-green-100 flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                    @else
                                        <div class="h-8 w-8 rounded-full bg-gray-100 flex items-center justify-center">
                                            <span class="text-gray-600 text-sm font-semibold">{{ $lesson->order }}</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900">{{ $lesson->title }}</p>
                                    @if($lesson->duration_minutes)
                                        <p class="text-sm text-gray-500">{{ $lesson->duration_minutes }} minutes</p>
                                    @endif
                                </div>
                                <div>
                                    @if(isset($lessonProgress[$lesson->id]) && $lessonProgress[$lesson->id])
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Completed
                                        </span>
                                    @else
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                            Not Started
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No lessons in this course yet.</p>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Progress Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold text-gray-900 mb-4">Overall Progress</h3>
                <div class="text-center">
                    <div class="relative inline-flex items-center justify-center mb-4">
                        <svg class="transform -rotate-90 w-32 h-32">
                            <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="8" fill="transparent" class="text-gray-200" />
                            <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="8" fill="transparent"
                                    stroke-dasharray="351.86"
                                    stroke-dashoffset="{{ 351.86 - (351.86 * $enrollment->progress_percentage / 100) }}"
                                    class="text-blue-600" />
                        </svg>
                        <span class="absolute text-2xl font-bold text-gray-900">{{ $enrollment->progress_percentage }}%</span>
                    </div>
                    @if($enrollment->progress_percentage == 100)
                        <span class="inline-flex px-4 py-2 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            Completed
                        </span>
                    @elseif($enrollment->progress_percentage > 0)
                        <span class="inline-flex px-4 py-2 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            In Progress
                        </span>
                    @else
                        <span class="inline-flex px-4 py-2 text-sm font-semibold rounded-full bg-gray-100 text-gray-800">
                            Not Started
                        </span>
                    @endif
                </div>
            </div>

            <!-- Enrollment Details -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold text-gray-900 mb-4">Enrollment Details</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Enrolled Date</p>
                        <p class="font-semibold text-gray-900">{{ $enrollment->enrolled_at->format('M d, Y') }}</p>
                        <p class="text-xs text-gray-500">{{ $enrollment->enrolled_at->diffForHumans() }}</p>
                    </div>

                    @if($enrollment->completed_at)
                        <div class="pt-3 border-t border-gray-200">
                            <p class="text-sm text-gray-600">Completed Date</p>
                            <p class="font-semibold text-gray-900">{{ $enrollment->completed_at->format('M d, Y') }}</p>
                            <p class="text-xs text-gray-500">{{ $enrollment->completed_at->diffForHumans() }}</p>
                        </div>
                    @endif

                    <div class="pt-3 border-t border-gray-200">
                        <p class="text-sm text-gray-600">Lessons Completed</p>
                        <p class="font-semibold text-gray-900">
                            {{ count(array_filter($lessonProgress)) }} / {{ $enrollment->course->lessons->count() }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold text-gray-900 mb-4">Actions</h3>
                <div class="space-y-2">
                    <a href="{{ route('admin.courses.show', $enrollment->course) }}"
                       class="btn-pulse block w-full px-4 py-2 text-center bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        View Course
                    </a>
                    <form action="{{ route('admin.enrollments.destroy', $enrollment) }}"
                          method="POST"
                          data-confirm-delete="Are you sure you want to delete this enrollment? This will also delete all lesson progress."
                          class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="btn-pulse-red w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                            Delete Enrollment
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
