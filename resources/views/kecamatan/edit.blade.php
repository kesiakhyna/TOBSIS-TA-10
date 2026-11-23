
@extends('layouts.app')

@section('title', 'Edit Kecamatan')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <a href="{{ route('kecamatan.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Data Kecamatan
        </a>

        <h4 class="fw-bold mt-3 mb-1">Edit Kecamatan</h4>
        <p class="text-muted mb-0">
            Perbarui informasi kecamatan di Kabupaten Toba.
        </p>
    </div>

    {{-- Form --}}
    <div class="dashboard-card">
        <div class="mb-4">
            <h5 class="fw-bold mb-1">Formulir Edit Kecamatan</h5>
            <p class="text-muted small mb-0">
                Ubah nama kecamatan sesuai data terbaru.
            </p>
        </div>

        <form action="{{ route('kecamatan.update', $kecamatan->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="nama" class="form-label fw-semibold">
                    Nama Kecamatan
                    <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="nama"
                    id="nama"
                    class="form-control @error('nama') is-invalid @enderror"
                    value="{{ old('nama', $kecamatan->nama) }}"
                    placeholder="Masukkan nama kecamatan"
                    maxlength="60"
                    required
                >

                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="text-muted">
                    Pastikan nama kecamatan sudah benar.
                </small>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('kecamatan.index') }}"
                   class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan Perubahan
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
