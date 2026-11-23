@extends('layouts.app')

@section('title', 'Buat Sesi Perhitungan')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Buat Sesi Perhitungan</h4>
        <p class="text-muted mb-0">
            Buat sesi baru untuk membentuk snapshot matriks keputusan AHP-TOPSIS.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <div class="fw-bold mb-2">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Sesi belum dapat dibuat.
            </div>

            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="alert alert-info">
                <i class="bi bi-info-circle-fill me-2"></i>
                Sistem akan mengambil data dari seluruh destinasi wisata yang aktif.
                Snapshot akan menyimpan nilai C1 sampai C5 untuk setiap destinasi.
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="stat-card h-100">
                        <h4 class="fw-bold mb-1">{{ $jumlahDestinasi }}</h4>
                        <small class="text-muted">Destinasi Wisata Aktif</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="stat-card h-100">
                        <h4 class="fw-bold mb-1">5</h4>
                        <small class="text-muted">Kriteria yang Digunakan (C1–C5)</small>
                    </div>
                </div>
            </div>

            <form action="{{ route('sesi-perhitungan.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="nama" class="form-label fw-semibold">
                        Nama Sesi <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="nama"
                           id="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama') }}"
                           maxlength="100"
                           placeholder="Contoh: Perhitungan Prioritas Wisata Tahun 2026"
                           required>

                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="catatan" class="form-label fw-semibold">
                        Catatan Sesi
                    </label>

                    <textarea name="catatan"
                              id="catatan"
                              rows="3"
                              class="form-control"
                              placeholder="Tambahkan keterangan mengenai sesi perhitungan ini...">{{ old('catatan') }}</textarea>
                </div>

                <div class="mb-4">
                    <label for="ambang_ulasan" class="form-label fw-semibold">
                        Ambang Ulasan (m) <span class="text-danger">*</span>
                    </label>

                    <input type="number"
                           name="ambang_ulasan"
                           id="ambang_ulasan"
                           class="form-control @error('ambang_ulasan') is-invalid @enderror"
                           value="{{ old('ambang_ulasan', 76) }}"
                           min="1"
                           required>

                    @error('ambang_ulasan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Nilai default 76. Digunakan dalam perhitungan Weighted Rating C1.
                        Nilai ini dapat disesuaikan untuk setiap sesi.
                    </small>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('sesi-perhitungan.index') }}"
                       class="btn btn-light border">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-calculator me-1"></i>
                        Buat Sesi dan Snapshot
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
