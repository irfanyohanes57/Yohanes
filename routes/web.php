<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\TempatKulinerController;
use Illuminate\Support\Facades\Route;

// ===== Frontend publik (tanpa login) =====
Route::get('/', [FrontController::class, 'index'])->name('home');
Route::get('/tempat/{tempat}', [FrontController::class, 'show'])->name('tempat.show');

// ===== Login / Logout =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===== Backend (wajib login) =====
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('kuliner/export/pdf', [TempatKulinerController::class, 'exportPdf'])->name('kuliner.pdf');
    Route::resource('kuliner', TempatKulinerController::class)->parameters(['kuliner' => 'tempat']);
});
