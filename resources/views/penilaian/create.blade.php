
@extends('layouts.app')

@section('title', 'Input Penilaian Destinasi')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('penilaian.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Penilaian Destinasi
        </a>

        <h4 class="fw-bold mt-3 mb-1">Input Penilaian Destinasi</h4>

        <p class="text-muted mb-0">
            Masukkan data C1, C2, dan C3 untuk destinasi wisata.
        </p>
    </div>

    <form action="{{ route('penilaian.store') }}" method="POST">
        @csrf

        @include('penilaian._form', [
            'mode' => 'create',
            'destinasi' => new \App\Models\Destinasi(),
            'destinasis' => $destinasis,
        ])
    </form>

</div>
@endsection
