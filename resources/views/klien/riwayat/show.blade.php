@extends('layouts.app')
@section('title', 'Detail Sesi Konseling')

@section('content')
<h1 class="vk-page-heading">Detail Sesi Konseling</h1>

<div class="vk-panel mb-3">
    <dl class="row mb-0">
        <dt class="col-sm-3">Psikolog</dt>
        <dd class="col-sm-9">{{ $booking->jadwalPraktik->psikolog->user->name }}</dd>

        <dt class="col-sm-3">Jadwal</dt>
        <dd class="col-sm-9">
            {{ $booking->jadwalPraktik->tanggal->locale('id')->translatedFormat('l, d F Y') }},
            {{ substr($booking->jadwalPraktik->jam_mulai, 0, 5) }}–{{ substr($booking->jadwalPraktik->jam_selesai, 0, 5) }} WIB
        </dd>

        <dt class="col-sm-3">Mode</dt>
        <dd class="col-sm-9">{{ ucfirst($booking->mode) }}</dd>

        <dt class="col-sm-3">{{ $booking->mode === 'online' ? 'Link Meet' : 'Lokasi' }}</dt>
        <dd class="col-sm-9">
            @if ($booking->mode === 'online')
                @if ($booking->link_meet)
                    <a href="{{ $booking->link_meet }}" target="_blank" rel="noopener noreferrer" class="vk-btn vk-btn-primary">
                        <i class="bi bi-camera-video"></i> Gabung Google Meet
                    </a>
                @else
                    <span class="vk-status-wait">Link Meet belum tersedia</span>
                @endif
            @else
                {{ $booking->lokasi ?: 'Lokasi menyusul' }}
            @endif
        </dd>

        <dt class="col-sm-3">Catatan Anda</dt>
        <dd class="col-sm-9">{{ $booking->catatan_klien ?: '-' }}</dd>

        <dt class="col-sm-3">Status</dt>
        <dd class="col-sm-9">{{ ucfirst(str_replace('_', ' ', $booking->status)) }}</dd>

        @if ($booking->status === 'ditolak')
            <dt class="col-sm-3">Alasan penolakan</dt>
            <dd class="col-sm-9">{{ $booking->alasan_penolakan }}</dd>
        @endif
    </dl>
</div>

<div class="vk-panel">
    <h2 class="vk-panel-heading">Catatan Psikolog</h2>
    @if ($rekam)
        <p>{{ $rekam->catatan_teks }}</p>
        <p>
            @foreach ($rekam->kategoriMasalah as $k)
                <span class="vk-count-pill">{{ $k->nama }}</span>
            @endforeach
        </p>
        @if ($rekam->file)
            <a href="{{ route('catatan-sesi.lampiran', $rekam) }}" class="vk-btn vk-btn-soft">
                <i class="bi bi-download"></i> Unduh Lampiran
            </a>
        @endif
    @else
        <div class="vk-empty-state">Catatan sesi belum tersedia.</div>
    @endif
</div>

<a href="{{ route('klien.riwayat-konseling.index') }}" class="vk-btn vk-btn-soft mt-3">Kembali</a>
@endsection
