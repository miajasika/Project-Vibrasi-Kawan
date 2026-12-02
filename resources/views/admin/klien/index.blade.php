@extends('layouts.app')

@section('title', 'Kelola Akun Klien')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Akun Klien</h4>
            <p class="text-muted small mb-0">Pantau daftar klien terdaftar dan atur status aktif/nonaktif akun.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.klien.index') }}" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <input type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Cari nama, email, atau No. HP klien...">
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="1" {{ $status === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ $status === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>
                    @if ($search || ($status !== null && $status !== ''))
                        <a href="{{ route('admin.klien.index') }}" class="btn btn-outline-secondary">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Klien</th>
                        <th>No. HP</th>
                        <th>Total Booking</th>
                        <th>Status Akun</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kliens as $klien)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center"
                                         style="width: 42px; height: 42px;">
                                        {{ strtoupper(substr($klien->user->name ?? 'K', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold">{{ $klien->user->name ?? '-' }}</div>
                                        <div class="text-muted small">{{ $klien->user->email ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $klien->user->no_hp ?? '-' }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ $klien->booking_count }} sesi</span>
                            </td>
                            <td>
                                @if ($klien->user?->is_aktif)
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3">Aktif</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-3">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <form action="{{ route('admin.klien.toggle-aktif', $klien) }}" method="POST"
                                      onsubmit="return confirm(@js('Ubah status aktif akun klien ' . ($klien->user->name ?? '') . '?'))">
                                    @csrf
                                    @method('PATCH')
                                    @if ($klien->user?->is_aktif)
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                            <i class="bi bi-person-x me-1"></i> Nonaktifkan
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                            <i class="bi bi-person-check me-1"></i> Aktifkan
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                Belum ada data klien yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kliens->hasPages())
            <div class="card-footer bg-white border-0 py-3 px-4">
                {{ $kliens->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
