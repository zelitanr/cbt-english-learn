<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\MateriController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\RayonController;
use App\Http\Controllers\Admin\RekapNilaiController;
use App\Http\Controllers\Admin\RombelController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\MateriController as UserMateriController;
use App\Http\Controllers\User\QuizController as UserQuizController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Guest (tanpa fitur register publik; akun siswa dikelola admin)
Route::middleware(['isGuest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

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
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('kategori', KategoriController::class)->except(['show']);
        Route::resource('materi', MateriController::class)->except(['show']);

        Route::get('/siswa/template', [SiswaController::class, 'downloadTemplate'])->name('siswa.template');
        Route::post('/siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
        Route::resource('siswa', SiswaController::class)->except(['show']);

        Route::resource('quiz', QuizController::class);

        Route::get('/rekap-nilai', [RekapNilaiController::class, 'index'])->name('rekap.index');
        Route::get('/rekap-nilai/export', [RekapNilaiController::class, 'export'])->name('rekap.export');
        Route::get('/rekap-nilai/siswa/{user}', [RekapNilaiController::class, 'siswa'])->name('rekap.siswa');
        Route::get('/rekap-nilai/hasil/{hasil}', [RekapNilaiController::class, 'detail'])->name('rekap.detail');
        Route::put('/rekap-nilai/hasil/{hasil}/koreksi', [RekapNilaiController::class, 'simpanNilaiEssay'])->name('rekap.koreksi');
    });

    // User (Siswa)
    Route::middleware(['isLoggedIn:user'])->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

        Route::get('/materi', [UserMateriController::class, 'index'])->name('materi.index');
        Route::get('/materi/{materi}', [UserMateriController::class, 'show'])->name('materi.show');
        Route::post('/materi/{materi}/selesai', [UserMateriController::class, 'complete'])->name('materi.complete');

        Route::get('/quiz', [UserQuizController::class, 'index'])->name('quiz.index');
        Route::get('/quiz/riwayat', [UserQuizController::class, 'riwayat'])->name('quiz.riwayat');
        Route::get('/quiz/hasil/{hasil}', [UserQuizController::class, 'hasil'])->name('quiz.hasil');
        Route::get('/quiz/{quiz}', [UserQuizController::class, 'show'])->name('quiz.show');
        Route::get('/quiz/{quiz}/kerjakan', [UserQuizController::class, 'kerjakan'])->name('quiz.kerjakan');
        Route::post('/quiz/{quiz}/submit', [UserQuizController::class, 'submit'])->name('quiz.submit');
    });
});
