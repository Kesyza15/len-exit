<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PesertaDashboardController;
use App\Http\Controllers\MentorDashboardController;
use App\Http\Controllers\HcsDashboardController;
use App\Http\Controllers\SatpamDashboardController;
use App\Http\Controllers\PermitController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

// Route auth dari Breeze (login, register, dll)
require __DIR__.'/auth.php';

// Group route yang membutuhkan autentikasi
Route::middleware(['auth'])->group(function () {

    // Profile routes (dari Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard redirect (opsional: arahkan /dashboard ke sesuai role)
    Route::get('/dashboard', function () {
        $user = Auth::user();
        return match($user->role) {
            'peserta' => redirect()->route('peserta.dashboard'),
            'mentor'  => redirect()->route('mentor.dashboard'),
            'hcs'     => redirect()->route('hcs.dashboard'),
            'satpam'  => redirect()->route('satpam.dashboard'),
            default   => redirect('/'),
        };
    })->name('dashboard');

    // === PESERTA ===
    Route::middleware(['role:peserta'])->prefix('peserta')->name('peserta.')->group(function () {
        Route::get('/dashboard', [PesertaDashboardController::class, 'index'])->name('dashboard');
        Route::resource('permits', PermitController::class)->only(['index', 'create', 'store']);
        Route::get('permits/{permit}/download', [PermitController::class, 'download'])->name('permits.download');
    });

    // === MENTOR ===
    Route::middleware(['role:mentor'])->prefix('mentor')->name('mentor.')->group(function () {
        Route::get('/dashboard', [MentorDashboardController::class, 'index'])->name('dashboard');
        Route::post('/permits/{permit}/approve', [PermitController::class, 'approveByMentor'])->name('permits.approve');
        Route::post('/permits/{permit}/reject', [PermitController::class, 'rejectByMentor'])->name('permits.reject');
    });

    // === HCS ===
    Route::middleware(['role:hcs'])->prefix('hcs')->name('hcs.')->group(function () {
        Route::get('/dashboard', [HcsDashboardController::class, 'index'])->name('dashboard');
        Route::post('/permits/{permit}/approve', [PermitController::class, 'approveByHcs'])->name('permits.approve');
        Route::post('/permits/{permit}/reject', [PermitController::class, 'rejectByHcs'])->name('permits.reject');
        Route::resource('users', UserManagementController::class);
    });

    // === SATPAM ===
    Route::middleware(['role:satpam'])->prefix('satpam')->name('satpam.')->group(function () {
        Route::get('/dashboard', [SatpamDashboardController::class, 'index'])->name('dashboard');
        Route::post('/verify', [SatpamDashboardController::class, 'verify'])->name('verify');
    });
});