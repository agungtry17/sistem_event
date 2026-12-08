<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\KategoriLombaController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\NomorDadaController;
use App\Http\Controllers\HasilController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\RoleMiddleware;

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'index'])->name('login');
    Route::post('login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.proses');
});

// Hanya untuk yang sudah login dan berole admin
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->group(function () {
    Route::get('/admin-dashboard', [AdminDashboardController::class, 'index'])->name('admin-dashboard');
    Route::resource('admin-events', EventController::class);
    Route::resource('admin-kategori', KategoriLombaController::class);
    Route::resource('admin-peserta', PesertaController::class);
    Route::resource('admin-pembayaran', PembayaranController::class)->except(['edit']);
    Route::get('admin-nomordada', [NomorDadaController::class, 'index'])->name('admin-nomordada.index');
    Route::get('admin-hasil', [HasilController::class, 'index'])->name('admin-hasil.index');
    Route::post('admin-hasil', [HasilController::class, 'store'])->name('admin-hasil.store');
    Route::delete('admin-hasil/{hasil}', [HasilController::class, 'destroy'])->name('admin-hasil.destroy');
});

Route::post('logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/', [HomeController::class, 'index'])->name('Home');