
@extends('layouts.app')

@section('title', 'Tambah Destinasi')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('destinasi.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Data Destinasi
        </a>

        <h4 class="fw-bold mt-3 mb-1">Tambah Destinasi Wisata</h4>
        <p class="text-muted mb-0">
            Masukkan informasi destinasi wisata di Kabupaten Toba.
        </p>
    </div>

    <div class="dashboard-card">
        <h5 class="fw-bold mb-1">Formulir Destinasi</h5>
        <p class="text-muted small mb-4">
            Kolom bertanda (*) wajib diisi.
        </p>

        <form action="{{ route('destinasi.store') }}" method="POST">
            @csrf

            @include('destinasi._form')

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('destinasi.index') }}"
                   class="btn btn-light border">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i>
                    Simpan Destinasi
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
