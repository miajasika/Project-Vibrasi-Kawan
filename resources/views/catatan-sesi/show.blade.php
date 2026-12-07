@extends('layouts.app')
@section('title', 'Catatan Sesi')
@use('App\Support\RiwayatSesi')

@php
    $klienNama = $booking->klien->user->name;
    $psikologNama = $booking->jadwalPraktik->psikolog->user->name;
    $namaTampil = $mode === 'psikolog' ? $klienNama : $psikologNama;
    $kodeId = $mode === 'psikolog' ? RiwayatSesi::kodeKlien($booking->klien_id) : null;
@endphp

@section('content')
<div class="mx-auto" style="max-width:760px">
    <a href="{{ $kembali }}" class="btn btn-light btn-sm rounded-pill mb-3">
        <i class='bi bi-arrow-left'></i> {{ $mode === 'psikolog' ? 'Kembali ke Riwayat Klien' : 'Kembali' }}
    </a>
    <article class="vk-panel">
        <div class="vk-panel-heading">
            <span class="vk-avatar vk-avatar-xl">{{ RiwayatSesi::inisial($namaTampil) }}</span>
            <div>
                <h2>{{ $mode === 'psikolog' ? "Catatan Sesi - {$klienNama}" : "Catatan Sesi {$nomor}" }}</h2>
                <p>{{ $mode === 'psikolog' ? "ID: {$kodeId}" : $psikologNama }}</p>
            </div>
            @if ($mode === 'psikolog')
                <span class="{{ $rekam->status_rekam === 'final' ? 'vk-status-done' : 'vk-status-wait' }}">
                    {{ $rekam->status_rekam === 'final' ? 'Final' : 'Draft' }}
                </span>
            @endif
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <span class="vk-count-pill"><i class="bi bi-bookmark"></i> Sesi {{ $nomor }}</span>
            <span class="vk-count-pill"><i class="bi bi-calendar3"></i> {{RiwayatSesi::tanggal($booking) }}</span>
            <span class="vk-count-pill"><i class="bi bi-clock"></i> {{RiwayatSesi::jam($booking) }} ({{ RiwayatSesi::durasi($booking) }} Menit)</span>
            <span class="vk-session-mode">Mode: {{ $booking->mode === 'online' ? 'Online Video' : 'Offline' }}</span>
        </div>

        <div class="mb-4">
            <div class="fw-bold mb-2">Kategori Masalah</div>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($rekam->kategoriMasalah as $kat)
                    <span class="badge rounded-pill text-bg-light border border-danger-subtle text-danger px-3 py-2">{{ $kat->nama}}</span>
                @endforeach
            </div>
        </div>

        @if ($rekam->file)
            <div class="mb-4">
                <div class="fw-bold mb-2">Lampiran File</div>
                <a href="{{ route('catatan-sesi.lampiran', $rekam) }}" class="vk-history-row text-body text-decoration-none">
                    <span class="vk-history-icon"><i class="bi bi-file-earmark-arrow-down"></i></span>
                    <div>
                        <strong>Lampiran sesi</strong>
                        <small>Klik untuk mengunduh</small>
                    </div>
                    <span class="vk-text-link">Unduh <i class="bi bi-download"></i></span>
                </a>
            </div>
        @endif

        <div class="mb-4">
            <div class="d-flex justify-content-between mb-2">
                <span class="fw-bold">Catatan</span>
                @if ($mode === 'psikolog')
                    <small class="text-muted"><i class="bi bi-eye"></i> {{ $rekam->status_rekam === 'final' ? "Dapat dibaca oleh {$klienNama}" : 'Belum terlihat oleh klien' }}</small>
                @endif
            </div>
            <div class="rounded-4 p-3" style="background:#fff0f0; min-height:140px">{!! nl2br(e($rekam->catatan_teks)) !!}</div>
        </div>

        @if ($mode === 'psikolog')
            @if ($rekam->is_berisiko)
                <div class="vk-admin-note mb-3"><i class="bi bi-exclamation-triangle"></i> Klien ditandai berisiko (tidak terlihat oleh klien).</div>
            @endif
            <a href="{{ route('psikolog.catatan-sesi.edit', $rekam) }}" class="vk-btn vk-btn-primary w-100 justify-content-center">
                <i class="bi bi-pencil"></i> Ubah Catatan
            </a>
        @endif
    </article>
</div>
@endsection
