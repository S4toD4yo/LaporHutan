<?php

use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LokasiController;
use App\Http\Controllers\PetaController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/peta', PetaController::class)->name('peta');

// Masuk & daftar: hanya untuk tamu. Percobaan dibatasi untuk mencegah tebak-tebakan kata sandi.
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [LoginController::class, 'create'])->name('login');
    Route::post('/masuk', [LoginController::class, 'store'])->middleware('throttle:6,1');
    Route::get('/daftar', [RegisterController::class, 'create'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'store'])->middleware('throttle:6,1');
});

Route::post('/keluar', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

// Buat laporan wajib login (flowchart: Report Page -> User Logged? -> Login/Register).
// Harus di atas /laporan/{laporan}, kalau tidak "buat" dianggap kode laporan.
Route::middleware('auth')->group(function () {
    Route::get('/laporan/buat', [LaporanController::class, 'create'])->name('laporan.create');
    Route::post('/laporan', [LaporanController::class, 'store'])
        ->middleware('throttle:kirim-laporan') // 5/menit & 20/hari per akun, lihat AppServiceProvider
        ->name('laporan.store');
    Route::get('/laporan/{laporan}/terkirim', [LaporanController::class, 'terkirim'])->name('laporan.terkirim');

    // Koordinat -> alamat untuk form laporan. Dibatasi supaya tidak membanjiri Nominatim.
    Route::get('/lokasi/alamat', [LokasiController::class, 'alamat'])
        ->middleware('throttle:30,1')
        ->name('lokasi.alamat');
});

Route::get('/laporan/{laporan}', [LaporanController::class, 'show'])->name('laporan.show');

// Panel admin: verifikasi laporan dan atur statusnya.
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminLaporanController::class, 'index'])->name('index');
    Route::get('/laporan/{laporan}', [AdminLaporanController::class, 'show'])->name('laporan.show');
    Route::patch('/laporan/{laporan}/status', [AdminLaporanController::class, 'updateStatus'])->name('laporan.status');
});
