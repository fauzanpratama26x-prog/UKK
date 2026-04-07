<?php

use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\ProfileController;
use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $totalJenis = Kendaraan::count();
    $totalPelanggan = Pelanggan::count();
    $peminjamanAktif = Peminjaman::where('status', 'dipinjam')->count();
    $peminjamanTerbaru = Peminjaman::with(['pelanggan', 'kendaraan'])->latest()->take(5)->get();

    return view('dashboard', compact('totalJenis', 'totalPelanggan', 'peminjamanAktif', 'peminjamanTerbaru'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('kendaraan', KendaraanController::class);
    Route::resource('pelanggan', PelangganController::class);
    Route::resource('peminjaman', PeminjamanController::class);
});

Route::get('/peminjaman/{id}/kembali', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');

require __DIR__.'/auth.php';
