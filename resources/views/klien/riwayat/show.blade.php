@extends('layouts.app')
@section('title', 'Detail Sesi Konseling')

@section('content')
<h1 class="vk-page-heading">Detail Sesi Konseling</h1>

<div class="vk-panel mb-3">
    <dl class="row mb-0">
        <dt class="col-sm-3">Psikolog</dt>
        <dd class="col-sm-9">{{ $booking->jadwal->psikolog->user->nama }}</dd>

        <dt class="col-sm-3">Jadwal</dt>
        <dd class="col-sm-9">
            {{ $booking->jadwal->tanggal->locale('id')->translatedFormat('l, d F Y') }},
            {{ substr($booking->jadwal->jam_mulai, 0, 5) }}–{{ substr($booking->jadwal->jam_selesai, 0, 5) }} WIB
        </dd>

        <dt class="col-sm-3">Mode</dt>
        <dd class="col-sm-9">{{ ucfirst($booking->mode) }}</dd>

        <dt class="col-sm-3">{{ $booking->mode === 'online' ? 'Link Meet' : 'Lokasi' }}</dt>
        <dd class="col-sm-9">{{ $booking->mode === 'online' ? $booking->link_meet : $booking->lokasi }}</dd>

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
            @foreach ($rekam->kategori as $k)
                <span class="vk-count-pill">{{ $k->nama }}</span>
            @endforeach
        </p>
    @else
        <div class="vk-empty-state">Catatan sesi belum tersedia.</div>
    @endif
</div>

<a href="{{ route('klien.riwayat-konseling.index') }}" class="vk-btn vk-btn-soft mt-3">Kembali</a>
@endsection
