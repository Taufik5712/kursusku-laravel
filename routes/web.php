<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProfileController;
use App\Models\Course;

/*
|--------------------------------------------------------------------------
| Pertemuan 7 — Route, Controller, Blade
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Pertemuan 11 — Resource Course CRUD lengkap
|--------------------------------------------------------------------------
| Route::resource sudah mendaftarkan index, create, store, show, edit,
| update, dan destroy. Show/edit/update memakai route model binding.
| Validasi store/update ada di StoreCourseRequest dan UpdateCourseRequest.
|
| Jangan ubah migration. Schema courses tetap dari pertemuan 10.
*/
Route::resource('courses', CourseController::class);

/*
|--------------------------------------------------------------------------
| Pertemuan 12 — Enrollment nyata (Participant + Course lewat Enrollment)
|--------------------------------------------------------------------------
| Menggantikan closure /pendaftaran sementara dari Pertemuan 9 (lihat
| CATATAN-MIGRASI.md, bagian "Yang BELUM dimigrasikan" di Pertemuan 10 —
| ini tahap lanjutan yang dimaksud).
|
| Route::resource(...)->only(['index','create','store']) otomatis membuat:
|   GET  /enrollments/create  -> enrollments.create
|   POST /enrollments         -> enrollments.store
|   GET  /enrollments         -> enrollments.index  (laporan relasional)
| update/destroy sengaja tidak dibuka di pertemuan ini — scope-nya hanya
| create + store + report sesuai panduan.
*/
Route::resource('enrollments', EnrollmentController::class)
    ->only(['index', 'create', 'store']);

/*
|--------------------------------------------------------------------------
| Pertemuan 10 — Availability membaca dari database
|--------------------------------------------------------------------------
| Diperbarui di Pertemuan 12: dropdown course pada form enrollment sekarang
| mengirim course_id (foreign key numerik), bukan code lagi — karena
| course_id itulah yang disimpan ke tabel enrollments. Supaya widget "cek
| sisa kursi" di resources/js/app.js tetap jalan tanpa diubah, binding
| kolom diganti dari {course:code} menjadi {course} (default = id).
*/
Route::get('/courses/{course}/availability', function (Course $course) {
    return response()->json([
        'course'    => $course->name,
        'remaining' => $course->quota,
        'status'    => $course->status,
    ]);
})->name('courses.availability');

/*
|--------------------------------------------------------------------------
| UAS Project Akhir — Autentikasi (login, register, lupa password, profil)
|--------------------------------------------------------------------------
| - Halaman Beranda, Daftar Kursus, Pendaftaran, dan Laporan TETAP publik,
|   jadi semua navigasi tetap bisa diakses (syarat soal).
| - Hanya halaman Profil Saya yang wajib login (middleware 'auth').
| - Logout memakai POST + @csrf (bukan link GET) demi keamanan.
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1') // maks. 6 percobaan per menit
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
