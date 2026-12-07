<?php

use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\MateriController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\RekapNilaiController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest
Route::middleware(['isGuest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update.reset');
});

// Harus login
Route::middleware(['isLoggedIn'])->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Admin (Guru)
    Route::middleware(['isAdmin'])->prefix('admin')->name('admin.')->group(function () {

        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::resource('kategori', KategoriController::class)->except(['show']);
        Route::resource('materi', MateriController::class)->except(['show']);
        Route::resource('siswa', SiswaController::class)->except(['show']);
        Route::resource('quiz', QuizController::class)->except(['show']);

        Route::get('/rekap-nilai', [RekapNilaiController::class, 'index'])->name('rekap.index');
        Route::get('/rekap-nilai/export', [RekapNilaiController::class, 'export'])->name('rekap.export');
    });

    // User (Siswa)
    Route::middleware(['isLoggedIn:user'])->prefix('user')->name('user.')->group(function () {

        Route::get('/dashboard', [\App\Http\Controllers\User\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/materi', [\App\Http\Controllers\User\MateriController::class, 'index'])->name('materi.index');
        Route::get('/materi/{materi}', [\App\Http\Controllers\User\MateriController::class, 'show'])->name('materi.show');
        Route::post('/materi/{materi}/selesai', [\App\Http\Controllers\User\MateriController::class, 'complete'])->name('materi.complete');

        Route::get('/quiz', [\App\Http\Controllers\User\QuizController::class, 'index'])->name('quiz.index');
        Route::get('/quiz/riwayat', [\App\Http\Controllers\User\QuizController::class, 'riwayat'])->name('quiz.riwayat');
        Route::get('/quiz/hasil/{hasil}', [\App\Http\Controllers\User\QuizController::class, 'hasil'])->name('quiz.hasil');
        Route::get('/quiz/{quiz}', [\App\Http\Controllers\User\QuizController::class, 'show'])->name('quiz.show');
        Route::get('/quiz/{quiz}/kerjakan', [\App\Http\Controllers\User\QuizController::class, 'kerjakan'])->name('quiz.kerjakan');
        Route::post('/quiz/{quiz}/submit', [\App\Http\Controllers\User\QuizController::class, 'submit'])->name('quiz.submit');
    });
});
