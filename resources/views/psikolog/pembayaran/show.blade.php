@extends('layouts.app')

@section('title', 'Detail Verifikasi Pembayaran')

@section('content')
<div class="vk-page-heading">
    <div>
        <span class="vk-kicker">● VERIFIKASI PEMBAYARAN</span>
        <h1>Detail Pembayaran Klien</h1>
        <p>Periksa kesesuaian nominal dan bukti transfer sebelum menyetujui pembayaran.</p>
    </div>
    <a href="{{ route('psikolog.pembayaran.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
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
                    <h2>Rincian Sesi & Tagihan</h2>
                    <p>Data klien dan nominal yang harus dibayar</p>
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
                    <td class="text-muted ps-0" style="width: 40%;">Nama Klien</td>
                    <td class="fw-semibold">{{ $pembayaran->booking?->klien?->user?->name ?? '-' }}</td>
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
                    <td class="text-muted ps-0">Nominal Tagihan</td>
                    <td class="fs-5 fw-bold text-primary">{{ numberToRupiah($pembayaran->jumlah) }}</td>
                </tr>
                @if ($pembayaran->diverifikasi_at)
                    <tr>
                        <td class="text-muted ps-0">Waktu Verifikasi</td>
                        <td>{{ $pembayaran->diverifikasi_at->format('d M Y, H:i') }} WIB</td>
                    </tr>
                @endif
            </table>

            @if ($pembayaran->status_pembayaran === 'ditolak' && $pembayaran->alasan_penolakan)
                <div class="alert alert-danger mt-3 mb-0 rounded-3">
                    <strong>Alasan Penolakan Sebelumnya:</strong>
                    <p class="mb-0 mt-1">{{ $pembayaran->alasan_penolakan }}</p>
                </div>
            @endif
        </section>
    </div>

    <div class="col-lg-6">
        <section class="vk-panel h-100">
            <div class="vk-panel-heading">
                <div>
                    <h2>Bukti & Keputusan Verifikasi</h2>
                    <p>Validasi bukti transfer dari klien</p>
                </div>
            </div>

            @if ($pembayaran->bukti_pembayaran)
                <div class="mb-4">
                    <p class="text-muted small mb-2">File bukti transfer klien (klik untuk memperbesar):</p>
                    @if (\Illuminate\Support\Str::endsWith(strtolower($pembayaran->bukti_pembayaran), '.pdf'))
                        <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank" class="btn btn-outline-primary rounded-pill">
                            <i class="bi bi-file-earmark-pdf me-1"></i> Buka Bukti Pembayaran (PDF)
                        </a>
                    @else
                        <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank">
                            <img src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" alt="Bukti Pembayaran" class="img-fluid rounded-3 border" style="max-height: 280px;">
                        </a>
                    @endif
                </div>
            @else
                <div class="alert alert-warning rounded-3">
                    <i class="bi bi-exclamation-circle me-1"></i> Klien belum mengunggah bukti pembayaran.
                </div>
            @endif

            @if ($pembayaran->status_pembayaran === 'menunggu_verifikasi')
                <form action="{{ route('psikolog.pembayaran.verifikasi', $pembayaran) }}" method="POST" id="form-verifikasi">
                    @csrf
                    @method('PATCH')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keputusan Verifikasi</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="aksi" id="aksiSetujui" value="setujui" {{ old('aksi', 'setujui') === 'setujui' ? 'checked' : '' }}>
                                <label class="form-check-label text-success fw-semibold" for="aksiSetujui">
                                    Setujui (Lunas)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="aksi" id="aksiTolak" value="tolak" {{ old('aksi') === 'tolak' ? 'checked' : '' }}>
                                <label class="form-check-label text-danger fw-semibold" for="aksiTolak">
                                    Tolak Bukti
                                </label>
                            </div>
                        </div>
                        @error('aksi')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3" id="blokAlasanPenolakan" style="{{ old('aksi') === 'tolak' ? '' : 'display: none;' }}">
                        <label for="alasan_penolakan" class="form-label fw-semibold">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea
                            name="alasan_penolakan"
                            id="alasan_penolakan"
                            rows="3"
                            class="form-control @error('alasan_penolakan') is-invalid @enderror"
                            placeholder="Contoh: Nominal transfer tidak sesuai atau bukti gambar buram."
                        >{{ old('alasan_penolakan') }}</textarea>
                        @error('alasan_penolakan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Verifikasi
                    </button>
                </form>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const radioSetujui = document.getElementById('aksiSetujui');
                        const radioTolak = document.getElementById('aksiTolak');
                        const blokAlasan = document.getElementById('blokAlasanPenolakan');

                        function toggleAlasan() {
                            blokAlasan.style.display = radioTolak.checked ? 'block' : 'none';
                        }

                        radioSetujui.addEventListener('change', toggleAlasan);
                        radioTolak.addEventListener('change', toggleAlasan);
                    });
                </script>
            @endif
        </section>
    </div>
</div>
@endsection
