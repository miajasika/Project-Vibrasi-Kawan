@extends('layouts.app')
@section('title', 'Sesi ' . $klien->user->name)
@use('App\Support\RiwayatSesi')
@use('App\Models\RekamKlinis')

@section('content')
<a href="{{ route('psikolog.klien.index') }}" class="btn btn-light btn-sm rounded-pill mb-3">
    <i class="bi bi-arrow-left"></i> Kembali ke Klien Saya
</a>
<section class="vk-panel">
    <div class="vk-panel-heading mb-0">
        <span class="vk-avatar vk-avatar-xl">{{ RiwayatSesi::inisial($klien->user->name) }}</span>
        <div>
            <h2>{{ $klien->user->name }}</h2>
            <p>ID: {{ RiwayatSesi::kodeKlien($klien->klien_id) }}</p>
        </div>
    </div>
</section>

<form method="GET" class="mb-4" style="max-width:380px">
    <input type="search" name="q" value="{{ $cari }}" class="form-control" placeholder="Cari kata kunci dalam catatan sesi...">
</form>

@forelse ($sesi as $b)
    @php
        $rekam = $b->rekamKlinis;
        $bisaMenulis = ! $rekam && auth()->user()->can('create', [RekamKlinis::class, $b]);
    @endphp
    <article class="vk-panel border-start border-4 border-danger-subtle py-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <h3 class="fs-5 m-0">Sesi <span class="ms-1">{{ $b->nomor_sesi }}</span></h3>
                <span class="vk-dot">•</span><span>{{ RiwayatSesi::tanggal($b) }}</span>
                <span class="vk-dot">•</span><span>{{ RiwayatSesi::jam($b) }}</span>
                <span class="vk-dot">•</span>
                <small class="text-muted"><i class="bi {{ $b->mode === 'online' ? 'bi-camera-video' : 'bi-door-open' }}"></i> {{ RiwayatSesi::mode($b) }}</small>
            </div>

            @if ($rekam && $rekam->status_rekam === 'final')
            <span class="vk-status-done">Selesai</span>
            @elseif ($rekam)
                <span class="vk-status-wait">Draft</span>
            @elseif ($bisaMenulis)
                <span class="vk-status-wait">Belum</span>
            @else
                <small class="text-muted">Terjadwal</small>
            @endif
        </div>

        @if ($rekam && $rekam->kategoriMasalah->isNotEmpty())
            <div class="d-flex flex-wrap gap-1 mt-2">
                @foreach ($rekam->kategoriMasalah as $kat )
                    <span class="badge rounded-pill text-bg-light">{{ $kat->nama }}</span>
                @endforeach
            </div>
        @endif

        <div class="text-end mt-2">
            @if ($rekam)
                <a class="vk-text-link" href="{{ route('psikolog.catatan-sesi.show', $rekam) }}"><i class="bi bi-file-earmark-text"></i> Lihat Catatan Sesi <i class="bi bi-arrow-right"></i></a>
            @elseif ($bisaMenulis)
                <a class="vk-text-link" href="{{ route('psikolog.catatan-sesi.create', $b) }}"><i class="bi bi-pencil-square"></i> Buat Catatan Sesi <i class="bi bi-arrow-right"></i></a>
            @else
                <small class="text-muted">Catatan bisa dibuat setelah sesi berlangsung</small>
            @endif
        </div>
    </article>
@empty
    <div class="vk-empty-state">
        <i class="bi bi-journal-x"></i>
        <h3>Tidak ada sesi yang cocok</h3>
        <p><a href="{{ route('psikolog.klien.show', $klien) }}">Tampilkan semua sesi</a></p>
    </div>
@endforelse
@endsection
