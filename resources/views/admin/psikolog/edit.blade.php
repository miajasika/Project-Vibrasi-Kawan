@extends('layouts.app')

@section('title', 'Edit Psikolog')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Data Psikolog</h4>
            <p class="text-muted small mb-0">Perbarui profil profesional atau status akun psikolog.</p>
        </div>
        <a href="{{ route('admin.psikolog.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="{{ route('admin.psikolog.update', $psikolog) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap & Gelar <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $psikolog->user->name) }}"
                               class="form-control @error('name') is-invalid @enderror" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email Login <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email', $psikolog->user->email) }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nomor SIPP <span class="text-danger">*</span></label>
                        <input type="text" name="no_sipp" value="{{ old('no_sipp', $psikolog->no_sipp) }}"
                               class="form-control @error('no_sipp') is-invalid @enderror" required>
                        @error('no_sipp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Spesialisasi <span class="text-danger">*</span></label>
                        <input type="text" name="spesialisasi" value="{{ old('spesialisasi', $psikolog->spesialisasi) }}"
                               class="form-control @error('spesialisasi') is-invalid @enderror" required>
                        @error('spesialisasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nomor HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $psikolog->user->no_hp) }}"
                               class="form-control @error('no_hp') is-invalid @enderror">
                        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Password Baru <span class="text-muted fw-normal">(Opsional)</span></label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Kosongkan jika tidak ingin mengubah password">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ganti Foto Profil</label>
                        <input type="file" name="foto" accept="image/png,image/jpeg,image/webp"
                               class="form-control @error('foto') is-invalid @enderror">
                        @if ($psikolog->foto)
                            <div class="mt-2 d-flex align-items-center gap-2">
                                <img src="{{ asset('storage/' . $psikolog->foto) }}" alt="Foto saat ini"
                                     class="rounded-circle object-fit-cover" style="width: 48px; height: 48px;">
                                <span class="small text-muted">Foto saat ini terpasang</span>
                            </div>
                        @endif
                        @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6 d-flex align-items-center">
                        <div class="form-check form-switch mt-3">
                            <input type="hidden" name="is_aktif" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" id="is_aktif"
                                   name="is_aktif" value="1"
                                   {{ old('is_aktif', $psikolog->user->is_aktif) ? 'checked' : '' }}>
                           <label class="form-check-label fw-semibold" for="is_aktif">Akun Psikolog Aktif</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Deskripsi / Biografi Singkat</label>
                        <textarea name="deskripsi" rows="4"
                                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $psikolog->deskripsi) }}</textarea>
                        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.psikolog.index') }}" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
