@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali input berikut:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="dashboard-card mb-3" style="height: fit-content; min-height: auto;">
    <h5 class="fw-bold mb-1">Informasi Kecamatan</h5>
    <p class="text-muted small mb-3">
        Pilih kecamatan yang akan diberikan data pendukung.
    </p>

    <div class="mb-3">
        <label class="form-label fw-semibold">
            Kecamatan <span class="text-danger">*</span>
        </label>

        @if(($mode ?? 'create') === 'edit')
            <input type="text"
                   class="form-control"
                   value="{{ $pendukung_kecamatan->kecamatan->nama }}"
                   disabled>
        @else
            <select name="kecamatan_id"
                    class="form-select @error('kecamatan_id') is-invalid @enderror"
                    required>
                <option value="">-- Pilih Kecamatan --</option>

                @foreach($kecamatans as $kecamatan)
                    <option value="{{ $kecamatan->id }}"
                        {{ old('kecamatan_id', request('kecamatan_id')) == $kecamatan->id ? 'selected' : '' }}>
                        {{ $kecamatan->nama }}
                    </option>
                @endforeach
            </select>

            @error('kecamatan_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        @endif
    </div>
</div>

<div class="dashboard-card mb-3" style="height: fit-content; min-height: auto;">
    <h5 class="fw-bold mb-1">C4 — Dukungan Akomodasi</h5>
    <p class="text-muted small mb-3">
        Jumlah kamar hotel dan penginapan pada wilayah kecamatan.
    </p>

    <label class="form-label fw-semibold">Jumlah Kamar</label>

    <input type="number"
           name="jumlah_kamar"
           min="0"
           class="form-control @error('jumlah_kamar') is-invalid @enderror"
           value="{{ old('jumlah_kamar', $pendukung_kecamatan->jumlah_kamar ?? '') }}"
           required>

    @error('jumlah_kamar')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="dashboard-card mb-3" style="height: fit-content; min-height: auto;">
    <h5 class="fw-bold mb-1">C5 — Sarana Ekonomi Pendukung</h5>
    <p class="text-muted small mb-3">
        Jumlah rumah makan dan restoran pada wilayah kecamatan.
    </p>

    <label class="form-label fw-semibold">
        Jumlah Rumah Makan/Restoran
    </label>

    <input type="number"
           name="jumlah_rumah_makan"
           min="0"
           class="form-control @error('jumlah_rumah_makan') is-invalid @enderror"
           value="{{ old('jumlah_rumah_makan', $pendukung_kecamatan->jumlah_rumah_makan ?? '') }}"
           required>

    @error('jumlah_rumah_makan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="dashboard-card mb-4" style="height: fit-content; min-height: auto;">
    <h5 class="fw-bold mb-1">Informasi Sumber Data</h5>
    <p class="text-muted small mb-3">
        Tahun dan sumber data C4 dan C5.
    </p>

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold">Tahun Data</label>

            <input type="number"
                   name="tahun_data"
                   min="2000"
                   max="2100"
                   class="form-control @error('tahun_data') is-invalid @enderror"
                   value="{{ old('tahun_data', $pendukung_kecamatan->tahun_data ?? date('Y')) }}"
                   required>

            @error('tahun_data')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Sumber Data</label>

            <input type="text"
                   name="sumber"
                   class="form-control @error('sumber') is-invalid @enderror"
                   value="{{ old('sumber', $pendukung_kecamatan->sumber ?? '') }}"
                   placeholder="Contoh: BPS Kabupaten Toba"
                   required>

            @error('sumber')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('pendukung-kecamatan.index') }}"
       class="btn btn-light border">
        Batal
    </a>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>
        {{ ($mode ?? 'create') === 'edit' ? 'Simpan Perubahan' : 'Simpan Data' }}
    </button>
</div>