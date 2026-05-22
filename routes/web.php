<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\StatistikController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect('/admin/dashboard');
    }
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';

// Admin routes
Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
Route::get('/admin/anggota', [AdminController::class, 'anggota'])->name('admin.anggota');
Route::get('/admin/statistik', [StatistikController::class, 'index'])->name('admin.statistik');
Route::resource('/admin/buku', BukuController::class)->names('admin.buku');
Route::get('/admin/peminjaman', [PeminjamanController::class, 'index'])->name('admin.peminjaman.index');
Route::post('/admin/peminjaman/{peminjaman}/approve', [PeminjamanController::class, 'approve'])->name('admin.peminjaman.approve');
Route::post('/admin/peminjaman/{peminjaman}/tolak', [PeminjamanController::class, 'tolak'])->name('admin.peminjaman.tolak');
Route::post('/admin/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('admin.peminjaman.kembalikan');

// Peminjam routes
Route::middleware(['auth'])->group(function () {
    Route::get('/peminjam/dashboard', [PeminjamController::class, 'dashboard'])->name('peminjam.dashboard');
    Route::post('/peminjam/pinjam/{buku}', [PeminjamController::class, 'pinjam'])->name('peminjam.pinjam');
    Route::get('/peminjam/riwayat', [PeminjamController::class, 'riwayat'])->name('peminjam.riwayat');
});