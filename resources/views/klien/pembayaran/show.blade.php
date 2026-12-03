@extends('layouts.app')

@section('title', 'Detail Pembayaran')

@section('content')
<div class="vk-page-heading">
    <div>
        <span class="vk-kicker">● DETAIL TAGIHAN</span>
        <h1>Pembayaran Sesi Konseling</h1>
        <p>Periksa rincian tagihan dan unggah bukti transfer pembayaranmu.</p>
    </div>
    <a href="{{ route('klien.pembayaran.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
        <i class="bi bi-exclamation-circle me-1"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-6">
        <section class="vk-panel h-100">
            <div class="vk-panel-heading">
                <div>
                    <h2>Informasi Tagihan</h2>
                    <p>Rincian sesi dan nominal pembayaran</p>
                </div>
                @if ($pembayaran->status_pembayaran === 'belum_dibayar')
                    <span class="badge bg-warning text-dark rounded-pill px-3 py-2">Belum Dibayar</span>
                @elseif ($pembayaran->status_pembayaran === 'menunggu_verifikasi')
                    <span class="vk-status-wait">Menunggu Verifikasi</span>
                @elseif ($pembayaran->status_pembayaran === 'lunas')
                    <span class="vk-status-done">Lunas</span>
                @else
                    <span class="badge bg-danger rounded-pill px-3 py-2">Ditolak</span>
                @endif
            </div>

            <table class="table table-borderless mb-0">
                <tr>
                    <td class="text-muted ps-0" style="width: 40%;">Psikolog</td>
                    <td class="fw-semibold">{{ $pembayaran->booking?->jadwalPraktik?->psikolog?->user?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="text-muted ps-0">Tanggal Sesi</td>
                    <td>{{ optional($pembayaran->booking?->jadwalPraktik?->tanggal)->format('d M Y') ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="text-muted ps-0">Waktu Sesi</td>
                    <td>{{ $pembayaran->booking?->jadwalPraktik?->jam_mulai ?? '-' }} – {{ $pembayaran->booking?->jadwalPraktik?->jam_selesai ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="text-muted ps-0">Total Tagihan</td>
                    <td class="fs-5 fw-bold text-primary">{{ numberToRupiah($pembayaran->jumlah) }}</td>
                </tr>
                @if ($pembayaran->diverifikasi_at)
                    <tr>
                        <td class="text-muted ps-0">Diverifikasi Pada</td>
                        <td>{{ $pembayaran->diverifikasi_at->format('d M Y, H:i') }} WIB</td>
                    </tr>
                @endif
            </table>

            @if ($pembayaran->status_pembayaran === 'ditolak' && $pembayaran->alasan_penolakan)
                <div class="alert alert-danger mt-3 mb-0 rounded-3">
                    <strong><i class="bi bi-exclamation-triangle me-1"></i> Alasan Penolakan:</strong>
                    <p class="mb-0 mt-1">{{ $pembayaran->alasan_penolakan }}</p>
                </div>
            @endif
        </section>
    </div>

    <div class="col-lg-6">
        <section class="vk-panel h-100">
            <div class="vk-panel-heading">
                <div>
                    <h2>Bukti Pembayaran</h2>
                    <p>Format JPG, JPEG, PNG, atau PDF (Maks. 2 MB)</p>
                </div>
            </div>

            @if ($pembayaran->bukti_pembayaran)
                <div class="mb-3">
                    <p class="text-muted small mb-2">Bukti pembayaran yang terunggah:</p>
                    @if (\Illuminate\Support\Str::endsWith(strtolower($pembayaran->bukti_pembayaran), '.pdf'))
                        <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank" class="btn btn-outline-primary rounded-pill">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Lihat Dokumen PDF
                        </a>
                    @else
                        <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank">
                            <img src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="img-fluid rounded-3 border" style="max-height: 280px;">
                        </a>
                    @endif
                </div>
            @endif

            @if (in_array($pembayaran->status_pembayaran, ['belum_dibayar', 'ditolak']))
                <form action="{{ route('klien.pembayaran.upload-bukti', $pembayaran) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="bukti_pembayaran" class="form-label fw-semibold">
                            {{ $pembayaran->status_pembayaran === 'ditolak' ? 'Unggah Ulang Bukti Pembayaran' : 'Pilih File Bukti Pembayaran' }}
                        </label>
                        <input
                            type="file"
                            name="bukti_pembayaran"
                            id="bukti_pembayaran"
                            accept=".jpg,.jpeg,.png,.pdf"
                            class="form-control @error('bukti_pembayaran') is-invalid @enderror"
                            required
                        >
                        @error('bukti_pembayaran')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-upload me-1"></i> Kirim Bukti Pembayaran
                    </button>
                </form>
            @elseif ($pembayaran->status_pembayaran === 'menunggu_verifikasi')
                <div class="alert alert-info mb-0 rounded-3">
                    <i class="bi bi-hourglass-split me-1"></i> Bukti pembayaran sedang diperiksa oleh psikolog.
                </div>
            @else
                <div class="alert alert-success mb-0 rounded-3">
                    <i class="bi bi-patch-check-fill me-1"></i> Pembayaran telah diverifikasi dan dinyatakan <strong>Lunas</strong>.
                </div>
            @endif
        </section>
    </div>
</div>
@endsection
