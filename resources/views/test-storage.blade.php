@extends('layouts.admin')

@section('title', 'Storage Test')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <h1 class="text-2xl font-bold">Storage Diagnostic</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Storage Configuration</h2>

        <div class="space-y-2 text-sm">
            <p><strong>APP_URL:</strong> {{ config('app.url') }}</p>
            <p><strong>Public Disk URL:</strong> {{ config('filesystems.disks.public.url') }}</p>
            <p><strong>Storage Root:</strong> {{ storage_path('app/public') }}</p>
            <p><strong>Public Storage Link:</strong> {{ public_path('storage') }}</p>
            <p><strong>Link Exists:</strong> {{ file_exists(public_path('storage')) ? 'Yes' : 'No' }}</p>
            <p><strong>Storage Directory Exists:</strong> {{ is_dir(storage_path('app/public')) ? 'Yes' : 'No' }}</p>
        </div>
    </div>

    @php
        $courses = \App\Models\Course::all();
    @endphp

    @if($courses->count() > 0)
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-semibold mb-4">Courses & Thumbnails</h2>

            @foreach($courses as $course)
                <div class="mb-4 p-4 border rounded">
                    <p><strong>Course:</strong> {{ $course->title }}</p>
                    <p><strong>Thumbnail Path (DB):</strong> {{ $course->thumbnail ?? 'NULL' }}</p>

                    @if($course->thumbnail)
                        <p><strong>Full Path:</strong> {{ storage_path('app/public/' . $course->thumbnail) }}</p>
                        <p><strong>File Exists:</strong> {{ file_exists(storage_path('app/public/' . $course->thumbnail)) ? 'Yes' : 'No' }}</p>
                        <p><strong>Asset URL:</strong> {{ asset('storage/' . $course->thumbnail) }}</p>

                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $course->thumbnail) }}"
                                 alt="{{ $course->title }}"
                                 class="w-48 h-auto border"
                                 onerror="this.style.border='2px solid red'; this.alt='Image failed to load'">
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold mb-4">Storage Contents</h2>
        <pre class="bg-gray-50 p-4 rounded overflow-auto text-xs">{{ print_r(File::allFiles(storage_path('app/public')), true) }}</pre>
    </div>
</div>
@endsection
