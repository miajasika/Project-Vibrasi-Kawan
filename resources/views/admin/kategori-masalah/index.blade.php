@extends('layouts.app')
@section('title', 'Kategori Masalah')
@push('styles')
<style>
    .vk-switch .form-check-input { width: 2.6em; height: 1.4em; cursor: pointer; }
    .vk-switch .form-check-input:checked { background-color: var(--vk-primary); border-color: var(--vk-primary); }
    .vk-switch .form-check-input:focus { box-shadow: 0 0 0 .2rem rgba(161,62,77,.2); }
    .vk-row-nonaktif strong { color: #a99598; }
    .vk-table th { font-size: 12px; letter-spacing: .04em; text-transform: uppercase; color: #806d70; }
</style>
@endpush

@section('content')
<div class="vk-page-heading">
    <div>
        <span class="vk-kicker">● MASTER DATA</span>
        <h1>Kategori Masalah</h1>
    </div>
</div>

<section class="vk-panel mb-3">
    <h2 class="d-flex align-items-center gap-2 mb-3" style="font-size:16px">
        <i class="bi bi-plus-circle" style="color:var(--vk-primary)"></i> Tambah Kategori Baru
    </h2>
    <form method="POST" action="{{ route('admin.kategori-masalah.store')}}" class="d-flex gap-3">
        @csrf
        <input type="hidden" name="is_aktif" value="1">
        <div class="vk-input-wrap flex-grow-1">
            <input type="text" name="nama" value="{{ old('nama') }}" maxlength="30" required
            placeholder="Nama Kategori (maks. 30 karakter)" aria-label="Nama kategori baru">
        </div>
        <button type="submit" class="vk-btn vk-btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah
        </button>
    </form>
    @error('nama') <span class="vk-error">{{ $message}}</span> @enderror
</section>

<section class="vk-panel">
    <div class="vk-panel-heading">
        <div>
            <h2>Daftar Kategori</h2>
        </div>
        <span class="vk-count-pill">{{ $kategori->total() }} Kategori</span>
    </div>

    <form method="GET" action="{{ route('admin.kategori-masalah.index') }}" class="d-flex gap-2 mb-4">
    <div class="vk-input-wrap flex-grow-1">
        <i class="bi bi-search"></i>
        <input type="text" name="q" value="{{ $cari }}" placeholder="Cari nama kategori...">
    </div>
    <button type="submit" class="vk-btn vk-btn-soft">Cari</button>
    @if ($cari !== '')
        <a href="{{ route('admin.kategori-masalah.index') }}" class="vk-btn vk-btn-soft">Reset</a>
    @endif
    </form>

    @if ($kategori->isEmpty())
        <div class="vk-empty-state">
            <i class="bi bi-tags"></i>
            <h3>{{ $cari !== '' ? 'Kategori tidak ditemukan' : 'Belum ada kategori' }}</h3>
            <p>{{ $cari !== '' ? 'Coba kata kunci lain.' : 'Tambahkan kategori pertama lewat form di atas.' }}</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table vk-table align-middle">
                <thead>
                    <tr>
                        <th>Nama Kategori</th>
                        <th>Jumlah Sesi</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($kategori as $item)
                    <tr class="{{ $item->is_aktif ? '' : 'vk-row-nonaktif' }}">
                        <td>
                            <strong>{{ $item->nama }}</strong>
                        </td>
                        <td>
                            {{ $item->rekam_klinis_count }}
                        </td>
                        <td>
                            <span class="{{ $item->is_aktif ? 'vk-status-done' : 'vk-status-wait' }}">
                                {{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1 align-items-center">
                                <form method="POST" action="{{ route('admin.kategori-masalah.toggle', $item) }}" class="m-0">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="vk-btn vk-btn-soft" style="padding:8px 12px">
                                        {{ $item->is_aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <a href="{{ route('admin.kategori-masalah.edit', $item) }}"
                                    class="vk-btn vk-btn-soft" style="padding:8px 12px" title="Ubah">Ubah
                                </a>
                                <form method="POST" action="{{ route('admin.kategori-masalah.destroy', $item) }}"
                                    onsubmit="return confirm(@js('Hapus kategori ' . $item->nama . '?'))" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="vk-btn vk-btn-soft" style="padding:8px 12px" title="Hapus">Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $kategori->links('pagination::bootstrap-5') }}</div>
    @endif
</section>
@endsection
