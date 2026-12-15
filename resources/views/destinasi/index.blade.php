
@extends('layouts.app')

@section('title', 'Data Destinasi Wisata')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1">Data Destinasi Wisata</h4>
            <p class="text-muted mb-0">
                Kelola data destinasi wisata di Kabupaten Toba.
            </p>
        </div>

        @admin
        <div class="d-flex gap-2">
        <a href="{{ route('admin.impor.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-file-earmark-arrow-up me-1"></i>
            Impor dari Excel
        </a>
        <a href="{{ route('destinasi.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Destinasi
        </a>
        </div>
        @endadmin
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Statistik --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="bi bi-map-fill"></i>
                </div>
                <div>
                    <h3>{{ $destinasis->total() }}</h3>
                    <p>Total Destinasi</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <div class="dashboard-card">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-list-ul text-primary me-2"></i>
                Daftar Destinasi Wisata
            </h5>
            <p class="text-muted small mb-0">
                Informasi destinasi wisata berdasarkan kecamatan.
            </p>
        </div>

                {{-- FITUR SEARCH --}}
        <div class="row mb-3">
            <div class="col-md-6">
                <form action="{{ route('destinasi.index') }}" method="GET" class="d-flex gap-2">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari destinasi, desa, atau kecamatan..." value="{{ request('search') }}">
                    </div>
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('destinasi.index') }}" class="btn btn-light border" title="Reset Pencarian"><i class="bi bi-x-lg"></i></a>
                    @endif
                </form>
            </div>
        </div>
        {{-- BATAS SEARCH --}}

        <div class="table-responsive">
            <table class="table align-middle priority-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Destinasi</th>
                        <th>Desa</th>
                        <th>Kecamatan</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($destinasis as $index => $destinasi)
                        <tr>
                            <td>
                                {{ $destinasis->firstItem() + $index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $destinasi->nama }}
                            </td>

                            <td>{{ $destinasi->desa }}</td>

                            <td>
                                {{ $destinasi->kecamatan->nama ?? '-' }}
                            </td>

                            <td>
                                @php
                                    $kategoriLabel = [
                                        'alam' => 'Alam',
                                        'budaya' => 'Budaya',
                                        'buatan' => 'Buatan',
                                    ];
                                @endphp

                                <span class="badge bg-info-subtle text-info-emphasis">
                                    {{ $kategoriLabel[$destinasi->kategori] ?? $destinasi->kategori }}
                                </span>
                            </td>

                            <td>
                                @if($destinasi->aktif)
                                    <span class="badge bg-success-subtle text-success">
                                        Aktif
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">
                                        Tidak Aktif
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                @admin
                                <a href="{{ route('destinasi.edit', $destinasi->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('destinasi.destroy', $destinasi->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus destinasi {{ $destinasi->nama }}?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @else
                                    <span class="text-muted small">Dikelola tim</span>
                                @endadmin
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                <p class="text-muted mb-0">
                                    Belum ada data destinasi wisata.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
            <small class="text-muted">
                Menampilkan {{ $destinasis->firstItem() ?? 0 }}
                sampai {{ $destinasis->lastItem() ?? 0 }}
                dari {{ $destinasis->total() }} data.
            </small>

            {{ $destinasis->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>
@endsection
