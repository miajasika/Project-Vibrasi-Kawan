@extends('layouts.app')
@section('title', 'Klien Saya')
@use('App\Support\RiwayatSesi')

@section('content')
<div class="vk-page-heading">
    <div>
        <span class="vk-kicker">● RUANG PRAKTIK PSIKOLOG</span>
        <h1>Klien Saya</h1>
        <p>Klien yang pernah menjalani sesi konseling bersama. Pilih salah satu untuk melihat riwayat dan catatan sesi</p>
    </div>
</div>

<section class="vk-panel">
    <div class="vk-panel-heading">
        <div><h2>Daftar Klien</h2></div>
        <span class="vk-count-pill">{{ $klien->total() }} Klien</span>
    </div>

    <form method="GET" class="d-flex gap-2 mb-4">
        <div class="vk-input-wrap flex-grow-1">
            <i class="bi bi-search"></i>
            <input type="text" name="q" value="{{ $cari }}" placeholder="Cari nama klien...">
        </div>
        <button class="vk-btn vk-btn-soft" type="submit">Cari</button>
        @if ($cari !== '')
            <a href="{{ route('psikolog.klien.index') }}" class="vk-btn vk-btn-soft">Reset</a>
        @endif
    </form>

    @forelse ($klien as $k)
        <a href="{{ route('psikolog.klien.show', $k) }}" class="vk-history-row text-body text-decoration-none">
            <span class="vk-avatar">{{ RiwayatSesi::inisial($k->user->name) }}</span>
            <div>
                <strong>{{ $k->user->name }}</strong>
                <small>{{ $k->total_sesi }} sesi · {{ $k->catatan_terisi }} catatan terisi</small>
            </div>
            <span class="vk-text-link">Lihat sesi <i class="bi bi-arrow-right"></i></span>
        </a>
    @empty
        <div class="vk-empty-state">
            <i class="bi bi-people"></i>
            <h3>{{ $cari !== '' ? 'Klien tidak ditemukan' : 'Belum ada klien' }}</h3>
            <p>{{ $cari !== '' ? 'Coba kata kunci lain.' : 'Klien muncul di sini setelah kamu menerima booking mereka.' }}</p>
        </div>
    @endforelse
        <div class="mt-3">{{ $klien->links('pagination::bootstrap-5')}}</div>
</section>
@endsection
