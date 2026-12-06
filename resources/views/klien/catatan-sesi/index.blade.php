@extends('layouts.app')
@section('title', 'Catatan Sesi')
@use('App\Support\RiwayatSesi')

@section('content')
<div class="vk-page-heading">
    <div>
        <span class="vk-kicker">● RUANG KONSELING PRIBADI</span>
        <h1>Catatan Sesi</h1>
        <p>Ringkasan sesi atau tugas mandiri dari psikolog mu setelah sesi konseling</p>
    </div>
</div>

<section class="vk-panel">
    @forelse ($sesi as $b)
        <a href="{{ route('klien.catatan-sesi.show', $b->rekamKlinis) }}" class="vk-history-row text-body text-decoration-none">
            <span class="vk-history-icon"><i class="bi bi-journal-text"></i></span>
            <div>
                <strong>{{ $b->jadwalPraktik->psikolog->user->name }}</strong>
                <small>{{ RiwayatSesi::tanggal($b) }} . {{ RiwayatSesi::jam($b) }}</small>
                <div class="d-flex flex-wrap gap-1 mt-2">
                    @foreach ($b->rekamKlinis->kategoriMasalah as $kat)
                        <span class="badge rounded-pill text-bg-light">{{ $kat->nama }}</span>
                    @endforeach
                </div>
            </div>
            <span class="vk-text-link">Baca <i class="bi bi-arrow-right"></i></span>
        </a>
    @empty
        <div class="vk-empty-state">
            <i class="bi bi-journal"></i>
            <h3>Belum ada catatan sesi</h3>
            <p>Catatan akan muncul disini setelah psikolog mu menyelesaikannya</p>
        </div>
    @endforelse

    <div class="mt-3">{{ $sesi->links('pagination::bootstrap-5') }}</div>
</section>
@endsection
