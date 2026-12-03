@extends('layouts.app')

@section('title', 'Selesaikan Sesi Konseling')

@section('content')
<div class="container-fluid py-3" style="max-width: 720px;">
    <div class="mb-4">
        <a href="{{ route('psikolog.dashboard') }}" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
        <h4 class="fw-bold mt-2 mb-1">Penyelesaian Sesi & Pembuatan Tagihan</h4>
        <p class="text-muted small mb-0">Isi durasi aktual konseling untuk menutup sesi dan menerbitkan tagihan otomatis kepada klien.</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h6 class="fw-bold text-uppercase text-muted small mb-3">Ringkasan Sesi</h6>
            <div class="card-body p-4">
                <h6 class="fw-bold text-uppercase text-muted small mb-3">Ringkasan Sesi</h6>
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="text-muted small">Nama Klien</div>
                    <div class="fw-semibold">{{ $booking->klien?->user?->name ?? '-' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted small">Mode Konseling</div>
                    <div class="fw-semibold text-capitalize">{{ $booking->mode }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted small">Tanggal Jadwal</div>
                    <div class="fw-semibold">{{ optional($booking->jadwalPraktik?->tanggal)->format('d M Y') ?? '-' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted small">Waktu Terjadwal</div>
                    <div class="fw-semibold">{{ $booking->jadwalPraktik?->jam_mulai ?? '-' }} – {{ $booking->jadwalPraktik?->jam_selesai ?? '-' }} WIB</div>
                </div>
                @if ($booking->catatan_klien)
                    <div class="col-12">
                        <div class="text-muted small">Catatan Awal Klien</div>
                        <div class="p-2 bg-light rounded-3 small">{{ $booking->catatan_klien }}</div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="POST" action="{{ route('psikolog.sesi.selesai.store', $booking) }}">
                @csrf

                <div class="mb-3">
                    <label for="durasi_menit" class="form-label fw-semibold">Durasi Sesi Aktual (Menit) <span class="text-danger">*</span></label>
                    <input
                        type="number"
                        id="durasi_menit"
                        name="durasi_menit"
                        min="15"
                        max="300"
                        step="1"
                        value="{{ old('durasi_menit', 60) }}"
                        class="form-control @error('durasi_menit') is-invalid @enderror"
                        required
                    >
                    <div class="form-text">Tarif standar: {{ numberToRupiah(175000) }} per 60 menit.</div>
                    @error('durasi_menit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="p-3 rounded-3 bg-light border mb-4 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="small text-muted">Estimasi Total Tagihan</div>
                        <div class="small text-muted">Rumus: (Durasi / 60) × Rp175.000</div>
                    </div>
                    <div class="fs-5 fw-bold text-primary" id="estimasi_tagihan">
                        {{ numberToRupiah(((int) old('durasi_menit', 60) / 60) * 175000) }}
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('psikolog.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-check2-circle me-1"></i> Selesaikan & Buat Tagihan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputDurasi = document.getElementById('durasi_menit');
        const outputTagihan = document.getElementById('estimasi_tagihan');

        function hitungTagihan() {
            const menit = parseFloat(inputDurasi.value) || 0;
            const total = Math.round((menit / 60) * 175000);
            outputTagihan.textContent = 'Rp' + total.toLocaleString('id-ID');
        }

        inputDurasi.addEventListener('input', hitungTagihan);
        hitungTagihan();
    });
</script>
@endsection
