@extends('layouts.app')

@section('title', 'Tagihan & Pembayaran')

@section('content')
<div class="vk-page-heading">
    <div>
        <span class="vk-kicker">● TAGIHAN & PEMBAYARAN</span>
        <h1>Daftar Pembayaran Konseling</h1>
        <p>Pantau status tagihan dan unggah bukti transfer sesi konselingmu.</p>
    </div>
</div>

<section class="vk-panel">
    <div class="vk-panel-heading">
        <div>
            <h2>Riwayat Tagihan</h2>
            <p>Klik detail pada tagihan untuk mengunggah atau melihat bukti pembayaran</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('klien.pembayaran.index') }}" class="btn btn-sm {{ !$status ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">Semua</a>
            <a href="{{ route('klien.pembayaran.index', ['status' => 'belum_dibayar']) }}" class="btn btn-sm {{ $status === 'belum_dibayar' ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">Belum Dibayar</a>
            <a href="{{ route('klien.pembayaran.index', ['status' => 'menunggu_verifikasi']) }}" class="btn btn-sm {{ $status === 'menunggu_verifikasi' ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">Menunggu Verifikasi</a>
            <a href="{{ route('klien.pembayaran.index', ['status' => 'ditolak']) }}" class="btn btn-sm {{ $status === 'ditolak' ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">Ditolak</a>
            <a href="{{ route('klien.pembayaran.index', ['status' => 'lunas']) }}" class="btn btn-sm {{ $status === 'lunas' ? 'btn-primary' : 'btn-outline-secondary' }} rounded-pill px-3">Lunas</a>
        </div>
    </div>

    @forelse ($pembayaran as $item)
        <div class="vk-history-row">
            <span class="vk-avatar"><i class="bi bi-receipt"></i></span>
            <div>
                <strong>{{ $item->booking?->jadwalPraktik?->psikolog?->user?->name ?? 'Psikolog' }}</strong>
                <small>
                    {{ $item->booking?->jadwalPraktik?->tanggal
                        ? \Illuminate\Support\Carbon::parse($item->booking->jadwalPraktik->tanggal)->locale('id')->translatedFormat('l, d F Y')
                        : '-' }}
                    · {{ $item->booking?->jadwalPraktik?->jam_mulai ? \Illuminate\Support\Carbon::parse($item->booking->jadwalPraktik->jam_mulai)->format('H:i') . ' WIB' : '-' }}
                    · <strong class="text-dark">{{ numberToRupiah($item->jumlah) }}</strong>
                </small>
                @if ($item->status_pembayaran === 'ditolak' && $item->alasan_penolakan)
                    <small class="text-danger d-block mt-1">
                        <i class="bi bi-info-circle"></i> Ditolak: {{ $item->alasan_penolakan }}
                    </small>
                @endif
            </div>
            <div class="d-flex align-items-center gap-2 ms-auto">
                <x-status-pembayaran :status="$item->status_pembayaran" />

                <a href="{{ route('klien.pembayaran.show', $item) }}" class="vk-btn vk-btn-primary">
                    {{ in_array($item->status_pembayaran, ['belum_dibayar', 'ditolak']) ? 'Bayar / Upload Bukti' : 'Detail' }}
                </a>
            </div>
        </div>
    @empty
        <div class="vk-empty-state">
            <i class="bi bi-credit-card"></i>
            <h3>Belum ada tagihan pembayaran</h3>
            <p>Tagihan akan muncul setelah psikolog menyelesaikan sesi konselingmu.</p>
        </div>
    @endforelse

    @if ($pembayaran->hasPages())
        <div class="mt-3">
            {{ $pembayaran->links('pagination::bootstrap-5') }}
        </div>
    @endif
</section>
@endsection
