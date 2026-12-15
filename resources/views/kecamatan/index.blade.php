@extends('layouts.app')

@section('title', 'Data Kecamatan')

@section('content')
<div class="container-fluid">

    {{-- Header Halaman --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1">Data Kecamatan</h4>
            <p class="text-muted mb-0">
                Kelola data kecamatan di Kabupaten Toba.
            </p>
        </div>

        @admin
        <a href="{{ route('kecamatan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Kecamatan
        </a>
        @endadmin
    </div>

    {{-- Notifikasi Sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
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
                    <i class="bi bi-geo-alt-fill"></i>
                </div>

                <div>
                    <h3>{{ $kecamatans->total() }}</h3>
                    <p>Total Kecamatan</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Data Kecamatan --}}
    <div class="dashboard-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-list-ul text-primary me-2"></i>
                    Daftar Kecamatan
                </h5>

                <p class="text-muted small mb-0">
                    Data seluruh kecamatan di Kabupaten Toba.
                </p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle priority-table">

                <thead>
                    <tr>
                        <th width="10%">No.</th>
                        <th>Nama Kecamatan</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kecamatans as $index => $kecamatan)
                        <tr>
                            <td>
                                {{ $kecamatans->firstItem() + $index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $kecamatan->nama }}
                            </td>

                            <td class="text-center">

                                @admin
                                {{-- Tombol Edit --}}
                                <a href="{{ route('kecamatan.edit', $kecamatan->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Edit Kecamatan">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="{{ route('kecamatan.destroy', $kecamatan->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus kecamatan {{ $kecamatan->nama }}?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Hapus Kecamatan">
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
                            <td colspan="3" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>

                                <p class="text-muted mb-0">
                                    Belum ada data kecamatan.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Informasi dan Pagination --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

            <small class="text-muted">
                Menampilkan {{ $kecamatans->firstItem() ?? 0 }}
                sampai {{ $kecamatans->lastItem() ?? 0 }}
                dari {{ $kecamatans->total() }} data.
            </small>

            <div>
                {{ $kecamatans->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </div>

</div>
@endsection
