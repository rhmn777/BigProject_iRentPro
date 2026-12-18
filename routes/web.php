<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IphoneModelController;
use App\Http\Controllers\IphoneUnitController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\RenterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Guest Routes (Login & Register)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Authenticated Routes (Dashboard + 4 Modul CRUD + Logout)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('iphone-models', IphoneModelController::class)->except(['show']);
    Route::resource('iphone-units', IphoneUnitController::class)->except(['show']);
    Route::resource('renters', RenterController::class)->except(['show']);
    Route::resource('rentals', RentalController::class)->except(['show']);
    Route::patch('rentals/{rental}/return', [RentalController::class, 'returnUnit'])->name('rentals.return');
});