<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\StaffController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('menu.index');
});

// Menu Routes (Everyone can view)
Route::get('/menu', [MenuController::class, 'index'])
    ->name('menu.index');

// Admin Only Routes (Menu & Staff)
Route::middleware(['auth', 'admin'])->group(function () {

    // --- Fitur Menu (Andi Safira) ---
    Route::get('/menu/create', [MenuController::class, 'create'])
        ->name('menu.create');

    Route::post('/menu', [MenuController::class, 'store'])
        ->name('menu.store');

    Route::get('/menu/{menu}/edit', [MenuController::class, 'edit'])
        ->name('menu.edit');

    Route::put('/menu/{menu}', [MenuController::class, 'update'])
        ->name('menu.update');

    Route::delete('/menu/{menu}', [MenuController::class, 'destroy'])
        ->name('menu.destroy');

    // --- Fitur Staff (Misbah) ---
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/detail', [StaffController::class, 'detail'])->name('staff.detail');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{staff}/edit', [StaffController::class, 'edit'])->name('staff.edit');
    Route::put('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');

});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Registration Routes
Route::get('/register', [RegisterController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.process');