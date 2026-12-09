@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="vk-page-heading">
    <div>
        <span class="vk-kicker">● KEUANGAN & PEMBAYARAN</span>
        <h1>Verifikasi Pembayaran Klien</h1>
        <p>Periksa dan verifikasi bukti pembayaran dari sesi konseling yang telah selesai.</p>
    </div>
</div>

<div class="vk-stat-grid">
    <x-card
        title="Menunggu Verifikasi"
        :value="$ringkasan['menunggu_verifikasi'] ?? 0"
        subtitle="Perlu dicek segera"
        icon="bi-hourglass-split"
    />
    <x-card
        title="Pembayaran Lunas"
        :value="$ringkasan['lunas'] ?? 0"
        subtitle="Telah terverifikasi"
        icon="bi-patch-check"
    />
    <x-card
        title="Belum Dibayar"
        :value="$ringkasan['belum_dibayar'] ?? 0"
        subtitle="Menunggu unggahan klien"
        icon="bi-clock-history"
    />
</div>

<section class="vk-panel">
    <div class="vk-panel-heading">
        <div>
            <h2>Daftar Tagihan Sesi</h2>
            <p>Filter berdasarkan status pembayaran klien</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('psikolog.pembayaran.index') }}" class="btn btn-sm {{ !$status ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">Semua ({{ $ringkasan['semua'] ?? 0 }})</a>
            <a href="{{ route('psikolog.pembayaran.index', ['status' => 'menunggu_verifikasi']) }}" class="btn btn-sm {{ $status === 'menunggu_verifikasi' ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">Menunggu Verifikasi ({{ $ringkasan['menunggu_verifikasi'] ?? 0 }})</a>
            <a href="{{ route('psikolog.pembayaran.index', ['status' => 'lunas']) }}" class="btn btn-sm {{ $status === 'lunas' ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">Lunas ({{ $ringkasan['lunas'] ?? 0 }})</a>
            <a href="{{ route('psikolog.pembayaran.index', ['status' => 'belum_dibayar']) }}" class="btn btn-sm {{ $status === 'belum_dibayar' ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">Belum Dibayar ({{ $ringkasan['belum_dibayar'] ?? 0 }})</a>
            <a href="{{ route('psikolog.pembayaran.index', ['status' => 'ditolak']) }}" class="btn btn-sm {{ $status === 'ditolak' ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">Ditolak ({{ $ringkasan['ditolak'] ?? 0 }})</a>
        </div>
    </div>

    @forelse ($pembayaran as $item)
        <div class="vk-history-row">
            <span class="vk-avatar"><i class="bi bi-person"></i></span>
            <div>
                <strong>{{ $item->booking?->klien?->user?->name ?? 'Klien' }}</strong>
                <small>
                    {{ $item->booking?->jadwalPraktik?->tanggal
                        ? \Illuminate\Support\Carbon::parse($item->booking->jadwalPraktik->tanggal)->locale('id')->translatedFormat('l, d F Y')
                        : '-' }}
                    · {{ $item->booking?->jadwalPraktik?->jam_mulai ? \Illuminate\Support\Carbon::parse($item->booking->jadwalPraktik->jam_mulai)->format('H:i') . ' WIB' : '-' }}
                    · <strong class="text-dark">{{ numberToRupiah($item->jumlah) }}</strong>
                </small>
            </div>
            <div class="d-flex align-items-center gap-2 ms-auto">
                <x-status-pembayaran :status="$item->status_pembayaran" />

                <a href="{{ route('psikolog.pembayaran.show', $item) }}" class="vk-btn {{ $item->status_pembayaran === 'menunggu_verifikasi' ? 'vk-btn-primary' : 'vk-btn-soft' }}">
                    {{ $item->status_pembayaran === 'menunggu_verifikasi' ? 'Verifikasi' : 'Detail' }}
                </a>
            </div>
        </div>
    @empty
        <div class="vk-empty-state">
            <i class="bi bi-wallet2"></i>
            <h3>Belum ada data pembayaran</h3>
            <p>Data tagihan akan muncul setelah kamu menyelesaikan sesi konseling.</p>
        </div>
    @endforelse

    @if ($pembayaran->hasPages())
        <div class="mt-3">
            {{ $pembayaran->links('pagination::bootstrap-5') }}
        </div>
    @endif
</section>
@endsection
