@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="vk-page-heading">
    <div>
        <span class="vk-kicker">● PANEL ADMINISTRATOR</span>
        <h1>Dashboard Admin</h1>
        <p>Ringkasan data pengguna dan aktivitas platform Vibrasi Kawan.</p>
    </div>
</div>

<div class="vk-stat-grid">
    <x-card
        title="Jadwal Hari Ini"
        :value="isset($sesiHariIni) ? $sesiHariIni->count() : 0"
        subtitle="Sesi terjadwal hari ini"
        icon="bi-calendar-check"
    />
    <x-card
        title="Permintaan Baru"
        :value="isset($permintaanBaru) ? $permintaanBaru->count() : 0"
        subtitle="Menunggu konfirmasi"
        icon="bi-inbox"
    />
</div>

<section class="vk-panel">
    <div class="vk-panel-heading">
        <div>
            <h2>Selamat datang di panel admin</h2>
            <p>Kelola data master psikolog, akun klien, serta pantau laporan layanan.</p>
        </div>
    </div>

    <div class="vk-admin-note mb-3">
        <i class="bi bi-shield-check"></i>
        <span>Menu dan akses fitur tetap mengikuti role serta middleware pada route aplikasi.</span>
    </div>

    <div class="d-flex flex-wrap gap-2">
        @if (Route::has('admin.psikolog.index'))
            <a href="{{ route('admin.psikolog.index') }}" class="vk-btn vk-btn-primary">
                <i class="bi bi-person-badge"></i> Kelola Psikolog
            </a>
        @endif
        @if (Route::has('admin.klien.index'))
            <a href="{{ route('admin.klien.index') }}" class="vk-btn vk-btn-soft">
                <i class="bi bi-people"></i> Kelola Klien
            </a>
        @endif
        @if (Route::has('admin.kategori-masalah.index'))
            <a href="{{ route('admin.kategori-masalah.index') }}" class="vk-btn vk-btn-soft">
                <i class="bi bi-tags"></i> Kategori Masalah
            </a>
        @endif
    </div>
</section>
@endsection
