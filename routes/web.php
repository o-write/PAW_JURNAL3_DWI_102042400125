<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\DashboardController;

// ================== PERBAIKAN DISINI ==================
// Tambahkan route ini agar saat buka localhost:8000 langsung masuk ke dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});
// ======================================================

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// ==================1==================
// Tambahkan route GET ke /profil yang memanggil method index() dari MahasiswaController
Route::get('/profil', [MahasiswaController::class, 'index'])->name('profil');
