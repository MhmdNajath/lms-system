<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Enrollment::with(['user', 'course']);

        // Search by student name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by course
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'completed') {
                $query->where('progress_percentage', 100);
            } elseif ($request->status === 'in_progress') {
                $query->where('progress_percentage', '>', 0)
                    ->where('progress_percentage', '<', 100);
            } elseif ($request->status === 'not_started') {
                $query->where('progress_percentage', 0);
            }
        }

        // Sort
        $sortBy = $request->get('sort_by', 'enrolled_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $enrollments = $query->paginate(15);

        // Get statistics
        $stats = [
            'total' => Enrollment::count(),
            'completed' => Enrollment::where('progress_percentage', 100)->count(),
            'in_progress' => Enrollment::where('progress_percentage', '>', 0)
                ->where('progress_percentage', '<', 100)->count(),
            'not_started' => Enrollment::where('progress_percentage', 0)->count(),
        ];

        // Get all courses for filter dropdown
        $courses = Course::orderBy('title')->get();

        return view('admin.enrollments.index', compact('enrollments', 'stats', 'courses'));
    }

    public function show(Enrollment $enrollment)
    {
        $enrollment->load(['user', 'course.lessons', 'course.instructor']);

        // Get lesson progress
        $lessonProgress = \App\Models\LessonProgress::where('user_id', $enrollment->user_id)
            ->whereIn('lesson_id', $enrollment->course->lessons->pluck('id'))
            ->pluck('is_completed', 'lesson_id')
            ->toArray();

        return view('admin.enrollments.show', compact('enrollment', 'lessonProgress'));
    }

    public function destroy(Enrollment $enrollment)
    {
        $studentName = $enrollment->user->name;
        $courseName = $enrollment->course->title;

        // Delete related lesson progress
        \App\Models\LessonProgress::where('user_id', $enrollment->user_id)
            ->whereIn('lesson_id', $enrollment->course->lessons->pluck('id'))
            ->delete();

        $enrollment->delete();

        return redirect()->route('admin.enrollments.index')
            ->with('success', "Enrollment deleted: {$studentName} from {$courseName}");
    }
}
