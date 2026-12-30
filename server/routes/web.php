<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanReturnController;
use App\Http\Controllers\ReportController;

// ========================================
// HALAMAN UTAMA
// ========================================
Route::get('/', function () {
    return view('welcome');
});

// ========================================
// DASHBOARD
// ========================================
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// ========================================
// ROUTE PENGGUNA YANG SUDAH LOGIN
// ========================================
Route::middleware(['auth'])->group(function () {

    // PROFILE
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    // JOBS
    Route::resource('jobs', JobController::class);
});

// ========================================
// ADMIN
// ========================================
Route::middleware(['auth', 'admin'])->group(function () {

    // ====================================
    // BUKU
    // ====================================
    Route::resource('books', BookController::class);

    // ====================================
    // KATEGORI
    // ====================================
    Route::resource('categories', CategoryController::class);

    // ====================================
    // ANGGOTA
    // ====================================
    Route::resource('members', MemberController::class);

    // ====================================
    // PENGGUNA
    // ====================================
    Route::resource('users', UserController::class);

    // ====================================
    // PEMINJAMAN
    // ====================================
    Route::resource('loans', LoanController::class)
        ->except(['show']);

    Route::post('/loans/{loan}/approve', [LoanController::class, 'approve'])
        ->name('loans.approve');

    Route::post('/loans/{loan}/reject', [LoanController::class, 'reject'])
        ->name('loans.reject');

    // ====================================
    // PENGEMBALIAN BUKU
    // ====================================

    // Menampilkan data pengembalian
    Route::get('/returns', [LoanReturnController::class, 'index'])
        ->name('returns.index');

    // Menampilkan form tambah pengembalian
    Route::get('/returns/create', [LoanReturnController::class, 'create'])
        ->name('returns.create');

    // Menyimpan pengajuan pengembalian
    Route::post('/returns', [LoanReturnController::class, 'store'])
        ->name('returns.store');

    // Menyetujui pengembalian
    Route::patch('/returns/{return}/approve', [LoanReturnController::class, 'approve'])
        ->name('returns.approve');

    // Menolak pengembalian
    Route::patch('/returns/{return}/reject', [LoanReturnController::class, 'reject'])
        ->name('returns.reject');

    // ====================================
    // LAPORAN
    // ====================================
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    // ====================================
    // PENGELOLAAN PEKERJAAN
    // ====================================
    Route::post('/jobs/{job}/activate', [JobController::class, 'activate'])
        ->name('jobs.activate');

    Route::post('/jobs/{job}/deactivate', [JobController::class, 'deactivate'])
        ->name('jobs.deactivate');

    Route::post('/jobs/{job}/premium', [JobController::class, 'premium'])
        ->name('jobs.premium');

    Route::post('/jobs/{job}/unpremium', [JobController::class, 'unpremium'])
        ->name('jobs.unpremium');

    // ====================================
    // PENGATURAN
    // ====================================
    Route::get('/settings', [SettingController::class, 'index'])
        ->name('settings.index');

    Route::put('/settings', [SettingController::class, 'update'])
        ->name('settings.update');
});

// ========================================
// AUTHENTICATION LARAVEL BREEZE
// ========================================
require __DIR__.'/auth.php';
