
@extends('layouts.app')

@section('title', 'Edit Destinasi')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('destinasi.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Data Destinasi
        </a>

        <h4 class="fw-bold mt-3 mb-1">Edit Destinasi Wisata</h4>
        <p class="text-muted mb-0">
            Perbarui informasi destinasi wisata.
        </p>
    </div>

    <div class="dashboard-card">
        <h5 class="fw-bold mb-1">Formulir Edit Destinasi</h5>
        <p class="text-muted small mb-4">
            Perbarui data destinasi sesuai informasi terbaru.
        </p>

        <form action="{{ route('destinasi.update', $destinasi->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            @include('destinasi._form')

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('destinasi.index') }}"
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
