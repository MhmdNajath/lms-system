@extends('layouts.admin')

@section('title', 'Browse Courses')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Browse Courses</h2>
    <p class="text-gray-600 mt-1">Discover and enroll in courses to expand your knowledge</p>
</div>

<!-- Filters -->
<div class="bg-white rounded-lg shadow-sm p-6 mb-6">
    <form method="GET" action="{{ route('student.courses.index') }}" class="space-y-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Search -->
            <div class="md:col-span-2">
                <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ request('search') }}"
                    placeholder="Search courses..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
            </div>

            <!-- Level Filter -->
            <div>
                <label for="level" class="block text-sm font-medium text-gray-700 mb-2">Level</label>
                <select
                    name="level"
                    id="level"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                    <option value="">All Levels</option>
                    <option value="beginner" {{ request('level') === 'beginner' ? 'selected' : '' }}>Beginner</option>
                    <option value="intermediate" {{ request('level') === 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                    <option value="advanced" {{ request('level') === 'advanced' ? 'selected' : '' }}>Advanced</option>
                </select>
            </div>

            <!-- Price Filter -->
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Price</label>
                <select
                    name="price"
                    id="price"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                    <option value="">All Courses</option>
                    <option value="free" {{ request('price') === 'free' ? 'selected' : '' }}>Free</option>
                    <option value="paid" {{ request('price') === 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
            </div>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="btn-pulse px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Apply Filters
            </button>
            <a href="{{ route('student.courses.index') }}" class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                Clear
            </a>
        </div>
    </form>
</div>

<!-- Courses Grid -->
@if($courses->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-6">
        @foreach($courses as $course)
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

                    <!-- Level Badge -->
                    <div class="absolute top-4 left-4">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold shadow-lg backdrop-blur-sm
                            {{ $course->level === 'beginner' ? 'bg-green-500/90 text-white' : '' }}
                            {{ $course->level === 'intermediate' ? 'bg-yellow-500/90 text-white' : '' }}
                            {{ $course->level === 'advanced' ? 'bg-red-500/90 text-white' : '' }}">
                            {{ ucfirst($course->level) }}
                        </span>
                    </div>

                    <!-- Price Badge -->
                    <div class="absolute top-4 right-4">
                        @if($course->is_free)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-500/90 text-white shadow-lg backdrop-blur-sm">
                                FREE
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-blue-600/90 text-white shadow-lg backdrop-blur-sm">
                                ${{ number_format($course->price, 2) }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Content -->
                <div class="p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2 group-hover:text-blue-600 transition-colors duration-200">
                        {{ $course->title }}
                    </h3>

                    <div class="flex items-center mb-3">
                        <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-sm mr-2">
                            {{ strtoupper(substr($course->instructor->name, 0, 1)) }}
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Instructor</p>
                            <p class="text-sm font-semibold text-gray-900">{{ $course->instructor->name }}</p>
                        </div>
                    </div>

                    <p class="text-sm text-gray-600 mb-4 line-clamp-2 leading-relaxed">
                        {{ $course->description }}
                    </p>

                    <!-- Stats -->
                    <div class="flex items-center justify-between mb-5 pb-5 border-b border-gray-100">
                        <div class="flex items-center text-gray-600">
                            <div class="bg-blue-50 p-2 rounded-lg mr-2">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Lessons</p>
                                <p class="text-sm font-bold text-gray-900">{{ $course->lessons_count }}</p>
                            </div>
                        </div>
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
                    </div>

                    <!-- View Button -->
                    <a href="{{ route('student.courses.show', $course) }}"
                       class="btn-pulse block w-full px-4 py-2.5 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-center font-semibold rounded-xl transition-all duration-200 transform hover:scale-105 shadow-md hover:shadow-lg">
                        View Course
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $courses->links() }}
    </div>
@else
    <!-- Empty State -->
    <div class="bg-white rounded-lg shadow-sm p-12 text-center">
        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <h3 class="text-lg font-semibold text-gray-800 mb-2">No courses found</h3>
        <p class="text-gray-600">Try adjusting your filters or search query</p>
    </div>
@endif

@endsection
