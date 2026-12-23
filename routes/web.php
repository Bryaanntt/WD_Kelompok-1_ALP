<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CalculatorController;
use App\Http\Controllers\Web\CompanyProfileController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\RecommendationController;
use Illuminate\Support\Facades\Route;

// Halaman Beranda publik
Route::get('/', [HomeController::class, 'index'])->name('home');

// Autentikasi (Guest)
Route::middleware('guest')->group(function (): void {
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->name('register.store');

    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->name('login.store');
});

// Fitur Terautentikasi (Session Web)
Route::middleware('auth')->group(function (): void {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');

    // Profil Perusahaan
    Route::get('/profil-perusahaan', [CompanyProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil-perusahaan', [CompanyProfileController::class, 'update'])->name('profile.update');

    // Kalkulator Emisi Karbon (15 Kategori Scope 1, 2, 3)
    Route::get('/kalkulator', [CalculatorController::class, 'index'])->name('calculator.index');
    Route::get('/kalkulator/{scope}/{category:slug}', [CalculatorController::class, 'showCategory'])
        ->whereIn('scope', ['1', '2', '3'])
        ->name('calculator.category');
    Route::post('/kalkulator/entries', [CalculatorController::class, 'storeEntry'])->name('calculator.entries.store');
    Route::put('/kalkulator/entries/{entry}', [CalculatorController::class, 'updateEntry'])->name('calculator.entries.update');
    Route::delete('/kalkulator/entries/{entry}', [CalculatorController::class, 'destroyEntry'])->name('calculator.entries.destroy');
    Route::post('/kalkulator/reports/{report}/finalize', [CalculatorController::class, 'finalizeReport'])->name('calculator.reports.finalize');

    // Dasbor Emisi Karbon
    Route::get('/dasbor', [DashboardController::class, 'index'])->name('dashboard');

    // Target & Rekomendasi Pengurangan Emisi
    Route::get('/target-rekomendasi', [RecommendationController::class, 'index'])->name('recommendations.index');
    Route::post('/target-rekomendasi/{recommendation}/apply', [RecommendationController::class, 'apply'])->name('recommendations.apply');
    Route::put('/target-rekomendasi/target', [RecommendationController::class, 'updateTarget'])->name('targets.update');
});
