<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\TiketController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\AdminController;

// ── Root: redirect ke login ──
Route::get('/', fn() => redirect()->route('login'));

// ── AUTH (guest only) ──
Route::middleware('guest')->group(function () {
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login'])->name('login.post');
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// ── PROTECTED (harus login) ──
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Beranda
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');

    // Pemesanan – alur: kursi → pembayaran → konfirmasi → simpan → sukses
    Route::prefix('pemesanan')->name('pemesanan.')->group(function () {
        Route::get('/{jadwal}/kursi',             [PemesananController::class, 'kursi'])->name('kursi');
        Route::get('/{jadwal}/pembayaran',        [PemesananController::class, 'pembayaran'])->name('pembayaran');
        Route::post('/{jadwal}/konfirmasi',       [PemesananController::class, 'konfirmasi'])->name('konfirmasi');
        Route::post('/{jadwal}/simpan',           [PemesananController::class, 'simpan'])->name('simpan');
        Route::get('/sukses/{pemesanan}',         [PemesananController::class, 'sukses'])->name('sukses');
    });

    // Tiket (riwayat)
    Route::get('/tiket', [TiketController::class, 'index'])->name('tiket');

    // Profil
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');

    // Bantuan
    Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan');

    // Admin – Ekspedisi & Riwayat Penumpang
    Route::get('/admin', [AdminController::class, 'index'])->name('admin');
});
