<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CrewController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MasterCrudController;
use App\Http\Controllers\PenontonController;
use Illuminate\Support\Facades\Route;
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/konser', [HomeController::class, 'konserLibrary'])->name('konser.library');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware('role:PENONTON,ADMIN')->prefix('penonton')->name('penonton.')->group(function () {
    Route::get('/', [PenontonController::class, 'index'])->name('index');
    Route::post('/pesan-tiket', [PenontonController::class, 'pesanTiket'])->name('pesan-tiket');
    Route::post('/pesan-merch', [PenontonController::class, 'pesanMerch'])->name('pesan-merch');
    Route::post('/voting', [PenontonController::class, 'submitVoting'])->name('voting');
});
Route::middleware('role:CREW,ADMIN')->prefix('crew')->name('crew.')->group(function () {
    Route::get('/', [CrewController::class, 'index'])->name('index');
    Route::post('/checkin', [CrewController::class, 'checkInTiket'])->name('checkin');
    Route::post('/lokasi/{id}/kepadatan', [CrewController::class, 'updateKepadatan'])->name('lokasi.kepadatan');
    Route::post('/merch/{id}/pickup', [CrewController::class, 'pickupMerch'])->name('merch.pickup');
    Route::post('/merch/pickup-by-code', [CrewController::class, 'pickupMerchByCode'])->name('merch.pickup-code');
});
Route::middleware('role:ADMIN')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/verifikasi', [AdminController::class, 'verifikasiPembayaran'])->name('verifikasi');
        Route::post('/checkin', [AdminController::class, 'checkInTiket'])->name('checkin');
    });

    Route::prefix('master')->name('master.')->group(function () {
        Route::get('/', [MasterCrudController::class, 'index'])->name('index');
        Route::post('/{entity}', [MasterCrudController::class, 'store'])->name('store');
        Route::put('/{entity}/{id}', [MasterCrudController::class, 'update'])->name('update');
        Route::delete('/{entity}/{id}', [MasterCrudController::class, 'destroy'])->name('destroy');
    });
});
