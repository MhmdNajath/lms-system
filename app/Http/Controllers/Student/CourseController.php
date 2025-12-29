<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * Display a listing of available courses
     */
    public function index(Request $request)
    {
        $query = Course::with(['instructor', 'lessons'])
            ->withCount(['enrollments', 'lessons'])
            ->where('status', 'published');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by level
        if ($request->has('level') && $request->level !== '') {
            $query->where('level', $request->level);
        }

        // Filter by price
        if ($request->has('price')) {
            if ($request->price === 'free') {
                $query->where('is_free', true);
            } elseif ($request->price === 'paid') {
                $query->where('is_free', false);
            }
        }

        $courses = $query->latest()->paginate(12);

        return view('student.courses.index', compact('courses'));
    }

    /**
     * Display the specified course
     */
    public function show(Course $course)
    {
        // Check if course is published
        if ($course->status !== 'published') {
            abort(404);
        }

        $course->load(['instructor', 'lessons' => function($query) {
            $query->orderBy('order');
        }]);

        // Check if student is enrolled
        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        return view('student.courses.show', compact('course', 'enrollment'));
    }

    /**
     * Enroll in a course
     */
    public function enroll(Course $course)
    {
        // Check if course is published
        if ($course->status !== 'published') {
            return redirect()->back()->with('error', 'This course is not available for enrollment.');
        }

        // Check if already enrolled
        $existingEnrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if ($existingEnrollment) {
            return redirect()->route('student.courses.learn', $course)
                ->with('info', 'You are already enrolled in this course.');
        }

        // For paid courses, redirect to payment
        if (!$course->is_free) {
            return redirect()->route('student.payment.checkout', $course);
        }

        // Enroll in free course
        Enrollment::create([
            'user_id' => Auth::id(),
            'course_id' => $course->id,
            'progress_percentage' => 0,
        ]);

        // Update enrolled count
        $course->increment('enrolled_count');

        return redirect()->route('student.courses.learn', $course)
            ->with('success', 'Successfully enrolled in the course!');
    }

    /**
     * Show the learning interface
     */
    public function learn(Course $course)
    {
        // Check enrollment
        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->firstOrFail();

        $course->load(['instructor', 'lessons' => function($query) {
            $query->orderBy('order');
        }]);

        // Check if course has lessons
        if ($course->lessons->isEmpty()) {
            return redirect()->route('student.courses.show', $course)
                ->with('info', 'This course does not have any lessons yet. Please check back later.');
        }

        // Get lesson progress
        $lessonProgress = LessonProgress::where('user_id', Auth::id())
            ->whereIn('lesson_id', $course->lessons->pluck('id'))
            ->pluck('is_completed', 'lesson_id')
            ->toArray();

        // Get first incomplete lesson or first lesson
        $currentLesson = $course->lessons->filter(function($lesson) use ($lessonProgress) {
            return !isset($lessonProgress[$lesson->id]) || !$lessonProgress[$lesson->id];
        })->first() ?? $course->lessons->first();

        return view('student.courses.learn', compact('course', 'enrollment', 'currentLesson', 'lessonProgress'));
    }

    /**
     * Display a specific lesson
     */
    public function lesson(Course $course, $lessonId)
    {
        // Check enrollment or if lesson is free
        $lesson = $course->lessons()->where('id', $lessonId)->firstOrFail();

        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment && !$lesson->is_free) {
            return redirect()->route('student.courses.show', $course)
                ->with('error', 'You must enroll in this course to access this lesson.');
        }

        $course->load(['instructor', 'lessons' => function($query) {
            $query->orderBy('order');
        }]);

        // Get lesson progress
        $lessonProgress = LessonProgress::where('user_id', Auth::id())
            ->whereIn('lesson_id', $course->lessons->pluck('id'))
            ->pluck('is_completed', 'lesson_id')
            ->toArray();

        $currentLesson = $lesson;

        return view('student.courses.learn', compact('course', 'enrollment', 'currentLesson', 'lessonProgress'));
    }

    /**
     * Mark lesson as complete
     */
    public function completeLesson(Course $course, $lessonId)
    {
        // Check enrollment
        $enrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->firstOrFail();

        $lesson = $course->lessons()->where('id', $lessonId)->firstOrFail();

        // Mark lesson as complete
        LessonProgress::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'lesson_id' => $lesson->id,
            ],
            [
                'is_completed' => true,
            ]
        );

        // Update course progress
        $this->updateCourseProgress($course, Auth::id());

        return response()->json([
            'success' => true,
            'progress' => $enrollment->fresh()->progress_percentage,
        ]);
    }

    /**
     * Update course progress percentage
     */
    private function updateCourseProgress(Course $course, $userId)
    {
        $totalLessons = $course->lessons()->count();

        if ($totalLessons === 0) {
            return;
        }

        $completedLessons = LessonProgress::where('user_id', $userId)
            ->whereIn('lesson_id', $course->lessons->pluck('id'))
            ->where('is_completed', true)
            ->count();

        $progressPercentage = ($completedLessons / $totalLessons) * 100;

        $enrollment = Enrollment::where('user_id', $userId)
            ->where('course_id', $course->id)
            ->first();

        if ($enrollment) {
            $enrollment->update([
                'progress_percentage' => $progressPercentage,
                'completed_at' => $progressPercentage >= 100 ? now() : null,
            ]);
        }
    }

    /**
     * Show checkout page (placeholder for payment integration)
     */
    public function checkout(Course $course)
    {
        // Check if already enrolled
        $existingEnrollment = Enrollment::where('user_id', Auth::id())
            ->where('course_id', $course->id)
            ->first();

        if ($existingEnrollment) {
            return redirect()->route('student.courses.learn', $course);
        }

        return view('student.courses.checkout', compact('course'));
    }

    /**
     * Show my enrolled courses
     */
    public function myCourses()
    {
        $enrollments = Enrollment::where('user_id', Auth::id())
            ->with(['course.instructor', 'course.lessons'])
            ->latest()
            ->paginate(12);

        return view('student.my-courses.index', compact('enrollments'));
    }
}
