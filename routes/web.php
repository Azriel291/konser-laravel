<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterCrudController;
use App\Http\Controllers\PenontonController;
use Illuminate\Support\Facades\Route;

// 1. Dashboard Ringkasan
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// 2. Halaman Penonton (Event, Tiket, Merchandise, FanVoting)
Route::prefix('penonton')->name('penonton.')->group(function () {
    Route::get('/', [PenontonController::class, 'index'])->name('index');
    Route::post('/pesan-tiket', [PenontonController::class, 'pesanTiket'])->name('pesan-tiket');
    Route::post('/pesan-merch', [PenontonController::class, 'pesanMerch'])->name('pesan-merch');
    Route::post('/voting', [PenontonController::class, 'submitVoting'])->name('voting');
});

// 3. Panel Admin & Crew Gate (Verifikasi Pembayaran & Check-In Scanner)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::post('/verifikasi', [AdminController::class, 'verifikasiPembayaran'])->name('verifikasi');
    Route::post('/checkin', [AdminController::class, 'checkInTiket'])->name('checkin');
});

// 4. CRUD Data Master (9 Tabel)
Route::prefix('master')->name('master.')->group(function () {
    Route::get('/', [MasterCrudController::class, 'index'])->name('index');
    Route::post('/{entity}', [MasterCrudController::class, 'store'])->name('store');
    Route::put('/{entity}/{id}', [MasterCrudController::class, 'update'])->name('update');
    Route::delete('/{entity}/{id}', [MasterCrudController::class, 'destroy'])->name('destroy');
});
