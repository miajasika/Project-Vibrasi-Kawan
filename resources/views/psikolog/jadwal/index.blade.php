@extends('layouts.app')
@section('title', 'Atur Jadwal')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/psikolog-jadwal.css') }}">
@endpush

@section('content')
@php
    $semua = $hitung->sum();
    $statusAktif = request('status');
    $tab = fn ($s) => request()->fullUrlWithQuery(['status' => $s, 'page' => null]);
@endphp

<div class="vk-page-heading"><div><h1>Atur Jadwal Praktik</h1></div></div>

<section class="jp-card">
    <div class="jp-head">
        <div>
            <h2>Buka Slot Baru</h2>
            <p>Tambahkan waktu praktik baru untuk sesi konseling online maupun tatap muka langsung.</p>
        </div>
        <span class="jp-pill"><i class="bi bi-stopwatch"></i> Durasi Baku: 60 Menit</span>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger py-2">
            @foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('psikolog.jadwal.store') }}" class="jp-form">
        @csrf
        <div>
            <label for="tanggal">Tanggal Praktik</label>
            <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" class="form-control">
        </div>
        <div>
            <label for="jam_mulai">Jam Mulai</label>
            <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai') }}" class="form-control">
        </div>
        <div>
            <label for="jam_selesai">Jam Selesai</label>
            <input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai') }}" class="form-control" readonly>
        </div>
        <button class="jp-btn"><i class="bi bi-plus-lg"></i> Tambah Slot</button>
    </form>
</section>

<section class="jp-card">
    <div class="jp-head">
        <div>
            <h2>Daftar Jadwal Praktik</h2>
        </div>
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <div class="jp-tabs">
                <a href="{{ $tab(null) }}" class="{{ !$statusAktif ? 'active' : '' }}">Semua ({{ $semua }})</a>
                <a href="{{ $tab('tersedia') }}" class="{{ $statusAktif === 'tersedia' ? 'active' : '' }}">Tersedia ({{ $hitung['tersedia'] ?? 0 }})</a>
                <a href="{{ $tab('terbooking') }}" class="{{ $statusAktif === 'terbooking' ? 'active' : '' }}">Terbooking ({{ $hitung['terbooking'] ?? 0 }})</a>
                <a href="{{ $tab('ditutup') }}" class="{{ $statusAktif === 'ditutup' ? 'active' : '' }}">Ditutup ({{ $hitung['ditutup'] ?? 0 }})</a>
            </div>
            <form method="GET">
                <input type="hidden" name="status" value="{{ request('status') }}">
                <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control" onchange="this.form.submit()" title="Filter tanggal">
            </form>
        </div>
    </div>

    <div class="table-responsive">
        <table class="jp-table">
            <thead>
                <tr><th>Tanggal Praktik</th><th>Rentang Jam</th><th>Status Ketersediaan</th><th>Keterangan / Klien</th><th class="text-end">Tindakan</th></tr>
            </thead>
            <tbody>
            @forelse ($jadwal as $j)
                @php
                    $b = $j->booking->first();
                    $nama = $b?->klien?->user?->name;
                    $inisial = $nama ? \Illuminate\Support\Str::upper(collect(explode(' ', $nama))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('')) : '';
                @endphp
                <tr>
                    <td><div class="jp-date"><i class="bi bi-calendar3"></i>{{ $j->tanggal->locale('id')->translatedFormat('l, d M Y') }}</div></td>
                    <td>{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }} WIB</td>
                    <td><span class="jp-badge {{ $j->status }}">{{ ucfirst($j->status) }}</span></td>
                    <td>
                        @if ($j->status === 'tersedia')
                            <span class="text-muted">Terbuka untuk booking</span>
                        @elseif ($j->status === 'terbooking' && $b)
                            <span class="jp-avatar">{{ $inisial }}</span>{{ $nama }}
                            <span class="text-muted">({{ ucfirst($b->mode ?? '-') }} Sesi)</span>
                        @else
                            <span class="text-muted">Ditutup</span>
                        @endif
                    </td>
                    <td>
                        <div class="jp-act">
                            @if ($j->status === 'tersedia')
                                <a href="{{ route('psikolog.jadwal.edit', $j) }}" class="jp-edit">Ubah</a>
                                <form action="{{ route('psikolog.jadwal.destroy', $j) }}" method="POST" onsubmit="return confirm('Hapus slot ini?')">
                                    @csrf @method('DELETE')
                                    <button class="jp-del"><i class="bi bi-trash3"></i> Hapus</button>
                                </form>
                            @else
                                <span class="jp-lock"><i class="bi bi-lock"></i> {{ $j->status === 'terbooking' ? 'Sudah dibooking' : 'Terkunci' }}</span>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="vk-empty-state"><i class="bi bi-calendar2"></i><h3>Belum ada slot</h3><p>Gunakan form di atas untuk membuka jadwal praktik.</p></div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $jadwal->links() }}</div>
</section>
@endsection

@push('scripts')
<script>
    const mulai = document.getElementById('jam_mulai');
    const selesai = document.getElementById('jam_selesai');
    function hitungSelesai() {
        if (!mulai.value) return;
        const [h, m] = mulai.value.split(':').map(Number);
        const t = h * 60 + m + 60;
        selesai.value = String(Math.floor(t / 60) % 24).padStart(2, '0') + ':' + String(t % 60).padStart(2, '0');
    }
    mulai.addEventListener('input', hitungSelesai);
    hitungSelesai();
</script>
@endpush
