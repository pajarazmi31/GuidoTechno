<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KaryaController;
use App\Http\Controllers\Admin\KontenController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    // CRUD Karya
    Route::get('/admin/karya', [KaryaController::class, 'index'])->name('admin.karya');
    Route::post('/admin/karya', [KaryaController::class, 'store'])->name('admin.karya.store');
    Route::put('/admin/karya/{karya}', [KaryaController::class, 'update'])->name('admin.karya.update');
    Route::delete('/admin/karya/{karya}', [KaryaController::class, 'destroy'])->name('admin.karya.destroy');

    // Kelola Konten
    Route::get('/admin/konten', [KontenController::class, 'index'])->name('admin.konten');
    Route::put('/admin/konten/{group}', [KontenController::class, 'update'])->name('admin.konten.update');
});