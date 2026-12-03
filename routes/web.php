<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\StaffController;
use App\Models\Course;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Halaman Publik (Dapat diakses Visitor tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Form Registrasi Mandiri Visitor ke Course (Publik tanpa login)
Route::get('/daftar', [PublicRegistrationController::class, 'create'])->name('public.register.create');
Route::post('/daftar', [PublicRegistrationController::class, 'store'])->name('public.register.store');

// Endpoint JSON ketersediaan kursi (Ajax pada form registrasi visitor & staff enrollment)
Route::get('/courses/{course}/availability', function (Course $course) {
    $enrolledCount = $course->enrollments()->count();
    $remaining = max(0, $course->quota - $enrolledCount);

    return response()->json([
        'course'    => $course->name,
        'quota'     => $course->quota,
        'enrolled'  => $enrolledCount,
        'remaining' => $remaining,
        'status'    => $course->status,
    ]);
})->name('courses.availability');

// Laporan Enrollment publik (read-only)
Route::get('/enrollments', [EnrollmentController::class, 'index'])->name('enrollments.index');

/*
|--------------------------------------------------------------------------
| Manajemen Course, Participant & Enrollment (Staff: Admin & Operator)
|--------------------------------------------------------------------------
| Perbedaan hak akses nyata pada route:
| - Admin & Operator: lihat daftar, detail, tambah, dan edit Course & Participant,
|   serta tambah Enrollment internal.
| - HANYA Admin: hapus (DELETE) Course & Participant, serta kelola akun Staff.
*/
Route::middleware(['auth', 'role:admin,operator'])->group(function () {
    // Course create, store, edit, update
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::patch('/courses/{course}', [CourseController::class, 'update']);

    // Participant index, create, store, show, edit, update
    Route::get('/participants', [ParticipantController::class, 'index'])->name('participants.index');
    Route::get('/participants/create', [ParticipantController::class, 'create'])->name('participants.create');
    Route::post('/participants', [ParticipantController::class, 'store'])->name('participants.store');
    Route::get('/participants/{participant}', [ParticipantController::class, 'show'])->name('participants.show');
    Route::get('/participants/{participant}/edit', [ParticipantController::class, 'edit'])->name('participants.edit');
    Route::put('/participants/{participant}', [ParticipantController::class, 'update'])->name('participants.update');
    Route::patch('/participants/{participant}', [ParticipantController::class, 'update']);

    // Enrollment internal oleh Staff
    Route::get('/enrollments/create', [EnrollmentController::class, 'create'])->name('enrollments.create');
    Route::post('/enrollments', [EnrollmentController::class, 'store'])->name('enrollments.store');
});

// Route Hapus (DELETE) & Kelola Akun Staff — HANYA ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');
    Route::delete('/participants/{participant}', [ParticipantController::class, 'destroy'])->name('participants.destroy');

    // Kelola Akun Admin / Operator
    Route::resource('staff', StaffController::class)->except(['show']);
});

// Katalog Course & Detail Course (dapat dilihat publik maupun staff)
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

/*
|--------------------------------------------------------------------------
| Autentikasi (Guest & Auth)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Fallback penyajian file storage publik apabila symlink public/storage belum dibuat di Windows/Laragon
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim(str_replace('..', '', $path), '/');
    abort_unless(Storage::disk('public')->exists($cleanPath), 404);

    return Storage::disk('public')->response($cleanPath);
})->where('path', '.*');
