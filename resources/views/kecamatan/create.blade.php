
@extends('layouts.app')

@section('title', 'Tambah Kecamatan')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="mb-4">
        <a href="{{ route('kecamatan.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Data Kecamatan
        </a>

        <h4 class="fw-bold mt-3 mb-1">Tambah Kecamatan</h4>
        <p class="text-muted mb-0">
            Tambahkan data kecamatan di Kabupaten Toba.
        </p>
    </div>

    {{-- Form --}}
    <div class="dashboard-card">
        <div class="mb-4">
            <h5 class="fw-bold mb-1">Formulir Kecamatan</h5>
            <p class="text-muted small mb-0">
                Lengkapi informasi kecamatan berikut.
            </p>
        </div>

        <form action="{{ route('kecamatan.store') }}" method="POST">
            @csrf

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
                    value="{{ old('nama') }}"
                    placeholder="Contoh: Balige"
                    maxlength="60"
                    required
                >

                @error('nama')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="text-muted">
                    Masukkan nama kecamatan di Kabupaten Toba.
                </small>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('kecamatan.index') }}"
                   class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan Kecamatan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
