<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
// Route /laporan/buat nanti harus ditulis DI ATAS baris ini, kalau tidak "buat" dianggap kode laporan.
Route::get('/laporan/{laporan}', [LaporanController::class, 'show'])->name('laporan.show');
