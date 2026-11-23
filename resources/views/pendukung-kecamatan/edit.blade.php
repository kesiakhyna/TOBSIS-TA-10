
@extends('layouts.app')

@section('title', 'Edit Data Pendukung Kecamatan')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('pendukung-kecamatan.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Data Pendukung Kecamatan
        </a>

        <h4 class="fw-bold mt-3 mb-1">
            Edit Data Pendukung Kecamatan
        </h4>

        <p class="text-muted mb-0">
            Perbarui data C4 dan C5 untuk kecamatan.
        </p>
    </div>

    <form action="{{ route('pendukung-kecamatan.update', $pendukung_kecamatan->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        @include('pendukung-kecamatan._form', [
            'mode' => 'edit',
            'pendukung_kecamatan' => $pendukung_kecamatan,
        ])
    </form>

</div>
@endsection
