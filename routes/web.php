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
use App\Http\Controllers\Psikolog\CatatanSesiController as PsikologCatatanSesiController;
use App\Http\Controllers\Psikolog\KlienSayaController;
use App\Http\Controllers\Klien\CatatanSesiController as KlienCatatanSesiController;
use App\Http\Controllers\CatatanSesiLampiranController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KlienController;
use App\Http\Controllers\Psikolog\DashboardController as PsikologDashboardController;
use App\Http\Controllers\Psikolog\JadwalPraktikController;
use App\Http\Controllers\Psikolog\PenyelesaianSesiController;
use App\Http\Controllers\Psikolog\PembayaranController as PsikologPembayaranController;
use App\Http\Controllers\Psikolog\KonfirmasiBookingController;

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.attempt')->middleware('throttle:5,1');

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
    Route::get('/klien/riwayat-konseling/{booking}', [RiwayatKonselingController::class, 'show'])->name('klien.riwayat-konseling.show');
    Route::get('/klien/pembayaran', [KlienPembayaranController::class, 'index'])->name('klien.pembayaran.index');
    Route::get('/klien/pembayaran/{pembayaran}', [KlienPembayaranController::class, 'show'])->name('klien.pembayaran.show');
    Route::post('/klien/pembayaran/{pembayaran}/upload-bukti', [KlienPembayaranController::class, 'uploadBukti'])->name('klien.pembayaran.upload-bukti');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('/admin/psikolog', \App\Http\Controllers\Admin\PsikologController::class)->names('admin.psikolog');
    Route::get('/admin/klien', [KlienController::class, 'index'])->name('admin.klien.index');
    Route::patch('/admin/klien/{klien}/toggle-aktif', [KlienController::class, 'toggleAktif'])->name('admin.klien.toggle-aktif');
});

Route::middleware(['auth', 'role:psikolog'])->prefix('psikolog')->name('psikolog.')->group(function () {
    Route::get('dashboard', [PsikologDashboardController::class, 'index'])->name('dashboard');
    Route::get('klien-saya', [KlienSayaController::class, 'index'])->name('klien.index');
    Route::get('klien-saya/{klien}', [KlienSayaController::class, 'show'])->name('klien.show');
    Route::get('booking/{booking}/catatan-sesi/create', [PsikologCatatanSesiController::class, 'create'])->name('catatan-sesi.create');
    Route::post('booking/{booking}/catatan-sesi', [PsikologCatatanSesiController::class, 'store'])->name('catatan-sesi.store');
    Route::get('catatan-sesi/{rekam}', [PsikologCatatanSesiController::class, 'show'])->name('catatan-sesi.show');
    Route::get('catatan-sesi/{rekam}/edit', [PsikologCatatanSesiController::class, 'edit'])->name('catatan-sesi.edit');
    Route::put('catatan-sesi/{rekam}', [PsikologCatatanSesiController::class, 'update'])->name('catatan-sesi.update');
    Route::resource('jadwal', JadwalPraktikController::class)->names('jadwal')->except(['show', 'create']);
    Route::get('booking/{booking}/selesai', [PenyelesaianSesiController::class, 'create'])->name('sesi.selesai.create');
    Route::post('booking/{booking}/selesai', [PenyelesaianSesiController::class, 'store'])->name('sesi.selesai.store');
    Route::patch('booking/{booking}/terima', [KonfirmasiBookingController::class, 'terima'])->name('booking.terima');
    Route::patch('booking/{booking}/tolak', [KonfirmasiBookingController::class, 'tolak'])->name('booking.tolak');
    Route::get('pembayaran', [PsikologPembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('pembayaran/{pembayaran}', [PsikologPembayaranController::class, 'show'])->name('pembayaran.show');
    Route::patch('pembayaran/{pembayaran}/verifikasi', [PsikologPembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');
});

Route::middleware(['auth', 'role:klien'])->prefix('klien')->name('klien.')->group(function () {
    Route::get('catatan-sesi', [KlienCatatanSesiController::class, 'index'])->name('catatan-sesi.index');
    Route::get('catatan-sesi/{rekam}', [KlienCatatanSesiController::class, 'show'])->name('catatan-sesi.show');
});

Route::middleware(['auth', 'role:psikolog,klien'])
    ->get('catatan-sesi/{rekam}/lampiran', CatatanSesiLampiranController::class)
    ->name('catatan-sesi.lampiran');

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

Route::middleware(['auth', 'role:psikolog,admin'])
    ->get('laporan', [\App\Http\Controllers\LaporanController::class, 'index'])
    ->name('laporan.index');
