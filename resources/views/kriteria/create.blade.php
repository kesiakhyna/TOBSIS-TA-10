
@extends('layouts.app')

@section('title', 'Tambah Kriteria')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('kriteria.index') }}" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Data Kriteria
        </a>
        <h4 class="fw-bold mt-3 mb-1">Tambah Kriteria</h4>
        <p class="text-muted mb-0">Masukkan definisi kriteria baru.</p>
    </div>

    <form action="{{ route('kriteria.store') }}" method="POST">
        @csrf
        @include('kriteria._form')
    </form>
</div>
@endsection
