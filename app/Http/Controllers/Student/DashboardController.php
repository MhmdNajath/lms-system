<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $student = Auth::user();

        $stats = [
            'enrolled_courses' => $student->enrollments()->count(),
            'completed_courses' => $student->enrollments()->whereNotNull('completed_at')->count(),
            'in_progress_courses' => $student->enrollments()->whereNull('completed_at')->count(),
            'completed_lessons' => LessonProgress::where('user_id', $student->id)->where('is_completed', true)->count(),
        ];

        $enrolled_courses = $student->enrollments()
            ->with('course')
            ->latest()
            ->take(6)
            ->get();

        return view('student.dashboard', compact('stats', 'enrolled_courses'));
    }
}
