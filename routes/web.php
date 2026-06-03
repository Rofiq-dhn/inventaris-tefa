<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;

// Halaman yang perlu login
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Peminjam (READ ONLY dari seeder)
    Route::get('/peminjam', [PeminjamController::class, 'index'])->name('peminjam.index');
    
    // CRUD Barang
    Route::resource('barang', BarangController::class);
    
    // CRUD Peminjaman
    Route::resource('peminjaman', PeminjamanController::class);
    Route::post('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
    
    // Laporan Export PDF
    Route::get('/laporan/peminjaman/pdf', [LaporanController::class, 'exportPeminjaman'])->name('laporan.peminjaman.pdf');

});

// Auth routes (login, register, logout)
require __DIR__.'/auth.php';