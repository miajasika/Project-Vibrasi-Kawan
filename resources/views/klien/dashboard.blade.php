@extends('layouts.app')

@section('title', 'Dashboard Klien')

@section('content')
<div class="vk-page-heading">
    <div>
        <span class="vk-kicker">● RUANG KONSELING PRIBADI</span>
        <h1>Halo, {{ auth()->user()->name ?? 'Sahabat' }} 👋</h1>
        <p>Bagaimana kabarmu hari ini? Ruang amanmu selalu siap mendengarkan tanpa menghakimi.</p>
    </div>
    @if (Route::has('klien.cari-psikolog.index'))
        <a href="{{ route('klien.cari-psikolog.index') }}" class="vk-btn vk-btn-primary vk-heading-action">
            <i class="bi bi-calendar-plus"></i> Booking Sesi Baru
        </a>
    @endif
</div>

<section class="vk-panel">
    <div class="vk-panel-heading">
        <div class="vk-panel-icon"><i class="bi bi-calendar2-check"></i></div>
        <div>
            <h2>Sesi Mendatang</h2>
            <p>Jadwal konsultasi aktif yang telah dikonfirmasi</p>
        </div>
        <span class="vk-count-pill">{{ isset($sesiMendatang) ? $sesiMendatang->count() : 0 }} Sesi Terjadwal</span>
    </div>

    @forelse ($sesiMendatang ?? [] as $booking)
        @php
            $jadwal = $booking->jadwalPraktik;
            $psikolog = $jadwal?->psikolog;
            $namaPsikolog = $psikolog?->user?->name ?? 'Psikolog';
            $tanggal = $jadwal?->tanggal
                ? \Illuminate\Support\Carbon::parse($jadwal->tanggal)->locale('id')->translatedFormat('l, d F Y')
                : '-';
            $jamMulai = $jadwal?->jam_mulai ? \Illuminate\Support\Carbon::parse($jadwal->jam_mulai)->format('H:i') : '-';
            $jamSelesai = $jadwal?->jam_selesai ? \Illuminate\Support\Carbon::parse($jadwal->jam_selesai)->format('H:i') : '-';
            $isOffline = strtolower((string) $booking->mode) === 'offline';
        @endphp
        <article class="vk-session-card">
            <div class="vk-session-top">
                <div class="vk-person-info">
                    <span class="vk-avatar vk-avatar-xl"><i class="bi bi-person"></i></span>
                    <div>
                        <h3>{{ $namaPsikolog }}</h3>
                        <p>{{ $psikolog?->spesialisasi ?? 'Psikolog Klinis' }}</p>
                    </div>
                </div>
                <span class="vk-session-mode">
                    <i class="bi {{ $isOffline ? 'bi-geo-alt' : 'bi-camera-video' }}"></i>
                    {{ ucfirst($booking->mode ?? 'Sesi Konseling') }}
                </span>
            </div>
                <div class="vk-session-detail">
                    <div>
                        <strong><i class="bi bi-calendar-event"></i> {{ $tanggal }}</strong>
                        <span class="vk-dot">•</span>
                        <span>{{ $jamMulai }} - {{ $jamSelesai }} WIB</span>
                    </div>

                    @if ($isOffline)
                        <span><i class="bi bi-geo-alt"></i> {{ $booking->lokasi ?: 'Lokasi menyusul' }}</span>
                    @elseif ($booking->link_meet)
                        <a href="{{ $booking->link_meet }}" target="_blank" rel="noopener noreferrer"
                        class="vk-btn vk-btn-primary">
                            <i class="bi bi-camera-video"></i> Gabung Google Meet
                        </a>
                    @else
                        <span class="vk-status-wait">Link Meet belum tersedia</span>
                    @endif
                </div>
        </article>
    @empty
        <div class="vk-empty-state">
            <i class="bi bi-calendar-heart"></i>
            <h3>Belum ada sesi terjadwal</h3>
            <p>Kamu bisa mulai dengan menemukan psikolog yang sesuai dengan kebutuhanmu.</p>
            @if (Route::has('klien.cari-psikolog.index'))
                <a class="vk-btn vk-btn-primary" href="{{ route('klien.cari-psikolog.index') }}">Cari Psikolog</a>
            @endif
        </div>
    @endforelse
</section>

@if (isset($riwayatSingkat) && $riwayatSingkat->isNotEmpty())
<section class="vk-panel vk-history-panel">
    <div class="vk-panel-heading">
        <div>
            <h2>Riwayat Konseling</h2>
            <p>Beberapa sesi yang telah kamu selesaikan</p>
        </div>
        @if (Route::has('klien.riwayat-konseling.index'))
            <a href="{{ route('klien.riwayat-konseling.index') }}" class="vk-text-link">
                Lihat riwayat <i class="bi bi-arrow-right"></i>
            </a>
        @endif
    </div>

    @foreach ($riwayatSingkat as $riwayat)
        <div class="vk-history-row">
            <span class="vk-history-icon"><i class="bi bi-check2-circle"></i></span>
            <div>
                <strong>{{ $riwayat->jadwalPraktik?->psikolog?->user?->name ?? 'Psikolog' }}</strong>
                <small>
                    {{ $riwayat->jadwalPraktik?->tanggal
                        ? \Illuminate\Support\Carbon::parse($riwayat->jadwalPraktik->tanggal)->locale('id')->translatedFormat('l, d F Y')
                        : '-' }}
                </small>
            </div>
            <span class="vk-status-done ms-auto">Selesai</span>
        </div>
    @endforeach
</section>
@endif
@endsection
