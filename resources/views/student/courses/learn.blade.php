@extends('layouts.admin')

@section('title', 'Learn - ' . $course->title)

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Main Content Area -->
        <div class="lg:col-span-3">
            <!-- Video Player -->
            @if($currentLesson && $currentLesson->video_url)
                <div class="bg-black rounded-lg overflow-hidden mb-6" style="aspect-ratio: 16/9;">
                    @if(str_contains($currentLesson->video_url, 'youtube.com') || str_contains($currentLesson->video_url, 'youtu.be'))
                        @php
                            $videoId = null;
                            if (str_contains($currentLesson->video_url, 'youtube.com')) {
                                parse_str(parse_url($currentLesson->video_url, PHP_URL_QUERY), $params);
                                $videoId = $params['v'] ?? null;
                            } elseif (str_contains($currentLesson->video_url, 'youtu.be')) {
                                $videoId = basename(parse_url($currentLesson->video_url, PHP_URL_PATH));
                            }
                        @endphp
                        @if($videoId)
                            <iframe
                                class="w-full h-full"
                                src="https://www.youtube.com/embed/{{ $videoId }}"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                            ></iframe>
                        @endif
                    @elseif(str_contains($currentLesson->video_url, 'vimeo.com'))
                        @php
                            $videoId = basename(parse_url($currentLesson->video_url, PHP_URL_PATH));
                        @endphp
                        <iframe
                            class="w-full h-full"
                            src="https://player.vimeo.com/video/{{ $videoId }}"
                            frameborder="0"
                            allow="autoplay; fullscreen; picture-in-picture"
                            allowfullscreen
                        ></iframe>
                    @else
                        <video class="w-full h-full" controls>
                            <source src="{{ $currentLesson->video_url }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    @endif
                </div>
            @else
                <div class="bg-gray-800 rounded-lg flex items-center justify-center text-white" style="aspect-ratio: 16/9;">
                    <div class="text-center">
                        <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-gray-300">No video available for this lesson</p>
                    </div>
                </div>
            @endif

            <!-- Lesson Content -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                @if($currentLesson)
                    <div class="flex items-center justify-between mb-4">
                        <h1 class="text-2xl font-bold text-gray-800">{{ $currentLesson->title }}</h1>

                        <!-- Mark Complete Button -->
                        @if($enrollment)
                            <button
                                onclick="markComplete({{ $currentLesson->id }})"
                                class="btn-pulse px-4 py-2 {{ isset($lessonProgress[$currentLesson->id]) && $lessonProgress[$currentLesson->id] ? 'bg-green-100 text-green-700' : 'bg-blue-600 text-white hover:bg-blue-700' }} rounded-lg transition"
                                id="complete-btn-{{ $currentLesson->id }}"
                            >
                                @if(isset($lessonProgress[$currentLesson->id]) && $lessonProgress[$currentLesson->id])
                                    <span class="flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Completed
                                    </span>
                                @else
                                    Mark as Complete
                                @endif
                            </button>
                        @endif
                    </div>

                    @if($currentLesson->description)
                        <p class="text-gray-700 mb-4">{{ $currentLesson->description }}</p>
                    @endif

                    @if($currentLesson->content)
                        <div class="border-t border-gray-200 pt-4">
                            <h2 class="text-lg font-semibold text-gray-800 mb-3">Lesson Content</h2>
                            <div class="prose max-w-none text-gray-700">
                                {!! nl2br(e($currentLesson->content)) !!}
                            </div>
                        </div>
                    @endif
                @else
                    <div class="text-center py-8">
                        <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-800 mb-2">No Lessons Available</h3>
                        <p class="text-gray-600">This course doesn't have any lessons yet.</p>
                    </div>
                @endif
            </div>

            <!-- Navigation Buttons -->
            @if($currentLesson)
                <div class="flex justify-between">
                    @php
                        $currentIndex = $course->lessons->search(function($lesson) use ($currentLesson) {
                            return $lesson->id === $currentLesson->id;
                        });
                        $previousLesson = $currentIndex > 0 ? $course->lessons[$currentIndex - 1] : null;
                        $nextLesson = $currentIndex < $course->lessons->count() - 1 ? $course->lessons[$currentIndex + 1] : null;
                    @endphp

                    @if($previousLesson)
                        <a href="{{ route('student.courses.lesson', [$course, $previousLesson->id]) }}" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                            Previous Lesson
                        </a>
                    @else
                        <div></div>
                    @endif

                    @if($nextLesson)
                        <a href="{{ route('student.courses.lesson', [$course, $nextLesson->id]) }}" class="btn-pulse px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition flex items-center">
                            Next Lesson
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <!-- Sidebar - Lesson List -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-sm sticky top-6">
                <!-- Course Info -->
                <div class="p-4 border-b border-gray-200">
                    <h2 class="font-bold text-gray-800 mb-2">{{ $course->title }}</h2>

                    @if($enrollment)
                        <div class="mb-2">
                            <div class="flex justify-between text-sm text-gray-600 mb-1">
                                <span>Progress</span>
                                <span id="progress-percentage">{{ round($enrollment->progress_percentage) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full transition-all" id="progress-bar" style="width: {{ $enrollment->progress_percentage }}%"></div>
                            </div>
                        </div>
                    @endif

                    <a href="{{ route('student.courses.show', $course) }}" class="text-sm text-blue-600 hover:text-blue-800">
                        ← Back to Course
                    </a>
                </div>

                <!-- Lessons List -->
                <div class="max-h-[600px] overflow-y-auto">
                    @foreach($course->lessons as $lesson)
                        <a
                            href="{{ route('student.courses.lesson', [$course, $lesson->id]) }}"
                            class="block p-4 border-b border-gray-200 hover:bg-gray-50 transition {{ $currentLesson && $currentLesson->id === $lesson->id ? 'bg-blue-50 border-l-4 border-l-blue-600' : '' }}"
                        >
                            <div class="flex items-start gap-3">
                                <!-- Lesson Number -->
                                <span class="flex-shrink-0 flex items-center justify-center w-8 h-8 rounded-full text-sm font-semibold
                                    {{ isset($lessonProgress[$lesson->id]) && $lessonProgress[$lesson->id] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    @if(isset($lessonProgress[$lesson->id]) && $lessonProgress[$lesson->id])
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    @else
                                        {{ $lesson->order }}
                                    @endif
                                </span>

                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-gray-800 text-sm mb-1 {{ $currentLesson && $currentLesson->id === $lesson->id ? 'text-blue-600' : '' }}">
                                        {{ $lesson->title }}
                                    </h3>

                                    <div class="flex items-center gap-2 text-xs text-gray-500">
                                        @if($lesson->duration_minutes)
                                            <span>{{ $lesson->duration_minutes }} min</span>
                                        @endif

                                        @if($lesson->is_free)
                                            <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded">Free</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function markComplete(lessonId) {
    const btn = document.getElementById(`complete-btn-${lessonId}`);

    fetch(`{{ route('student.courses.lesson.complete', [$course, ':lessonId']) }}`.replace(':lessonId', lessonId), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update button
            btn.innerHTML = `
                <span class="flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Completed
                </span>
            `;
            btn.className = 'px-4 py-2 bg-green-100 text-green-700 rounded-lg transition';

            // Update progress bar
            const progressBar = document.getElementById('progress-bar');
            const progressPercentage = document.getElementById('progress-percentage');
            if (progressBar && progressPercentage) {
                progressBar.style.width = data.progress + '%';
                progressPercentage.textContent = Math.round(data.progress) + '%';
            }

            // Reload to update sidebar checkmarks
            setTimeout(() => {
                window.location.reload();
            }, 500);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Failed to mark lesson as complete');
    });
}
</script>
@endsection
