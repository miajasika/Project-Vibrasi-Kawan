@extends('layouts.app')

@section('title', 'Detail Psikolog')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Profil Psikolog</h4>
            <p class="text-muted small mb-0">Informasi akun dan rekam praktik psikolog.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.psikolog.edit', $psikolog) }}" class="btn btn-warning rounded-pill px-4">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <a href="{{ route('admin.psikolog.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="row g-4 align-items-start">
                <div class="col-md-3 text-center">
                    @if ($psikolog->foto)
                        <img src="{{ asset('storage/' . $psikolog->foto) }}" alt="{{ $psikolog->user->name }}"
                             class="rounded-4 object-fit-cover shadow-sm mb-3" style="width: 160px; height: 160px;">
                    @else
                        <div class="rounded-4 bg-primary-subtle text-primary fw-bold fs-1 d-flex align-items-center justify-content-center mx-auto mb-3"
                             style="width: 160px; height: 160px;">
                            {{ strtoupper(substr($psikolog->user->name ?? 'P', 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        @if ($psikolog->user?->is_aktif)
                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">Akun Aktif</span>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3 py-2">Akun Nonaktif</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-9">
                    <h5 class="fw-bold mb-1">{{ $psikolog->user->name ?? '-' }}</h5>
                    <p class="text-primary fw-medium mb-3">{{ $psikolog->spesialisasi }}</p>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <div class="small text-muted">Nomor SIPP</div>
                            <div class="fw-semibold">{{ $psikolog->no_sipp }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="small text-muted">Email</div>
                            <div class="fw-semibold">{{ $psikolog->user->email ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="small text-muted">Nomor HP</div>
                            <div class="fw-semibold">{{ $psikolog->user->no_hp ?? '-' }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="small text-muted">Total Slot Jadwal Praktik</div>
                            <div class="fw-semibold">{{ $psikolog->jadwalPraktik->count() }} Jadwal</div>
                        </div>
                    </div>

                    <div class="border-top pt-3">
                        <div class="small text-muted mb-1">Biografi / Deskripsi</div>
                        <p class="mb-0">{{ $psikolog->deskripsi ?: 'Belum ada deskripsi profil.' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
