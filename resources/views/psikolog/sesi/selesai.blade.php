@extends('layouts.app')

@section('title', 'Selesaikan Sesi Konseling')

@section('content')
<div class="vk-page-heading">
    <div>
       <span class="vk-kicker">● PENYELESAIAN SESI</span>
        <h1>Penyelesaian Sesi & Pembuatan Tagihan</h1>
        <p>Isi durasi aktual konseling untuk menutup sesi dan menerbitkan tagihan otomatis kepada klien.</p>
    </div>
    <a href="{{ route('psikolog.dashboard') }}" class="vk-btn vk-btn-soft vk-heading-action">
        <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
    </a>
</div>

<section class="vk-panel mb-4">
    <div class="vk-panel-heading">
        <div>
            <h2>Ringkasan Sesi</h2>
            <p>Detail sesi konseling yang akan diselesaikan</p>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-sm-6">
            <div class="text-muted small">Nama Klien</div>
            <div class="fw-semibold">{{ $booking->klien?->user?->name ?? '-' }}</div>
        </div>
        <div class="col-sm-6">
            <div class="text-muted small">Mode Konseling</div>
            <div class="fw-semibold text-capitalize">{{ $booking->mode ?? '-' }}</div>
        </div>
        <div class="col-sm-6">
            <div class="text-muted small">Tanggal Jadwal</div>
            <div class="fw-semibold">
                {{ $booking->jadwalPraktik?->tanggal
                    ? \Illuminate\Support\Carbon::parse($booking->jadwalPraktik->tanggal)->locale('id')->translatedFormat('d F Y')
                    : '-' }}
            </div>
        </div>
        <div class="col-sm-6">
            <div class="text-muted small">Waktu Terjadwal</div>
            <div class="fw-semibold">
                {{ $booking->jadwalPraktik?->jam_mulai ? \Illuminate\Support\Carbon::parse($booking->jadwalPraktik->jam_mulai)->format('H:i') : '-' }}
                –
                {{ $booking->jadwalPraktik?->jam_selesai ? \Illuminate\Support\Carbon::parse($booking->jadwalPraktik->jam_selesai)->format('H:i') . ' WIB' : '-' }}
            </div>
            </div>
        @if ($booking->catatan_klien)
            <div class="col-12">
                <div class="text-muted small mb-1">Catatan Awal Klien</div>
                <div class="p-3 bg-light rounded-3 small">{{ $booking->catatan_klien }}</div>
            </div>
        @endif
    </div>
</section>

<section class="vk-panel">
    <div class="vk-panel-heading">
        <div>
            <h2>Form Durasi & Tagihan</h2>
            <p>Tagihan dihitung otomatis berdasarkan durasi aktual sesi</p>
        </div>
    </div>

    <form method="POST" action="{{ route('psikolog.sesi.selesai.store', $booking) }}">
        @csrf

        <div class="mb-3">
            <label for="durasi_menit" class="form-label fw-semibold">
                Durasi Sesi Aktual (Menit) <span class="text-danger">*</span>
            </label>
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
            <div class="form-text">
                Tarif standar: {{ numberToRupiah(\App\Models\Pembayaran::TARIF_PER_JAM) }} per 60 menit.
            </div>
            @error('durasi_menit')
                <div class="vk-error text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="p-3 rounded-3 bg-light border mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="small text-muted">Estimasi Total Tagihan</div>
                <div class="small text-muted">
                    Rumus: (Durasi / 60) × {{ numberToRupiah(\App\Models\Pembayaran::TARIF_PER_JAM) }}
                </div>
            </div>
            <div class="fs-5 fw-bold text-primary" id="estimasi_tagihan">
                {{ numberToRupiah(((int) old('durasi_menit', 60) / 60) * \App\Models\Pembayaran::TARIF_PER_JAM) }}
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-end gap-2">
            <a href="{{ route('psikolog.dashboard') }}" class="vk-btn vk-btn-soft">Batal</a>
            <button type="submit" class="vk-btn vk-btn-primary">
                <i class="bi bi-check2-circle"></i> Selesaikan & Buat Tagihan
            </button>
        </div>
    </form>
</section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const inputDurasi = document.getElementById('durasi_menit');
        const outputTagihan = document.getElementById('estimasi_tagihan');
        const tarifPerJam = {{ \App\Models\Pembayaran::TARIF_PER_JAM }};

        function hitungTagihan() {
            const menit = parseFloat(inputDurasi.value) || 0;
            const total = Math.round((menit / 60) * tarifPerJam);
            outputTagihan.textContent = 'Rp' + total.toLocaleString('id-ID');
        }

        inputDurasi.addEventListener('input', hitungTagihan);
        hitungTagihan();
    });
</script>
@endpush
