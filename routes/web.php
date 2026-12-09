<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Klien\DashboardController as KlienDashboardController;
use App\Http\Controllers\Klien\BookingController;
use App\Http\Controllers\Klien\CariPsikologController;
use App\Http\Controllers\Klien\RiwayatKonselingController;
use App\Http\Controllers\Klien\PembayaranController as KlienPembayaranController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Psikolog\DashboardController as PsikologDashboardController;
use App\Http\Controllers\Psikolog\JadwalPraktikController;
use App\Http\Controllers\Psikolog\PenyelesaianSesiController;
use App\Http\Controllers\Psikolog\PembayaranController as PsikologPembayaranController;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.attempt');

    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.store');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

Route::get('/pembayaran/{pembayaran}/bukti', [KlienPembayaranController::class, 'bukti'])
    ->name('pembayaran.bukti')
    ->middleware('auth');

Route::middleware(['auth', 'role:klien'])->group(function () {
    Route::get('/klien/dashboard', [KlienDashboardController::class, 'index'])->name('klien.dashboard');
    Route::get('/klien/cari-psikolog', [CariPsikologController::class, 'index'])->name('klien.cari-psikolog.index');
    Route::get('/klien/cari-psikolog/{psikolog}', [CariPsikologController::class, 'show'])->name('klien.cari-psikolog.show');
    Route::post('/klien/booking', [BookingController::class, 'store'])->name('klien.booking.store');
    Route::get('/klien/riwayat-konseling', [RiwayatKonselingController::class, 'index'])->name('klien.riwayat-konseling.index');
    Route::get('/klien/pembayaran', [KlienPembayaranController::class, 'index'])->name('klien.pembayaran.index');
    Route::get('/klien/pembayaran/{pembayaran}', [KlienPembayaranController::class, 'show'])->name('klien.pembayaran.show');
    Route::post('/klien/pembayaran/{pembayaran}/upload-bukti', [KlienPembayaranController::class, 'uploadBukti'])->name('klien.pembayaran.upload-bukti');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('/admin/psikolog', \App\Http\Controllers\Admin\PsikologController::class)->names('admin.psikolog');
});

Route::middleware(['auth', 'role:psikolog'])->group(function () {
    Route::get('/psikolog/dashboard', [PsikologDashboardController::class, 'index'])->name('psikolog.dashboard');
    Route::resource('/psikolog/jadwal', JadwalPraktikController::class)
        ->names('psikolog.jadwal')
        ->except(['show', 'create']);
    Route::get('/psikolog/booking/{booking}/selesai', [PenyelesaianSesiController::class, 'create'])->name('psikolog.sesi.selesai.create');
    Route::post('/psikolog/booking/{booking}/selesai', [PenyelesaianSesiController::class, 'store'])->name('psikolog.sesi.selesai.store');
    Route::get('/psikolog/pembayaran', [PsikologPembayaranController::class, 'index'])->name('psikolog.pembayaran.index');
    Route::get('/psikolog/pembayaran/{pembayaran}', [PsikologPembayaranController::class, 'show'])->name('psikolog.pembayaran.show');
    Route::patch('/psikolog/pembayaran/{pembayaran}/verifikasi', [PsikologPembayaranController::class, 'verifikasi'])->name('psikolog.pembayaran.verifikasi');
});

Route::middleware(['auth', 'role:admin'])
->prefix('admin')
->name('admin.')
->group(function () {
    Route::resource('kategori-masalah', \App\Http\Controllers\Admin\KategoriMasalahController::class)
    ->parameters(['kategori-masalah' => 'kategori'])
    ->except(['create', 'show']);
    Route::patch('kategori-masalah/{kategori}/toggle', [\App\Http\Controllers\Admin\KategoriMasalahController::class, 'toggle'])
    ->name('kategori-masalah.toggle');
});
