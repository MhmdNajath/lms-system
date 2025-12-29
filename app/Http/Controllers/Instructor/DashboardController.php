<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $instructor = Auth::user();

        $stats = [
            'total_courses' => $instructor->courses()->count(),
            'published_courses' => $instructor->courses()->published()->count(),
            'total_students' => Enrollment::whereIn('course_id', $instructor->courses()->pluck('id'))->count(),
            'total_lessons' => $instructor->courses()->withCount('lessons')->get()->sum('lessons_count'),
        ];

        $my_courses = $instructor->courses()
            ->withCount('enrollments')
            ->latest()
            ->take(5)
            ->get();

        return view('instructor.dashboard', compact('stats', 'my_courses'));
    }
}
