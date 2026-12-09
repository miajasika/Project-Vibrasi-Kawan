@extends('layouts.app')
@section('title', 'Cari Psikolog')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/klien-booking.css') }}">
@endpush

@section('content')
<div class="vk-page-heading">
    <div>
        <h1>Cari Psikolog</h1>
        <p>Temukan psikolog berlisensi yang tepat sesuai kebutuhan mental health Anda. Jadwal sesi online maupun tatap muka tersedia dalam ruang yang aman dan rahasia.</p>
    </div>
</div>

<section class="vk-panel">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-6 vk-field mb-0">
            <label for="q">Nama psikolog</label>
            <div class="vk-input-wrap">
                <i class="bi bi-search"></i>
                <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder="Cari nama psikolog">
            </div>
        </div>
        <div class="col-md-3 vk-field mb-0">
            <label for="waktu">Waktu sesi</label>
            <select name="waktu" id="waktu" class="form-select kb-select" onchange="this.form.submit()">
                @foreach (['' => 'Semua waktu', 'hari-ini' => 'Hari Ini', 'besok' => 'Besok', 'minggu-ini' => 'Minggu Ini', 'minggu-depan' => 'Minggu Depan'] as $v => $l)
                    <option value="{{ $v }}" @selected((string) request('waktu', '') === (string) $v)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-auto">
            <button class="vk-btn vk-btn-primary"><i class="bi bi-search"></i> Cari</button>
        </div>
    </form>
</section>

@forelse ($psikolog as $p)
    @php
        $nama = $p->user->name;
        $inisial = \Illuminate\Support\Str::upper(collect(explode(' ', $nama))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
        $fotoUrl = $p->foto ? (str_starts_with($p->foto, 'http') ? $p->foto : asset('storage/' . $p->foto)) : null;
    @endphp
    <article class="vk-panel d-flex align-items-center gap-4 flex-wrap">
        @if ($fotoUrl)
            <img src="{{ $fotoUrl }}" alt="{{ $nama }}" class="kb-photo">
        @else
            <span class="kb-photo kb-initial">{{ $inisial }}</span>
        @endif

        <div class="flex-grow-1">
            <span class="vk-count-pill"><i class="bi bi-patch-check-fill"></i> SIPPK: {{ $p->no_sipp }}</span>
            <h3 class="h5 fw-bold mt-2 mb-2">{{ $nama }}@if ($p->spesialisasi), {{ $p->spesialisasi }}@endif</h3>
            <div class="d-flex flex-wrap gap-2">
                <span class="badge rounded-pill text-bg-light border"><i class="bi bi-camera-video"></i> Online Meet</span>
                <span class="badge rounded-pill text-bg-light border"><i class="bi bi-buildings"></i> Tatap Muka Surabaya</span>
            </div>
        </div>

        <div class="text-end">
            <p class="mb-3">
                <span class="{{ $p->slot_tersedia ? 'vk-status-done' : 'vk-status-wait' }}">
                    <i class="bi bi-calendar3"></i> {{ $p->slot_tersedia ? 'Tersedia ' . $p->slot_tersedia . ' slot' : 'Belum ada slot' }}
                </span>
            </p>
            <a href="{{ route('klien.cari-psikolog.show', $p) }}" class="vk-btn vk-btn-primary">Lihat Jadwal <i class="bi bi-arrow-right"></i></a>
        </div>
    </article>
@empty
    <div class="vk-panel">
        <div class="vk-empty-state"><i class="bi bi-search"></i><h3>Psikolog tidak ditemukan</h3><p>Coba ubah kata kunci atau waktu sesi.</p></div>
    </div>
@endforelse

{{ $psikolog->links('pagination::bootstrap-5') }}
@endsection
