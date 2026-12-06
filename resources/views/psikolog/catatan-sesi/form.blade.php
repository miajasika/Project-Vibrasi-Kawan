@extends('layouts.app')
@section('title', 'Catatan Sesi')
@use('App\Support\RiwayatSesi')

@php
    $edit = $rekam->exists;
    $nama = $booking->klien->user->name;
    $action = $edit ? route('psikolog.catatan-sesi.update', $rekam) : route('psikolog.catatan-sesi.store', $booking);
@endphp

@section('content')
<div class="mx-auto" style="max-width:760px">
    <a href="{{ route('psikolog.klien.show', $booking->klien_id) }}" class="btn btn-light btn-sm rounded-pill mb-3">
        <i class="bi bi-arrow-left"></i> Kembali ke Klien Saya
    </a>

    <form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="vk-panel">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="vk-panel-heading">
            <span class="vk-avatar vk-avatar-xl">{{ RiwayatSesi::inisial($nama) }}</span>
            <div>
                <h2>Catatan Sesi - {{ $nama }}</h2>
                <p>ID: {{ RiwayatSesi::kodeKlien($booking->klien_id) }}</p>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <span class="vk-count-pill">Sesi {{ $nomor }}</span>
            <span class="vk-count-pill">{{ RiwayatSesi::tanggal($booking) }}</span>
            <span class="vk-count-pill">{{ RiwayatSesi::jam($booking) }} ({{ RiwayatSesi::durasi($booking) }} Menit)</span>
            <span class="vk-session-mode">Mode: {{ $booking->mode === 'online' ? 'Online Video' : 'Offline'}}</span>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold">Kategori Masalah <span class="text-danger">*</span>
                <small class="text-muted fw-normal">boleh lebih dari satu</small>
            </label>
            <div class="d-flex flex-wrap gap-2">
                @forelse ($kategori as $k)
                    <input type="checkbox" class="btn-check" id="kat{{ $k->kategori_id }}"
                        name="kategori_id[]" value="{{ $k->kategori_id }}"
                        @checked(in_array($k->kategori_id, array_map('intval', (array) $terpilih), true))>
                    <label class="btn btn-outline-danger btn-sm rounded-pill" for="kat{{ $k->kategori_id }}">
                        {{ $k->nama }}{{ $k->is_aktif ? '' : ' (nonaktif)' }}
                    </label>
                @empty
                    <small class="text-muted">Belum ada kategori aktif. Minta Admin menambahkannya</small>
                @endforelse
            </div>
            @error('kategori_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            @error('kategori_id.*') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label for="lampiran" class="form-label fw-bold">Lampiran File <small class="text-muted fw-normal">opsional</small></label>
            <input type="file" id="lampiran" name="lampiran" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
            <div class="form-text">PDF, JPG, atau PNG. Maksimal 2 MB. Cocok untuk worksheet mandiri atau rekam asesmen.</div>
            @if ($edit && $rekam->file)
                <div class="mt-2 d-flex align-items-center gap-3 flex-wrap">
                    <a href="{{ route('catatan-sesi.lampiran', $rekam) }}"><i class="bi bi-paperclip"></i> Lampiran saat ini</a>
                    <div class="form-check m-0">
                        <input class="form-check-input" type="checkbox" name="hapus_lampiran" value="1" id="hapus_lampiran" @checked(old('hapus_lampiran'))>
                        <label class="form-check-label" for="hapus_lampiran">Hapus lampiran ini</label>
                    </div>
                </div>
            @endif
            @error('lampiran') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label for="catatan_teks" class="form-label fw-bold">Catatan
                <small class="text-muted fw-normal"> . status Final dapat dibaca {{ $nama }}</small>
            </label>
            <textarea id="catatan_teks" name="catatan_teks" class="form-control" rows="8" maxlength="5000" required
                placeholder="Tuliskan ringkasan sesi, atau tugas untuk klien">{{ old('catatan_teks', $rekam->catatan_teks) }}</textarea>
            @error('catatan_teks') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="is_berisiko" value="1" id="is_berisiko"
                @checked(old('is_berisiko', $rekam->is_berisiko))>
            <label class="form-check-label" for="is_berisiko">Tandai klien <b>berisiko</b> (hanya terlihat oleh psikolog)</label>
        </div>

        @error('status_rekam') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

        <div class="d-flex gap-2">
            <button type="submit" name="status_rekam" value="draft" class="vk-btn vk-btn-soft"><i class="bi bi-save"></i> Simpan Draft</button>
            <button type="submit" name="status_rekam" value="final" class="vk-btn vk-btn-primary flex-grow-1"><i class="bi bi-check-circle"></i> Simpan Catatan Sesi</button>
        </div>
    </form>
</div>
@endsection
