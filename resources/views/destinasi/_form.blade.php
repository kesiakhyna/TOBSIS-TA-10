
<div class="mb-3">
    <label for="nama" class="form-label fw-semibold">
        Nama Destinasi <span class="text-danger">*</span>
    </label>
    <input type="text"
           name="nama"
           id="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $destinasi->nama ?? '') }}"
           placeholder="Contoh: Pantai Lumban Bulbul"
           maxlength="150"
           required>
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="desa" class="form-label fw-semibold">
        Nama Desa <span class="text-danger">*</span>
    </label>
    <input type="text"
           name="desa"
           id="desa"
           class="form-control @error('desa') is-invalid @enderror"
           value="{{ old('desa', $destinasi->desa ?? '') }}"
           placeholder="Masukkan nama desa"
           maxlength="100"
           required>
    @error('desa')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="kecamatan_id" class="form-label fw-semibold">
        Kecamatan <span class="text-danger">*</span>
    </label>
    <select name="kecamatan_id"
            id="kecamatan_id"
            class="form-select @error('kecamatan_id') is-invalid @enderror"
            required>
        <option value="">-- Pilih Kecamatan --</option>

        @foreach($kecamatans as $kecamatan)
            <option value="{{ $kecamatan->id }}"
                {{ (string) old('kecamatan_id', $destinasi->kecamatan_id ?? '') === (string) $kecamatan->id ? 'selected' : '' }}>
                {{ $kecamatan->nama }}
            </option>
        @endforeach
    </select>
    @error('kecamatan_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="kategori" class="form-label fw-semibold">
        Kategori Destinasi <span class="text-danger">*</span>
    </label>
    <select name="kategori"
            id="kategori"
            class="form-select @error('kategori') is-invalid @enderror"
            required>
        <option value="">-- Pilih Kategori --</option>
        <option value="alam" {{ old('kategori', $destinasi->kategori ?? '') == 'alam' ? 'selected' : '' }}>
            Alam
        </option>
        <option value="budaya" {{ old('kategori', $destinasi->kategori ?? '') == 'budaya' ? 'selected' : '' }}>
            Budaya
        </option>
        <option value="buatan" {{ old('kategori', $destinasi->kategori ?? '') == 'buatan' ? 'selected' : '' }}>
            Buatan
        </option>
    </select>
    @error('kategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="aktif" class="form-label fw-semibold">
        Status Destinasi <span class="text-danger">*</span>
    </label>
    <select name="aktif"
            id="aktif"
            class="form-select @error('aktif') is-invalid @enderror"
            required>
        <option value="1" {{ (string) old('aktif', isset($destinasi) ? (int) $destinasi->aktif : 1) === '1' ? 'selected' : '' }}>
            Aktif
        </option>
        <option value="0" {{ (string) old('aktif', isset($destinasi) ? (int) $destinasi->aktif : 1) === '0' ? 'selected' : '' }}>
            Tidak Aktif
        </option>
    </select>
    @error('aktif')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="catatan" class="form-label fw-semibold">
        Catatan
    </label>
    <textarea name="catatan"
              id="catatan"
              rows="3"
              class="form-control @error('catatan') is-invalid @enderror"
              placeholder="Tambahkan keterangan jika diperlukan">{{ old('catatan', $destinasi->catatan ?? '') }}</textarea>
    @error('catatan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
