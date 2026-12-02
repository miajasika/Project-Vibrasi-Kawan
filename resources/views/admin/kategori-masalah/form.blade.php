<div class="vk-field">
    <label for="nama">Nama kategori <b>*</b></label>
    <div class="vk-input-wrap">
        <i class="bi bi-tag"></i>
        <input type="text" id="nama" name="nama" maxlength="30" required
            value="{{ old('nama', $kategori->nama ?? '') }}"
            placeholder="Contoh: Stres Akademik">
    </div>
    @error('nama') <span class="vk-error">{{ $message }}</span> @enderror
</div>

<div class="vk-field">
    <label class="vk-checkbox" for="is_aktif">
        <input type="checkbox" id="is_aktif" name="is_aktif" value="1"
            @checked((bool) old('is_aktif', $kategori->is_aktif ?? true))>
        <span>Aktif</span>
    </label>
    @error('is_aktif') <span class="vk-error">{{ $message }}</span> @enderror
</div>

<div class="d-flex gap-2">
    <button type="submit" class="vk-btn vk-btn-primary">
        <i class="bi bi-check2"></i> Simpan
    </button>
    <a href="{{ route('admin.kategori-masalah.index') }}" class="vk-btn vk-btn-soft">Batal</a>
</div>
