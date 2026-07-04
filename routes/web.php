<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CvBuilderController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - CV-KITA
|--------------------------------------------------------------------------
| Pembagian route berdasarkan role:
|   - Public: halaman landing
|   - Auth: CV Builder (user)
|   - Auth + Admin: Dashboard Admin, CRUD User
|--------------------------------------------------------------------------
*/

// ===== HALAMAN UTAMA (LANDING PAGE) =====
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ===== PUBLIC LIVE CV =====
Route::get('/u/{username}', [\App\Http\Controllers\PublicCvController::class, 'show'])->name('public.cv');

// ===== USER DASHBOARD (redirect sesuai role) =====
Route::get('/dashboard', function () {
    // Jika admin, redirect ke admin dashboard
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    // Jika user biasa, redirect ke CV builder
    return redirect()->route('cv-builder.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// ===== ROUTE USER: CV BUILDER =====
Route::middleware(['auth'])->group(function () {
    // Halaman utama CV builder (form + preview)
    Route::get('/cv-builder', [CvBuilderController::class, 'index'])->name('cv-builder.index');

    // Simpan draft CV ke database
    Route::post('/cv-builder/save', [CvBuilderController::class, 'save'])->name('cv-builder.save');

    // Download CV sebagai PDF
    Route::get('/cv-builder/pdf', [CvBuilderController::class, 'downloadPdf'])->name('cv-builder.pdf');

    // Route profil Breeze (edit, update, delete)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===== ROUTE ADMIN: DASHBOARD + CRUD USER =====
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard utama admin (statistik)
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Manajemen user (index, edit, update, destroy)
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{cp}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{cp}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{cp}', [AdminUserController::class, 'destroy'])->name('users.destroy');
});

require __DIR__.'/auth.php';
