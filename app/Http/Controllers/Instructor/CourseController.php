<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Auth::user()->courses()
            ->withCount('enrollments', 'lessons')
            ->latest()
            ->paginate(12);

        return view('instructor.courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('instructor.courses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'required|numeric|min:0',
            'is_free' => 'boolean',
            'status' => 'required|in:draft,published',
            'duration_hours' => 'nullable|integer|min:0',
            'level' => 'nullable|string|in:beginner,intermediate,advanced',
            'requirements' => 'nullable|string',
            'what_you_will_learn' => 'nullable|string',
            'lessons' => 'nullable|array',
            'lessons.*.title' => 'required|string|max:255',
            'lessons.*.description' => 'nullable|string',
            'lessons.*.video_url' => 'nullable|url',
            'lessons.*.duration_minutes' => 'nullable|integer|min:0',
            'lessons.*.price' => 'nullable|numeric|min:0',
            'lessons.*.is_free' => 'nullable|boolean',
            'lessons.*.order' => 'required|integer|min:1',
        ]);

        $validated['instructor_id'] = Auth::id();
        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_free'] = $request->has('is_free');

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('courses/thumbnails', 'public');
        }

        // Use transaction to ensure course and lessons are created together
        DB::transaction(function () use ($validated, $request) {
            // Extract lessons from validated data
            $lessons = $validated['lessons'] ?? [];
            unset($validated['lessons']);

            // Create the course
            $course = Course::create($validated);

            // Create lessons if any
            if (!empty($lessons)) {
                foreach ($lessons as $lessonData) {
                    $lessonData['course_id'] = $course->id;
                    $lessonData['is_free'] = isset($lessonData['is_free']) && $lessonData['is_free'];
                    $course->lessons()->create($lessonData);
                }
            }
        });

        return redirect()->route('instructor.courses.index')
            ->with('success', 'Course created successfully with lessons!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        // Check if instructor owns this course
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $course->load(['lessons' => function($query) {
            $query->orderBy('order');
        }, 'enrollments.user']);

        return view('instructor.courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        // Check if instructor owns this course
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('instructor.courses.edit', compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        // Check if instructor owns this course
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'price' => 'required|numeric|min:0',
            'is_free' => 'boolean',
            'status' => 'required|in:draft,published',
            'duration_hours' => 'nullable|integer|min:0',
            'level' => 'nullable|string|in:beginner,intermediate,advanced',
            'requirements' => 'nullable|string',
            'what_you_will_learn' => 'nullable|string',
            'lessons' => 'nullable|array',
            'lessons.*.id' => 'nullable|exists:lessons,id',
            'lessons.*.title' => 'required|string|max:255',
            'lessons.*.description' => 'nullable|string',
            'lessons.*.video_url' => 'nullable|url',
            'lessons.*.duration_minutes' => 'nullable|integer|min:0',
            'lessons.*.price' => 'nullable|numeric|min:0',
            'lessons.*.is_free' => 'nullable|boolean',
            'lessons.*.order' => 'required|integer|min:1',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_free'] = $request->has('is_free');

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail') && $request->file('thumbnail')->isValid()) {
            // Delete old thumbnail
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('courses/thumbnails', 'public');
        }

        // Use transaction to ensure course and lessons are updated together
        DB::transaction(function () use ($validated, $request, $course) {
            // Extract lessons from validated data
            $lessons = $validated['lessons'] ?? [];
            unset($validated['lessons']);

            // Update the course
            $course->update($validated);

            // Track existing lesson IDs
            $existingLessonIds = [];

            // Update or create lessons
            if (!empty($lessons)) {
                foreach ($lessons as $lessonData) {
                    $lessonData['course_id'] = $course->id;
                    $lessonData['is_free'] = isset($lessonData['is_free']) && $lessonData['is_free'];

                    if (!empty($lessonData['id'])) {
                        // Update existing lesson
                        $lesson = $course->lessons()->find($lessonData['id']);
                        if ($lesson) {
                            $lesson->update($lessonData);
                            $existingLessonIds[] = $lessonData['id'];
                        }
                    } else {
                        // Create new lesson
                        $newLesson = $course->lessons()->create($lessonData);
                        $existingLessonIds[] = $newLesson->id;
                    }
                }
            }

            // Delete lessons that were removed
            $course->lessons()->whereNotIn('id', $existingLessonIds)->delete();
        });

        return redirect()->route('instructor.courses.index')
            ->with('success', 'Course updated successfully with lessons!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        // Check if instructor owns this course
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Delete thumbnail if exists
        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }

        $course->delete();

        return redirect()->route('instructor.courses.index')
            ->with('success', 'Course deleted successfully!');
    }
}
