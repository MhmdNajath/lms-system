<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Instructor\DashboardController as InstructorDashboardController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;

Route::get('/', function () {
    return view('welcome');
});

// Storage diagnostic route (remove after testing)
Route::get('/test-storage', function () {
    return view('test-storage');
})->middleware('auth');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Redirect /dashboard based on user role
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->hasAnyRole(['SuperAdmin', 'Admin'])) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('Instructor')) {
            return redirect()->route('instructor.dashboard');
        } elseif ($user->hasRole('Student')) {
            return redirect()->route('student.dashboard');
        }

        return view('dashboard');
    })->name('dashboard');

    // Admin Routes
    Route::middleware(['role:SuperAdmin,Admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Users Management
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

        // Courses Management
        Route::resource('courses', \App\Http\Controllers\Admin\CourseController::class);

        // Enrollments Management
        Route::get('/enrollments', [\App\Http\Controllers\Admin\EnrollmentController::class, 'index'])->name('enrollments.index');
        Route::get('/enrollments/{enrollment}', [\App\Http\Controllers\Admin\EnrollmentController::class, 'show'])->name('enrollments.show');
        Route::delete('/enrollments/{enrollment}', [\App\Http\Controllers\Admin\EnrollmentController::class, 'destroy'])->name('enrollments.destroy');

        // Payments Management
        Route::get('/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{payment}', [\App\Http\Controllers\Admin\PaymentController::class, 'show'])->name('payments.show');

        // Roles & Permissions Management
        Route::resource('roles', \App\Http\Controllers\Admin\RoleController::class);

        // Recycle Bin
        Route::prefix('trash')->name('trash.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\TrashController::class, 'index'])->name('index');
            Route::post('/{id}/restore', [\App\Http\Controllers\Admin\TrashController::class, 'restore'])->name('restore');
            Route::delete('/{id}/force-delete', [\App\Http\Controllers\Admin\TrashController::class, 'forceDelete'])->name('force-delete');
            Route::delete('/empty', [\App\Http\Controllers\Admin\TrashController::class, 'empty'])->name('empty');
        });
    });

    // Instructor Routes
    Route::middleware(['role:Instructor'])->prefix('instructor')->name('instructor.')->group(function () {
        Route::get('/dashboard', [InstructorDashboardController::class, 'index'])->name('dashboard');

        // Courses Management
        Route::resource('courses', \App\Http\Controllers\Instructor\CourseController::class);

        // Lessons Management
        Route::post('courses/{course}/lessons/reorder', [\App\Http\Controllers\Instructor\LessonController::class, 'reorder'])->name('courses.lessons.reorder');
        Route::resource('courses.lessons', \App\Http\Controllers\Instructor\LessonController::class);
    });

    // Student Routes
    Route::middleware(['role:Student'])->prefix('student')->name('student.')->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

        // Browse Courses
        Route::get('/courses', [\App\Http\Controllers\Student\CourseController::class, 'index'])->name('courses.index');
        Route::get('/courses/{course}', [\App\Http\Controllers\Student\CourseController::class, 'show'])->name('courses.show');
        Route::post('/courses/{course}/enroll', [\App\Http\Controllers\Student\CourseController::class, 'enroll'])->name('courses.enroll');

        // Payment
        Route::get('/payment/checkout/{course}', [\App\Http\Controllers\Student\PaymentController::class, 'checkout'])->name('payment.checkout');
        Route::post('/payment/process/{course}', [\App\Http\Controllers\Student\PaymentController::class, 'process'])->name('payment.process');
        Route::get('/payment/success', [\App\Http\Controllers\Student\PaymentController::class, 'success'])->name('payment.success');
        Route::get('/payment/cancel/{course}', [\App\Http\Controllers\Student\PaymentController::class, 'cancel'])->name('payment.cancel');
        Route::post('/payment/razorpay/verify', [\App\Http\Controllers\Student\PaymentController::class, 'razorpayVerify'])->name('payment.razorpay.verify');
        Route::get('/payment/history', [\App\Http\Controllers\Student\PaymentController::class, 'history'])->name('payment.history');

        // Learning Interface
        Route::get('/learn/{course}', [\App\Http\Controllers\Student\CourseController::class, 'learn'])->name('courses.learn');
        Route::get('/learn/{course}/lesson/{lesson}', [\App\Http\Controllers\Student\CourseController::class, 'lesson'])->name('courses.lesson');
        Route::post('/learn/{course}/lesson/{lesson}/complete', [\App\Http\Controllers\Student\CourseController::class, 'completeLesson'])->name('courses.lesson.complete');

        // My Enrollments
        Route::get('/my-courses', [\App\Http\Controllers\Student\CourseController::class, 'myCourses'])->name('enrolled');
    });
});
