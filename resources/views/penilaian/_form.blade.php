
@php
    $data = $destinasi->data ?? null;

    $nilaiC3 = $destinasi->nilaiKriteria
        ->first(fn($n) => $n->kriteria?->kode === 'C3');
@endphp

{{-- PESAN VALIDASI --}}
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <strong>Periksa kembali input berikut:</strong>

        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- INFORMASI DESTINASI --}}
<div class="dashboard-card mb-3">
    <h5 class="fw-bold mb-3">
        <i class="bi bi-geo-alt text-primary me-2"></i>
        Informasi Destinasi
    </h5>

    <div class="mb-3">
        <label class="form-label fw-semibold">
            Destinasi Wisata <span class="text-danger">*</span>
        </label>

        @if(($mode ?? 'create') === 'edit')

            <input type="hidden"
                   name="destinasi_id"
                   value="{{ $destinasi->id }}">

            <input type="text"
                   class="form-control"
                   value="{{ $destinasi->nama }} - {{ $destinasi->kecamatan->nama ?? '-' }}"
                   disabled>

        @else

            <select name="destinasi_id"
                    class="form-select @error('destinasi_id') is-invalid @enderror"
                    required>

                <option value="">-- Pilih Destinasi --</option>

                @foreach($destinasis as $item)
                    <option value="{{ $item->id }}"
                        {{ old('destinasi_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama }} — {{ $item->kecamatan->nama ?? '-' }}
                    </option>
                @endforeach

            </select>

            @error('destinasi_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if($destinasis->isEmpty())
                <div class="alert alert-info mt-3 mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Tidak ada destinasi aktif yang tersedia untuk dinilai.
                    Periksa data destinasi atau penilaian yang sudah tersimpan.
                </div>
            @endif

        @endif
    </div>
</div>

{{-- C1: KUALITAS DAYA TARIK --}}
<div class="dashboard-card mb-3">
    <h5 class="fw-bold mb-1">
        C1 — Kualitas Daya Tarik
    </h5>

    <p class="text-muted small mb-3">
        Penilaian kualitas destinasi berdasarkan rating pengunjung.
    </p>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label fw-semibold">
                Rating (1–5) <span class="text-danger">*</span>
            </label>

            <input type="number"
                   name="rating"
                   step="0.1"
                   min="1"
                   max="5"
                   class="form-control @error('rating') is-invalid @enderror"
                   value="{{ old('rating', $data->rating ?? '') }}"
                   required>

            @error('rating')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">
                Jumlah Ulasan <span class="text-danger">*</span>
            </label>

            <input type="number"
                   name="jumlah_ulasan"
                   min="0"
                   class="form-control @error('jumlah_ulasan') is-invalid @enderror"
                   value="{{ old('jumlah_ulasan', $data->jumlah_ulasan ?? '') }}"
                   required>

            @error('jumlah_ulasan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">
                Sumber Rating <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="sumber_rating"
                   class="form-control @error('sumber_rating') is-invalid @enderror"
                   value="{{ old('sumber_rating', $data->sumber_rating ?? '') }}"
                   placeholder="Contoh: Google Maps"
                   required>

            @error('sumber_rating')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">
                Tanggal Akses Data <span class="text-danger">*</span>
            </label>

            <input type="date"
                   name="tanggal_akses"
                   class="form-control @error('tanggal_akses') is-invalid @enderror"
                   value="{{ old('tanggal_akses', $data?->tanggal_akses?->format('Y-m-d') ?? '') }}"
                   required>

            @error('tanggal_akses')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

    </div>
</div>

{{-- C2: POPULARITAS --}}
<div class="dashboard-card mb-3">
    <h5 class="fw-bold mb-1">
        C2 — Popularitas
    </h5>

    <p class="text-muted small mb-0">
        Menggunakan jumlah ulasan yang telah diinput pada C1.
        Sistem akan mengolahnya menggunakan rumus
        ln(1 + jumlah ulasan) ketika membentuk matriks keputusan.
    </p>
</div>

{{-- C3: AKSESIBILITAS --}}
<div class="dashboard-card mb-4">
    <h5 class="fw-bold mb-1">
        C3 — Aksesibilitas
    </h5>

    <p class="text-muted small mb-3">
        Jarak tempuh melalui jalan raya dari destinasi wisata
        menuju pusat ibu kota kecamatan (km).
    </p>

    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label fw-semibold">
                Jarak Tempuh (km) <span class="text-danger">*</span>
            </label>

            <input type="number"
                   name="jarak"
                   step="0.0001"
                   min="0.0001"
                   class="form-control @error('jarak') is-invalid @enderror"
                   value="{{ old('jarak', $nilaiC3->nilai_mentah ?? '') }}"
                   required>

            @error('jarak')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">
                Tahun Data <span class="text-danger">*</span>
            </label>

            <input type="number"
                   name="tahun_data"
                   min="2000"
                   max="2100"
                   class="form-control @error('tahun_data') is-invalid @enderror"
                   value="{{ old('tahun_data', $nilaiC3->tahun_data ?? date('Y')) }}"
                   required>

            @error('tahun_data')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-12">
            <label class="form-label fw-semibold">
                Sumber Data Jarak <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="sumber_data"
                   class="form-control @error('sumber_data') is-invalid @enderror"
                   value="{{ old('sumber_data', $nilaiC3->sumber ?? '') }}"
                   placeholder="Contoh: Pengukuran rute melalui Google Maps"
                   required>

            @error('sumber_data')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

    </div>
</div>

{{-- TOMBOL AKSI --}}
<div class="d-flex justify-content-end gap-2 mb-4">

    <a href="{{ route('penilaian.index') }}"
       class="btn btn-light border">
        Batal
    </a>

    <button type="submit"
            class="btn btn-primary"
            @if(($mode ?? 'create') === 'create' && $destinasis->isEmpty()) disabled @endif>

        <i class="bi bi-save me-1"></i>

        {{ ($mode ?? 'create') === 'edit'
            ? 'Simpan Perubahan'
            : 'Simpan Penilaian' }}

    </button>

</div>
