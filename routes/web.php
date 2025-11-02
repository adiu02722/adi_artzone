<?php

use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\Beranda::class, 'index']) ->name('beranda');

// Admin Route
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [LoginController::class, 'ShowLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::middleware(['auth','admin'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });
});

Route::get('/about', [App\Http\Controllers\about::class, 'index']) ->name('tentang');
Route::resource('aktivitas', App\Http\Controllers\AktivitasController::class);
Route::get('/kontak', [App\Http\Controllers\KontakController::class, 'index']) ->name('kontak');
Route::post('/kontak/kirim', [App\Http\Controllers\KontakController::class, 'kirim']) ->name('kontak.kirim');
