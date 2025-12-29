@extends('layouts.admin')

@section('title', 'My Courses')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">My Courses</h1>
            <p class="text-gray-600 mt-1">Manage your courses and lessons</p>
        </div>
        <a href="{{ route('instructor.courses.create') }}" class="btn-pulse inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg shadow-sm transition-colors">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Create New Course
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Courses Grid -->
    @if($courses->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($courses as $course)
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2 overflow-hidden group border border-gray-100">
                    <!-- Thumbnail -->
                    <div class="relative overflow-hidden">
                        @if($course->thumbnail)
                            <img src="{{ asset('storage/' . $course->thumbnail) }}"
                                 alt="{{ $course->title }}"
                                 class="w-full h-52 object-cover transform group-hover:scale-110 transition-transform duration-500">
                        @else
                            <div class="w-full h-52 bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100 flex items-center justify-center transform group-hover:scale-110 transition-transform duration-500">
                                <svg class="w-20 h-20 text-indigo-400 opacity-60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                </svg>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                        <!-- Status Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold shadow-lg backdrop-blur-sm
                                {{ $course->status === 'published' ? 'bg-green-500/90 text-white' : 'bg-gray-500/90 text-white' }}">
                                {{ ucfirst($course->status) }}
                            </span>
                        </div>

                        <!-- Price Badge -->
                        <div class="absolute top-4 right-4">
                            @if($course->is_free)
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-500/90 text-white shadow-lg backdrop-blur-sm">
                                    FREE
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-indigo-600/90 text-white shadow-lg backdrop-blur-sm">
                                    ${{ number_format($course->price, 2) }}
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-indigo-600 transition-colors duration-200">
                            {{ $course->title }}
                        </h3>

                        <p class="text-sm text-gray-600 mb-4 line-clamp-2 leading-relaxed">
                            {{ Str::limit($course->description, 100) }}
                        </p>

                        <!-- Stats -->
                        <div class="flex items-center justify-between mb-5 pb-5 border-b border-gray-100">
                            <div class="flex items-center text-gray-600">
                                <div class="bg-indigo-50 p-2 rounded-lg mr-2">
                                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Students</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $course->enrollments_count }}</p>
                                </div>
                            </div>
                            <div class="flex items-center text-gray-600">
                                <div class="bg-purple-50 p-2 rounded-lg mr-2">
                                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Lessons</p>
                                    <p class="text-sm font-bold text-gray-900">{{ $course->lessons_count }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2">
                            <a href="{{ route('instructor.courses.show', $course) }}"
                               class="flex-1 text-center px-4 py-2.5 bg-gradient-to-r from-gray-50 to-gray-100 hover:from-gray-100 hover:to-gray-200 text-gray-700 text-sm font-semibold rounded-xl transition-all duration-200 transform hover:scale-105 shadow-sm hover:shadow-md">
                                View
                            </a>
                            <a href="{{ route('instructor.courses.edit', $course) }}"
                               class="btn-pulse flex-1 text-center px-4 py-2.5 bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white text-sm font-semibold rounded-xl transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg">
                                Edit
                            </a>
                            <form action="{{ route('instructor.courses.destroy', $course) }}" method="POST" data-confirm-delete="Are you sure you want to delete this course?">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn-pulse-red px-4 py-2.5 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold rounded-xl transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $courses->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-12 text-center">
            <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <h3 class="mt-4 text-lg font-medium text-gray-900">No courses yet</h3>
            <p class="mt-2 text-sm text-gray-500">Get started by creating your first course.</p>
            <div class="mt-6">
                <a href="{{ route('instructor.courses.create') }}" class="btn-pulse inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create Your First Course
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
