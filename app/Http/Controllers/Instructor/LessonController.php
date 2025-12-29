<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Course $course)
    {
        // Check if instructor owns this course
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $lessons = $course->lessons()->orderBy('order')->get();
        return view('instructor.lessons.index', compact('course', 'lessons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Course $course)
    {
        // Check if instructor owns this course
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Get the next order number
        $nextOrder = $course->lessons()->max('order') + 1;

        return view('instructor.lessons.create', compact('course', 'nextOrder'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Course $course)
    {
        // Check if instructor owns this course
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url',
            'duration_minutes' => 'nullable|integer|min:0',
            'order' => 'required|integer|min:1',
            'is_free' => 'boolean',
        ]);

        $validated['course_id'] = $course->id;
        $validated['is_free'] = $request->has('is_free');

        Lesson::create($validated);

        return redirect()->route('instructor.courses.lessons.index', $course)
            ->with('success', 'Lesson created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course, Lesson $lesson)
    {
        // Check if instructor owns this course
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Check if lesson belongs to this course
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        return view('instructor.lessons.show', compact('course', 'lesson'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course, Lesson $lesson)
    {
        // Check if instructor owns this course
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Check if lesson belongs to this course
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        return view('instructor.lessons.edit', compact('course', 'lesson'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course, Lesson $lesson)
    {
        // Check if instructor owns this course
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Check if lesson belongs to this course
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'video_url' => 'nullable|url',
            'duration_minutes' => 'nullable|integer|min:0',
            'order' => 'required|integer|min:1',
            'is_free' => 'boolean',
        ]);

        $validated['is_free'] = $request->has('is_free');

        $lesson->update($validated);

        return redirect()->route('instructor.courses.lessons.index', $course)
            ->with('success', 'Lesson updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course, Lesson $lesson)
    {
        // Check if instructor owns this course
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        // Check if lesson belongs to this course
        if ($lesson->course_id !== $course->id) {
            abort(404);
        }

        $lesson->delete();

        // Reorder remaining lessons
        $this->reorderLessons($course);

        return redirect()->route('instructor.courses.lessons.index', $course)
            ->with('success', 'Lesson deleted successfully!');
    }

    /**
     * Update lesson order
     */
    public function reorder(Request $request, Course $course)
    {
        // Check if instructor owns this course
        if ($course->instructor_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'lessons' => 'required|array',
            'lessons.*.id' => 'required|exists:lessons,id',
            'lessons.*.order' => 'required|integer|min:1',
        ]);

        foreach ($validated['lessons'] as $lessonData) {
            Lesson::where('id', $lessonData['id'])
                ->where('course_id', $course->id)
                ->update(['order' => $lessonData['order']]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Reorder lessons after deletion
     */
    private function reorderLessons(Course $course)
    {
        $lessons = $course->lessons()->orderBy('order')->get();

        foreach ($lessons as $index => $lesson) {
            $lesson->update(['order' => $index + 1]);
        }
    }
}
