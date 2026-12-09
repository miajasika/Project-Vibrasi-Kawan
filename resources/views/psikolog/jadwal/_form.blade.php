<form method="POST" action="{{ $action }}">
    @csrf
    @if (isset($jadwal)) @method('PUT') @endif

    <div class="row g-3 align-items-start">
        <div class="col-md-4 vk-field mb-0">
            <label for="tanggal">Tanggal Praktik</label>
            <div class="vk-input-wrap">
                <i class="bi bi-calendar3"></i>
                <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal', isset($jadwal) ? $jadwal->tanggal->format('Y-m-d') : '') }}">
            </div>
            @error('tanggal')<span class="vk-error">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-4 vk-field mb-0">
            <label for="jam_mulai">Jam Mulai</label>
            <div class="vk-input-wrap">
                <i class="bi bi-clock"></i>
                <input type="time" id="jam_mulai" name="jam_mulai" value="{{ old('jam_mulai', isset($jadwal) ? substr($jadwal->jam_mulai, 0, 5) : '') }}">
            </div>
            @error('jam_mulai')<span class="vk-error">{{ $message }}</span>@enderror
        </div>

        <div class="col-md-4 vk-field mb-0">
            <label for="jam_selesai">Jam Selesai (otomatis +60 menit)</label>
            <div class="vk-input-wrap">
                <i class="bi bi-clock-history"></i>
                <input type="time" id="jam_selesai" name="jam_selesai" value="{{ old('jam_selesai', isset($jadwal) ? substr($jadwal->jam_selesai, 0, 5) : '') }}" readonly>
            </div>
            @error('jam_selesai')<span class="vk-error">{{ $message }}</span>@enderror
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button class="vk-btn vk-btn-primary">Simpan</button>
        <a href="{{ route('psikolog.jadwal.index') }}" class="vk-btn vk-btn-soft">Batal</a>
    </div>
</form>
