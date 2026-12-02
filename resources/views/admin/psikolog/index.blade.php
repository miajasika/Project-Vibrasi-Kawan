@extends('layouts.app')

@section('title', 'Kelola Psikolog')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Psikolog</h4>
            <p class="text-muted small mb-0">Manajemen akun dan profil profesional psikolog Vibrasi Kawan.</p>
        </div>
        <a href="{{ route('admin.psikolog.create') }}" class="btn btn-primary rounded-pill px-4">
            <i class="bi bi-plus-lg me-1"></i> Tambah Psikolog
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.psikolog.index') }}" class="row g-2 align-items-center">
                <div class="col-md-6">
                    <input type="text" name="search" value="{{ $search }}" class="form-control"
                           placeholder="Cari nama, email, No. SIPP, atau spesialisasi...">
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
                        <a href="{{ route('admin.psikolog.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                        <th class="ps-4">Psikolog</th>
                        <th>No. SIPP</th>
                        <th>Spesialisasi</th>
                        <th>No. HP</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($psikologs as $psikolog)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    @if ($psikolog->foto)
                                        <img src="{{ asset('storage/' . $psikolog->foto) }}" alt="{{ $psikolog->user->name }}"
                                             class="rounded-circle object-fit-cover" style="width: 44px; height: 44px;">
                                    @else
                                        <div class="rounded-circle bg-primary-subtle text-primary fw-bold d-flex align-items-center justify-content-center"
                                             style="width: 44px; height: 44px;">
                                            {{ strtoupper(substr($psikolog->user->name ?? 'P', 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold">{{ $psikolog->user->name ?? '-' }}</div>
                                        <div class="text-muted small">{{ $psikolog->user->email ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $psikolog->no_sipp }}</span></td>
                            <td>{{ $psikolog->spesialisasi }}</td>
                            <td>{{ $psikolog->user->no_hp ?? '-' }}</td>
                            <td>
                                @if ($psikolog->user?->is_aktif)
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('admin.psikolog.show', $psikolog) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.psikolog.edit', $psikolog) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.psikolog.destroy', $psikolog) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data psikolog ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Belum ada data psikolog yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($psikologs->hasPages())
            <div class="card-footer bg-white border-0 py-3 px-4">
                {{ $psikologs->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection
