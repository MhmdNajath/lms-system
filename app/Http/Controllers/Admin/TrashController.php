<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TrashController extends Controller
{
    /**
     * Display a listing of trashed items.
     */
    public function index()
    {
        $courses = Course::onlyTrashed()
            ->with('instructor')
            ->latest('deleted_at')
            ->paginate(20);

        return view('admin.trash.index', compact('courses'));
    }

    /**
     * Restore a specific course from trash.
     */
    public function restore($id)
    {
        $course = Course::onlyTrashed()->findOrFail($id);
        $course->restore();

        return redirect()->route('admin.trash.index')
            ->with('success', 'Course restored successfully!');
    }

    /**
     * Permanently delete a specific course.
     */
    public function forceDelete($id)
    {
        $course = Course::onlyTrashed()->findOrFail($id);

        // Delete thumbnail if exists
        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }

        $course->forceDelete();

        return redirect()->route('admin.trash.index')
            ->with('success', 'Course permanently deleted!');
    }

    /**
     * Empty entire trash (permanently delete all).
     */
    public function empty()
    {
        $courses = Course::onlyTrashed()->get();

        foreach ($courses as $course) {
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $course->forceDelete();
        }

        return redirect()->route('admin.trash.index')
            ->with('success', 'Trash emptied successfully!');
    }
}
