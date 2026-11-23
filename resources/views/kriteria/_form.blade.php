
@php
    $isEdit = isset($kriteria);
@endphp

<div class="dashboard-card">

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Data belum valid.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3">

        <div class="col-md-4">
            <label class="form-label fw-semibold">Kode Kriteria</label>
            <input type="text" name="kode"
                   class="form-control"
                   value="{{ old('kode', $kriteria->kode ?? '') }}"
                   placeholder="Contoh: C1" required>
        </div>

        <div class="col-md-8">
            <label class="form-label fw-semibold">Nama Kriteria</label>
            <input type="text" name="nama"
                   class="form-control"
                   value="{{ old('nama', $kriteria->nama ?? '') }}"
                   placeholder="Nama kriteria" required>
        </div>

        <div class="col-12">
            <label class="form-label fw-semibold">Indikator</label>
            <textarea name="indikator" class="form-control" rows="3"
                      placeholder="Penjelasan indikator kriteria"
                      required>{{ old('indikator', $kriteria->indikator ?? '') }}</textarea>
        </div>

        <div class="col-md-4">
            <label class="form-label fw-semibold">Satuan</label>
            <input type="text" name="satuan" class="form-control"
                   value="{{ old('satuan', $kriteria->satuan ?? '') }}"
                   placeholder="Contoh: km, unit">
        </div>

        <div class="col-md-4">
            <label class="form-label fw-semibold">Jenis Kriteria</label>
            <select name="jenis" class="form-select" required>
                <option value="">Pilih jenis</option>
                <option value="benefit" @selected(old('jenis', $kriteria->jenis ?? '') === 'benefit')>
                    Benefit
                </option>
                <option value="cost" @selected(old('jenis', $kriteria->jenis ?? '') === 'cost')>
                    Cost
                </option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label fw-semibold">Transformasi Data</label>
            <select name="transformasi" class="form-select" required>
                <option value="">Pilih transformasi</option>
                <option value="none" @selected(old('transformasi', $kriteria->transformasi ?? 'none') === 'none')>
                    Tanpa Transformasi
                </option>
                <option value="log" @selected(old('transformasi', $kriteria->transformasi ?? '') === 'log')>
                    Logaritma
                </option>
                <option value="rating_terbobot" @selected(old('transformasi', $kriteria->transformasi ?? '') === 'rating_terbobot')>
                    Rating Terbobot
                </option>
            </select>
        </div>

        <div class="col-md-8">
            <label class="form-label fw-semibold">Sumber Data</label>
            <input type="text" name="sumber_data" class="form-control"
                   value="{{ old('sumber_data', $kriteria->sumber_data ?? '') }}"
                   placeholder="Sumber data kriteria">
        </div>

        <div class="col-md-4">
            <label class="form-label fw-semibold">Urutan</label>
            <input type="number" name="urutan" class="form-control"
                   min="1"
                   value="{{ old('urutan', $kriteria->urutan ?? 1) }}" required>
        </div>

        <div class="col-12">
            <input type="hidden" name="aktif" value="0">
            <div class="form-check">
                <input type="checkbox" name="aktif" value="1"
                       class="form-check-input" id="aktif"
                       @checked(old('aktif', $kriteria->aktif ?? true))>
                <label class="form-check-label fw-semibold" for="aktif">
                    Kriteria aktif
                </label>
            </div>
        </div>

    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
        <a href="{{ route('kriteria.index') }}" class="btn btn-light">
            Batal
        </a>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Simpan Kriteria
        </button>
    </div>
</div>
