<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_courses' => Course::count(),
            'active_students' => User::role('Student')->count(),
            'total_revenue' => Payment::completed()->sum('amount'),
            'pending_payments' => Payment::pending()->count(),
            'published_courses' => Course::published()->count(),
            'total_enrollments' => Enrollment::count(),
            'instructors_count' => User::role('Instructor')->count(),
        ];

        $recent_enrollments = Enrollment::with(['user', 'course'])
            ->latest()
            ->take(5)
            ->get();

        $recent_payments = Payment::with(['user', 'course'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_enrollments', 'recent_payments'));
    }
}
