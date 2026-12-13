<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SupplierController;

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->name('login.store');
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('menu', MenuController::class);
    Route::redirect('/menus', '/menu');

    Route::resource('meja', MejaController::class);
    Route::redirect('/mejas', '/meja');

    Route::resource('staff', StaffController::class);
    Route::resource('suppliers', SupplierController::class);
});

Route::get('/api/menu', function () {
    return \App\Models\Menu::all();
});