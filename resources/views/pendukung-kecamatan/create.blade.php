
@extends('layouts.app')

@section('title', 'Input Data Pendukung Kecamatan')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('pendukung-kecamatan.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Data Pendukung Kecamatan
        </a>

        <h4 class="fw-bold mt-3 mb-1">
            Input Data Pendukung Kecamatan
        </h4>

        <p class="text-muted mb-0">
            Masukkan jumlah kamar dan rumah makan untuk satu kecamatan.
        </p>
    </div>

    <form action="{{ route('pendukung-kecamatan.store') }}" method="POST">
        @csrf

        @include('pendukung-kecamatan._form', [
            'mode' => 'create',
            'pendukung_kecamatan' => new \App\Models\DataPendukungKecamatan(),
            'kecamatans' => $kecamatans,
        ])
    </form>

</div>
@endsection
