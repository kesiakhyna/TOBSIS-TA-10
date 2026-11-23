
@extends('layouts.app')

@section('title', 'Edit Penilaian Destinasi')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('penilaian.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Penilaian Destinasi
        </a>

        <h4 class="fw-bold mt-3 mb-1">Edit Penilaian Destinasi</h4>

        <p class="text-muted mb-0">
            Perbarui data C1, C2, dan C3 destinasi wisata.
        </p>
    </div>

    <form action="{{ route('penilaian.update', $destinasi->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        @include('penilaian._form', [
            'mode' => 'edit',
            'destinasi' => $destinasi,
        ])
    </form>

</div>
@endsection
