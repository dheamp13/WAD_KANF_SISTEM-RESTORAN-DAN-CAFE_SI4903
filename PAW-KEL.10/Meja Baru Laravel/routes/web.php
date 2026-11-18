<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\AuthController;

// --- Rute Autentikasi (Bisa diakses tanpa login) ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman utama otomatis diarahkan ke login / daftar meja
Route::get('/', function () {
    return redirect()->route('meja.index');
});

// --- Rute yang Memerlukan Login (Auth Group) ---
Route::middleware(['auth'])->group(function () {

    // 1. TAMBAH & SIMPAN MEJA (Admin & Manager)
    // HARUS DILETAKKAN DI ATAS agar kata 'create' tidak dianggap sebagai parameter ID
    Route::middleware(['role:admin,manager'])->group(function () {
        Route::get('/meja/create', [MejaController::class, 'create'])->name('meja.create');
        Route::post('/meja', [MejaController::class, 'store'])->name('meja.store');
        Route::get('/meja/{meja}/edit', [MejaController::class, 'edit'])->name('meja.edit');
        Route::put('/meja/{meja}', [MejaController::class, 'update'])->name('meja.update');
    });

    // 2. LIHAT DAFTAR MEJA (Admin, Manager, Staff)
    Route::middleware(['role:admin,manager,staff'])->group(function () {
        Route::get('/meja', [MejaController::class, 'index'])->name('meja.index');
        // Catatan: Route detail meja/{meja} ditaruh di sini jika Anda butuh fitur view detail
    });

    // 3. HAPUS MEJA (Hanya Admin)
    Route::middleware(['role:admin'])->group(function () {
        Route::delete('/meja/{meja}', [MejaController::class, 'destroy'])->name('meja.destroy');
    });

});