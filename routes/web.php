<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// Tujuan QR Code: publik, tetapi wajib bertanda tangan digital
Route::get('/verifikasi/{siswa}', [LaporanController::class, 'verifikasi'])
    ->middleware('signed')->name('laporan.verifikasi');

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
});

// Wajib login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Dilihat admin dan guru
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('/nilai', [NilaiController::class, 'index'])->name('nilai.index');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/rekap', [LaporanController::class, 'rekap'])->name('laporan.rekap');
    Route::get('/laporan/siswa/{siswa}', [LaporanController::class, 'rapor'])->name('laporan.rapor');

    // Khusus guru
    Route::middleware('role:guru')->group(function () {
        Route::post('/nilai', [NilaiController::class, 'store'])->name('nilai.store');
        Route::delete('/nilai/{nilai}', [NilaiController::class, 'destroy'])->name('nilai.destroy');
    });

    // Khusus admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('siswa', SiswaController::class)->except(['index', 'show']);
        Route::resource('kelas', KelasController::class)->except('show')
            ->parameters(['kelas' => 'kelas']);
        Route::resource('mapel', MapelController::class)->except('show');
        Route::resource('guru', GuruController::class)->except('show');
    });
});