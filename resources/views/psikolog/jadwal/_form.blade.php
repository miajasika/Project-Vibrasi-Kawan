<form method="POST" action="{{ $action }}">
    @csrf
    @if (isset($jadwal)) @method('PUT') @endif
    <div class="mb-3">
        <label class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror"
               value="{{ old('tanggal', isset($jadwal) ? $jadwal->tanggal->format('Y-m-d') : '') }}">
        @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label">Jam mulai</label>
            <input type="time" name="jam_mulai" class="form-control @error('jam_mulai') is-invalid @enderror"
                   value="{{ old('jam_mulai', isset($jadwal) ? substr($jadwal->jam_mulai, 0, 5) : '') }}">
            @error('jam_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Jam selesai</label>
            <input type="time" name="jam_selesai" class="form-control @error('jam_selesai') is-invalid @enderror"
                   value="{{ old('jam_selesai', isset($jadwal) ? substr($jadwal->jam_selesai, 0, 5) : '') }}">
            @error('jam_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('psikolog.jadwal.index') }}" class="btn btn-link">Batal</a>
</form>
