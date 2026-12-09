@extends('layouts.app')
@section('title', 'Jadwal ' . $psikolog->user->name)

@push('styles')
<link rel="stylesheet" href="{{ asset('css/klien-booking.css') }}">
@endpush

@section('content')
@php
    $nama = $psikolog->user->name;
    $inisial = \Illuminate\Support\Str::upper(collect(explode(' ', $nama))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
    $fotoUrl = $psikolog->foto ? (str_starts_with($psikolog->foto, 'http') ? $psikolog->foto : asset('storage/' . $psikolog->foto)) : null;
    $adaModal = $errors->any() && old('jadwal_id');
    $tglId = fn ($t) => \Illuminate\Support\Carbon::parse($t)->locale('id');
@endphp

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <a href="{{ route('klien.cari-psikolog.index') }}" class="vk-btn vk-btn-soft"><i class="bi bi-arrow-left"></i> Kembali ke Cari Psikolog</a>
    <small class="text-muted"><i class="bi bi-shield-check"></i> Kerahasiaan Terjamin &bull; Layanan Terakreditasi</small>
</div>

@if ($errors->any() && ! $adaModal)
    <div class="vk-form-alert">
        @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
    </div>
@endif

<section class="vk-panel d-flex align-items-center gap-4 flex-wrap">
    @if ($fotoUrl)
        <img src="{{ $fotoUrl }}" alt="{{ $nama }}" class="kb-photo">
    @else
        <span class="kb-photo kb-initial">{{ $inisial }}</span>
    @endif
    <div class="flex-grow-1">
        <h1 class="h3 fw-bold mb-2">{{ $nama }}@if ($psikolog->spesialisasi), {{ $psikolog->spesialisasi }}@endif</h1>
        <span class="vk-count-pill"><i class="bi bi-patch-check-fill"></i> SIPPK: {{ $psikolog->no_sipp }}</span>
    </div>
    <div class="text-end">
        <small class="text-muted fw-bold d-block">TARIF KONSELING</small>
        <span class="kb-price">Rp175.000</span> <span class="text-muted">/ 60 menit</span>
    </div>
</section>

<section class="vk-panel">
    <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
        <strong>Pilih Tanggal:</strong>
        <small class="text-muted">Zona Waktu: WIB (Jakarta)</small>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('klien.cari-psikolog.show', $psikolog) }}" class="vk-btn {{ ! request('tanggal') ? 'vk-btn-primary' : 'vk-btn-soft' }}">Semua Hari</a>
        @foreach ($tanggalChip as $tgl)
            @php
                $c = $tglId($tgl);
                $label = $c->isToday() ? 'Hari Ini (' . $c->translatedFormat('d M') . ')'
                    : ($c->isTomorrow() ? 'Besok (' . $c->translatedFormat('d M') . ')' : $c->translatedFormat('l, d M'));
            @endphp
            <a href="{{ route('klien.cari-psikolog.show', [$psikolog, 'tanggal' => $tgl]) }}"
               class="vk-btn {{ request('tanggal') === $tgl ? 'vk-btn-primary' : 'vk-btn-soft' }}">{{ $label }}</a>
        @endforeach
    </div>
    <hr>
    <small class="text-muted"><i class="bi bi-info-circle"></i> Sesi berlangsung privat selama 60 menit</small>
</section>

<div class="d-flex align-items-center gap-2 mb-3">
    <h2 class="h4 fw-bold mb-0">Slot Tersedia</h2>
    <span class="vk-count-pill">{{ $slot->count() }} Slot</span>
</div>

@forelse ($slot as $s)
    @php
        $c = $tglId($s->tanggal);
        $suffix = $c->isToday() ? ' (Hari Ini)' : ($c->isTomorrow() ? ' (Besok)' : '');
        $tanggalTeks = $c->translatedFormat('l, d F Y') . $suffix;
        $jam = substr($s->jam_mulai, 0, 5) . ' - ' . substr($s->jam_selesai, 0, 5) . ' WIB';
    @endphp
    <article class="vk-panel d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <div class="vk-kicker"><i class="bi bi-calendar3"></i> {{ $tanggalTeks }}</div>
            <div class="kb-slot-time"><i class="bi bi-clock"></i> {{ $jam }}</div>
        </div>
        <button type="button" class="vk-btn vk-btn-primary" data-pilih data-weekend="{{ $c->isWeekend() ? 1 : 0 }}" data-jadwal="{{ $s->jadwal_id }}" data-label="{{ $tanggalTeks }} &bull; {{ $jam }}">
            Pilih &amp; Booking <i class="bi bi-arrow-right"></i>
        </button>
    </article>
