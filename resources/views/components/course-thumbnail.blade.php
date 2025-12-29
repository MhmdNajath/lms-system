@props(['course', 'class' => 'w-full h-48 object-cover'])

@if($course->thumbnail)
    @php
        // Try multiple methods to display the image
        $methods = [
            'storage' => asset('storage/' . $course->thumbnail),
            'direct' => url('storage/' . $course->thumbnail),
            'app_url' => config('app.url') . '/storage/' . $course->thumbnail,
        ];
    @endphp

    <img src="{{ $methods['storage'] }}"
         alt="{{ $course->title }}"
         class="{{ $class }}"
         onerror="this.onerror=null; this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22300%22%3E%3Crect width=%22400%22 height=%22300%22 fill=%22%23f3f4f6%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-family=%22Arial%22 font-size=%2216%22 fill=%22%23666%22%3EImage not found%3C/text%3E%3C/svg%3E';">
@else
    <div class="{{ $class }} bg-gradient-to-br from-indigo-100 to-purple-100 flex items-center justify-center">
        <svg class="w-16 h-16 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
        </svg>
    </div>
@endif
