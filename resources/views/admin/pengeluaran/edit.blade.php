@extends('layouts.app')

@section('title', 'Ubah Pengeluaran')

@section('content')
<div class="container-fluid" style="max-width: 820px;">

    <div class="mb-4">
        <a href="{{ route('admin.pengeluaran.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Daftar pengeluaran</a>
        <h4 class="fw-bold mt-2 mb-1">Ubah Pengeluaran</h4>
        <p class="text-muted mb-0">Setiap pengeluaran usaha dicatat per item beserta buktinya.</p>
    </div>

    @include('partials.alert')

    <form method="POST" action="{{ route('admin.pengeluaran.update', $pengeluaran) }}" enctype="multipart/form-data" class="card border-0 shadow-sm">
        @csrf
        @method('PUT')
        <div class="card-body p-4">
            @include('admin.pengeluaran._form')
            <button type="submit" class="btn btn-primary mt-4"><i class="bi bi-save me-1"></i>Simpan</button>
        </div>
    </form>
</div>
@endsection