@empty
    <div class="vk-panel">
        <div class="vk-empty-state"><i class="bi bi-calendar2"></i><h3>Belum ada slot tersedia</h3><p>Coba tanggal lain atau kembali lagi nanti.</p></div>
    </div>
@endforelse

<div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('klien.booking.store') }}" class="modal-content border-0 rounded-4">
            @csrf
            <input type="hidden" name="jadwal_id" id="jadwal_id" value="{{ old('jadwal_id') }}">

            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">Konfirmasi Booking</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body">
                @if ($adaModal)
                    <div class="vk-form-alert">
                        @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                    </div>
                @endif

                <div class="vk-form-alert fw-bold" id="ringkas"></div>

                <div class="vk-field">
                    <label for="mode">Mode sesi</label>
                    <select name="mode" id="mode" class="form-select kb-select">
                        <option value="">Pilih mode</option>
                        <option value="online" @selected(old('mode') === 'online')>Online (Google Meet)</option>
                        <option value="offline" @selected(old('mode') === 'offline')>Tatap muka (offline)</option>
                    </select>
                    @error('mode')<span class="vk-error">{{ $message }}</span>@enderror
                </div>

                <small class="text-muted d-block mb-3" id="info-kampus" style="display:none">
                    Sesi offline hari kerja<br>
                    Tempat: Inkubator Bisnis Universitas Airlangga.
                </small>

                <div class="vk-field" id="lokasi-grup" style="display:none">
                    <label for="lokasi">Usulan lokasi (akhir pekan)</label>
                    <div class="vk-input-wrap">
                        <i class="bi bi-geo-alt"></i>
                        <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi') }}" placeholder="Contoh: Biro psikologi rekanan atau tempat yang kamu usulkan">
                    </div>
                    @error('lokasi')<span class="vk-error">{{ $message }}</span>@enderror
                </div>

                <div class="vk-field">
                    <label for="catatan_klien">Catatan (opsional)</label>
                    <textarea name="catatan_klien" id="catatan_klien" rows="3" class="form-control" placeholder="Ceritakan singkat keluhan atau tujuan konselingmu">{{ old('catatan_klien') }}</textarea>
                    @error('catatan_klien')<span class="vk-error">{{ $message }}</span>@enderror
                </div>

                <small class="text-muted">Tarif Rp175.000 per 60 menit, dihitung dari durasi sesi sebenarnya dan dibayar setelah sesi selesai.</small>
            </div>

            <div class="modal-footer border-0">
                <button type="button" class="vk-btn vk-btn-soft" data-bs-dismiss="modal">Batal</button>
                <button class="vk-btn vk-btn-primary">Kirim Booking</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const modal = new bootstrap.Modal(document.getElementById('bookingModal'));
    const mode = document.getElementById('mode');
    const lokasi = document.getElementById('lokasi-grup');
    const infoKampus = document.getElementById('info-kampus');
    let akhirPekan = false;

    function aturLokasi() {
        const offline = mode.value === 'offline';
        lokasi.style.display = offline && akhirPekan ? 'block' : 'none';
        infoKampus.style.display = offline && ! akhirPekan ? 'block' : 'none';
    }
    mode.addEventListener('change', aturLokasi);

    function isi(btn) {
        document.getElementById('jadwal_id').value = btn.dataset.jadwal;
        document.getElementById('ringkas').textContent = btn.dataset.label;
        akhirPekan = btn.dataset.weekend === '1';
        aturLokasi();
    }

    document.querySelectorAll('[data-pilih]').forEach(btn => {
        btn.addEventListener('click', () => { isi(btn); modal.show(); });
    });

    @if ($adaModal)
        const lama = document.querySelector('[data-jadwal="{{ old('jadwal_id') }}"]');
        if (lama) { isi(lama); modal.show(); }
    @endif
</script>
@endpush
