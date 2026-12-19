<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'auth.login');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

// Sample data for the frontend preview, shared by the overview and report receipt.
$report = [
    'number' => 'LH-120126-001',
    'status' => 'Menunggu Verifikasi',
    'category' => 'Asap & Titik Panas',
    'title' => 'Api di lahan gambut',
    'location' => 'Bukit Batu, Palangka Raya, Kalimantan Tengah',
    'description' => 'Terlihat asap tebal dari sisi timur lahan, sekitar 200 meter dari permukiman warga.',
];

Route::view('/beranda', 'auth.home', compact('report'))->name('home');
Route::view('/konfirmasi', 'auth.confirm', compact('report'))->name('reports.confirmation');
