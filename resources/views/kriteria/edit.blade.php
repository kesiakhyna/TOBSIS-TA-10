
@extends('layouts.app')

@section('title', 'Edit Kriteria')

@section('content')
<div class="container-fluid">
    <div class="mb-4">
        <a href="{{ route('kriteria.index') }}" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Data Kriteria
        </a>
        <h4 class="fw-bold mt-3 mb-1">Edit Kriteria</h4>
        <p class="text-muted mb-0">Perbarui definisi kriteria.</p>
    </div>

    <form action="{{ route('kriteria.update', $kriteria->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('kriteria._form')
    </form>
</div>
@endsection
