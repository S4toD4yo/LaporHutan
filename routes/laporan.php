<?php

use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

// Sementara: boleh ditimpa route backend, asal namanya tetap laporan.index dan laporan.show
Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
Route::get('/laporan/{kode}', [LaporanController::class, 'show'])->name('laporan.show');
