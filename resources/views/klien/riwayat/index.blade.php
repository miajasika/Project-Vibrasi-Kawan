@extends('layouts.app')
@section('title', 'Riwayat Konseling')

@section('content')
<h1 class="vk-page-heading">Riwayat Konseling</h1>

<div class="vk-panel">
    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ $cari }}" class="form-control"
                   placeholder="Cari nama psikolog...">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach ($daftarStatus as $s)
                    <option value="{{ $s }}" @selected($status === $s)>
                        {{ ucfirst(str_replace('_', ' ', $s)) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="vk-btn vk-btn-primary">Filter</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr><th>Tanggal</th><th>Psikolog</th><th>Mode</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($riwayatKonseling as $b)
                @php
                    $badge = match ($b->status) {
                        'selesai'  => 'vk-status-done',
                        'diterima' => 'badge text-bg-primary',
                        'ditolak'  => 'badge text-bg-danger',
                        default    => 'vk-status-wait',
                    };
                @endphp
                <tr>
                    <td>
                        {{ $b->jadwalPraktik->tanggal->locale('id')->translatedFormat('l, d F Y') }}<br>
                        <small class="text-muted">
                            {{ substr($b->jadwalPraktik->jam_mulai, 0, 5) }}–{{ substr($b->jadwalPraktik->jam_selesai, 0, 5) }} WIB
                        </small>
                    </td>
                    <td>{{ $b->jadwalPraktik->psikolog->user->nama }}</td>
                    <td>{{ ucfirst($b->mode) }}</td>
                    <td><span class="{{ $badge }}">{{ ucfirst(str_replace('_', ' ', $b->status)) }}</span></td>
                    <td class="text-end">
                        @if (Route::has('klien.riwayat-konseling.show'))
                            <a href="{{ route('klien.riwayat-konseling.show', $b->booking_id) }}"
                               class="vk-btn vk-btn-soft">Detail</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">
                    <div class="vk-empty-state">Belum ada riwayat konseling.</div>
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $riwayatKonseling->links('pagination::bootstrap-5') }}
</div>
@endsection
