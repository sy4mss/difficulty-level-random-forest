<?php

use App\Http\Controllers\KlasifikasiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\UploadController;
use Illuminate\Support\Facades\Route;


// Halaman Login (Hanya untuk yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

// Halaman Utama (Hanya untuk yang sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/', [PageController::class, 'dashboard'])->name('dashboard');
    Route::post('/proses', [UploadController::class, 'processUpload'])->name('upload.processUpload');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    Route::get('/klasifikasi', [PageController::class, 'klasifikasi'])->name('klasifikasi.index');
    Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
    Route::get('/result', [PageController::class, 'hasilKlasifikasi'])->name('hasilKlasifikasi');
    Route::get('/data', [PageController::class, 'data'])->name('data');
});
