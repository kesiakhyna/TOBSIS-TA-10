@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('content')
<div class="container-fluid" style="max-width: 820px;">

    <div class="mb-4">
        <a href="{{ route('admin.pelanggan.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Data pelanggan</a>
        <h4 class="fw-bold mt-2 mb-1">Tambah Pelanggan</h4>
        <p class="text-muted mb-0">
            Untuk pelanggan yang membeli lewat WhatsApp/Instagram. Pelanggan lain bisa mendaftar sendiri di halaman Daftar.
        </p>
    </div>

    @include('partials.alert')

    <form method="POST" action="{{ route('admin.pelanggan.store') }}" class="card border-0 shadow-sm">
        @csrf
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold" for="kode_pelanggan">Kode pelanggan</label>
                    <input type="text" name="kode_pelanggan" id="kode_pelanggan" value="{{ old('kode_pelanggan', $kodeBerikutnya) }}"
                           class="form-control @error('kode_pelanggan') is-invalid @enderror" required>
                    <div class="form-text">Samakan dengan catatan penjualan (mis. TBS-001).</div>
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-semibold" for="nama">Nama lengkap</label>
                    <input type="text" name="nama" id="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold" for="instansi">Instansi / lembaga</label>
                    <input type="text" name="instansi" id="instansi" value="{{ old('instansi') }}" class="form-control @error('instansi') is-invalid @enderror" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold" for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold" for="no_hp">Nomor WhatsApp</label>
                    <input type="tel" name="no_hp" id="no_hp" value="{{ old('no_hp') }}" class="form-control @error('no_hp') is-invalid @enderror" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold" for="password">Password awal</label>
                    <input type="text" name="password" id="password" class="form-control @error('password') is-invalid @enderror"
                           placeholder="Kosongkan untuk dibuat otomatis">
                    <div class="form-text">Password ditampilkan sekali setelah disimpan untuk dikirim ke pelanggan.</div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-4"><i class="bi bi-save me-1"></i>Simpan pelanggan</button>
        </div>
    </form>
</div>
@endsection
