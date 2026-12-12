<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use Illuminate\Support\Facades\Route;

// ===== Frontend publik (tanpa login) =====
Route::get('/', [HomeController::class, 'index'])->name('home');

// ===== Autentikasi =====
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ===== Backend (wajib login) =====
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('menu/export-pdf', [MenuController::class, 'exportPdf'])->name('menu.pdf');
    Route::resource('menu', MenuController::class);
});
