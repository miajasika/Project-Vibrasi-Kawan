@extends('layouts.app')

@section('title', 'Tambah Psikolog')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Tambah Psikolog Baru</h4>
            <p class="text-muted small mb-0">Buat akun login sekaligus lengkapi profil SIPP psikolog.</p>
        </div>
        <a href="{{ route('admin.psikolog.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="{{ route('admin.psikolog.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap & Gelar <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Contoh: Dr. Rina Kusuma, M.Psi., Psikolog" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email Login <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="psikolog@vibrasikawan.test" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nomor SIPP <span class="text-danger">*</span></label>
                        <input type="text" name="no_sipp" value="{{ old('no_sipp') }}"
                               class="form-control @error('no_sipp') is-invalid @enderror"
                               placeholder="Contoh: 2024-01-12345" required>
                        @error('no_sipp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Spesialisasi <span class="text-danger">*</span></label>
                        <input type="text" name="spesialisasi" value="{{ old('spesialisasi') }}"
                               class="form-control @error('spesialisasi') is-invalid @enderror"
                               placeholder="Contoh: Kecemasan, Stres Kerja & Keluarga" required>
                        @error('spesialisasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Nomor HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                               class="form-control @error('no_hp') is-invalid @enderror"
                               placeholder="0812xxxxxxxx">
                        @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Foto Profil</label>
                        <input type="file" name="foto" accept="image/png,image/jpeg,image/webp"
                               class="form-control @error('foto') is-invalid @enderror">
                        <div class="form-text">Format JPG, PNG, atau WEBP maksimal 2 MB.</div>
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
                                  class="form-control @error('deskripsi') is-invalid @enderror"
                                  placeholder="Tuliskan pengalaman praktik, pendekatan konseling, dan latar belakang pendidikan...">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('admin.psikolog.index') }}" class="btn btn-light px-4">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Psikolog</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
