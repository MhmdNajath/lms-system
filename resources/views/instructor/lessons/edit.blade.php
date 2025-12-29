@extends('layouts.admin')

@section('title', 'Edit Lesson')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('instructor.courses.lessons.index', $course) }}" class="text-indigo-600 hover:text-indigo-800 text-sm font-medium mb-2 inline-flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Lessons
        </a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Edit Lesson</h1>
        <p class="text-gray-600 mt-1">{{ $course->title }}</p>
    </div>

    <!-- Form -->
    <form action="{{ route('instructor.courses.lessons.update', [$course, $lesson]) }}" method="POST" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 space-y-6">
        @csrf
        @method('PUT')

        <!-- Title -->
        <div>
            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                Lesson Title <span class="text-red-500">*</span>
            </label>
            <input type="text" name="title" id="title" value="{{ old('title', $lesson->title) }}" required
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('title') border-red-300 @enderror"
                placeholder="e.g., Introduction to JavaScript">
            @error('title')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Description -->
        <div>
            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                Short Description
            </label>
            <textarea name="description" id="description" rows="3"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-red-300 @enderror"
                placeholder="Brief overview of what students will learn in this lesson...">{{ old('description', $lesson->description) }}</textarea>
            @error('description')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Content -->
        <div>
            <label for="content" class="block text-sm font-medium text-gray-700 mb-2">
                Lesson Content
            </label>
            <textarea name="content" id="content" rows="12"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('content') border-red-300 @enderror"
                placeholder="Write the detailed lesson content here...">{{ old('content', $lesson->content) }}</textarea>
            <p class="mt-1 text-xs text-gray-500">Use markdown for formatting if needed</p>
            @error('content')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Video URL -->
        <div>
            <label for="video_url" class="block text-sm font-medium text-gray-700 mb-2">
                Video URL (Optional)
            </label>
            <input type="url" name="video_url" id="video_url" value="{{ old('video_url', $lesson->video_url) }}"
                class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('video_url') border-red-300 @enderror"
                placeholder="https://youtube.com/watch?v=...">
            <p class="mt-1 text-xs text-gray-500">YouTube, Vimeo, or direct video link</p>
            @error('video_url')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Duration and Order -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label for="duration_minutes" class="block text-sm font-medium text-gray-700 mb-2">
                    Duration (Minutes)
                </label>
                <input type="number" name="duration_minutes" id="duration_minutes" value="{{ old('duration_minutes', $lesson->duration_minutes) }}" min="0"
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('duration_minutes') border-red-300 @enderror"
                    placeholder="e.g., 15">
                @error('duration_minutes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="order" class="block text-sm font-medium text-gray-700 mb-2">
                    Lesson Order <span class="text-red-500">*</span>
                </label>
                <input type="number" name="order" id="order" value="{{ old('order', $lesson->order) }}" min="1" required
                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('order') border-red-300 @enderror">
                <p class="mt-1 text-xs text-gray-500">Position in the course (1 = first lesson)</p>
                @error('order')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- Is Free -->
        <div class="flex items-center">
            <input type="checkbox" name="is_free" id="is_free" value="1" {{ old('is_free', $lesson->is_free) ? 'checked' : '' }}
                class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
            <label for="is_free" class="ml-2 block text-sm text-gray-700">
                Free Preview Lesson
            </label>
        </div>
        <p class="text-xs text-gray-500 ml-6">Allow non-enrolled students to preview this lesson</p>

        <!-- Form Actions -->
        <div class="flex items-center justify-end space-x-3 pt-4 border-t">
            <a href="{{ route('instructor.courses.lessons.index', $course) }}" class="px-6 py-2.5 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                Cancel
            </a>
            <button type="submit" class="btn-pulse px-6 py-2.5 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition-colors">
                Update Lesson
            </button>
        </div>
    </form>
</div>
@endsection
