@extends('layouts.app')

@section('title', 'Penilaian Destinasi')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Penilaian Destinasi Wisata</h4>
            <p class="text-muted mb-0">
                Kelola data penilaian C1, C2, dan C3 untuk setiap destinasi.
            </p>
        </div>

        @admin
        <div class="d-flex gap-2">
        <a href="{{ route('admin.impor.index') }}" class="btn btn-outline-primary">
            <i class="bi bi-file-earmark-arrow-up me-1"></i>
            Impor dari Excel
        </a>
        <a href="{{ route('penilaian.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Input Penilaian
        </a>
        </div>
        @endadmin
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="bi bi-clipboard-data-fill"></i>
                </div>
                <div>
                    <h3>{{ $destinasis->total() }}</h3>
                    <p>Total Destinasi</p>
                </div>
            </div>
        </div>
    </div>

    <div class="dashboard-card">
        <div class="mb-4">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-list-check text-primary me-2"></i>
                Daftar Penilaian
            </h5>
            <p class="text-muted small mb-0">
                C1 sampai C3 berasal dari destinasi, sedangkan C4 dan C5 berasal dari kecamatan.
            </p>
        </div>

        {{-- FITUR SEARCH MULAI DI SINI --}}
        <div class="row mb-3">
            <div class="col-md-5">
                <form action="{{ route('penilaian.index') }}" method="GET" class="d-flex gap-2">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                        <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama destinasi atau kecamatan..." value="{{ request('search') }}">
                    </div>
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('penilaian.index') }}" class="btn btn-light border" title="Reset Pencarian"><i class="bi bi-x-lg"></i></a>
                    @endif
                </form>
            </div>
        </div>
        {{-- FITUR SEARCH SELESAI --}}

        <div class="table-responsive">
            <table class="table align-middle priority-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Destinasi</th>
                        <th>Kecamatan</th>
                        
                        {{-- HEADER TABEL DENGAN TOOLTIP --}}
                        <th class="text-center">
                            C1 
                            <i class="bi bi-info-circle-fill text-primary ms-1" style="cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="Kualitas Daya Tarik"></i>
                        </th>
                        <th class="text-center">
                            C2 
                            <i class="bi bi-info-circle-fill text-primary ms-1" style="cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="Popularitas (Jumlah Ulasan)"></i>
                        </th>
                        <th class="text-center">
                            C3 
                            <i class="bi bi-info-circle-fill text-primary ms-1" style="cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="Aksesibilitas (Jarak Tempuh)"></i>
                        </th>
                        <th class="text-center">
                            C4 
                            <i class="bi bi-info-circle-fill text-primary ms-1" style="cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="Dukungan Akomodasi (Jumlah Kamar)"></i>
                        </th>
                        <th class="text-center">
                            C5 
                            <i class="bi bi-info-circle-fill text-primary ms-1" style="cursor: pointer;" data-bs-toggle="tooltip" data-bs-placement="top" title="Sarana Ekonomi (Rumah Makan)"></i>
                        </th>

                        <th>Status Data</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($destinasis as $index => $destinasi)
                        @php
                            $c3 = $destinasi->nilaiKriteria
                                ->first(fn($n) => $n->kriteria?->kode === 'C3');

                            $pendukung = $destinasi->kecamatan?->dataPendukung;

                            $dataDestinasiLengkap =
                                $destinasi->data &&
                                $destinasi->data->rating !== null &&
                                $destinasi->data->jumlah_ulasan !== null;

                            $dataJarakLengkap = $c3 && $c3->nilai_mentah !== null;

                            $dataKecamatanLengkap =
                                $pendukung &&
                                $pendukung->jumlah_kamar !== null &&
                                $pendukung->jumlah_rumah_makan !== null;

                            $lengkap =
                                $dataDestinasiLengkap &&
                                $dataJarakLengkap &&
                                $dataKecamatanLengkap;
                        @endphp

                        <tr>
                            <td>{{ $destinasis->firstItem() + $index }}</td>
                            <td class="fw-semibold">{{ $destinasi->nama }}</td>
                            <td>{{ $destinasi->kecamatan->nama ?? '-' }}</td>
                            <td class="text-center">{{ $destinasi->data->rating ?? '-' }}</td>
                            <td class="text-center">{{ $destinasi->data->jumlah_ulasan ?? '-' }}</td>
                            <td class="text-center">{{ $c3->nilai_mentah ?? '-' }}</td>
                            <td class="text-center">{{ $pendukung->jumlah_kamar ?? '-' }}</td>
                            <td class="text-center">{{ $pendukung->jumlah_rumah_makan ?? '-' }}</td>
                            <td>
                                @if($lengkap)
                                    <span class="badge bg-success-subtle text-success">Lengkap</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis">Belum lengkap</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @admin
                                <a href="{{ route('penilaian.edit', $destinasi->id) }}" class="btn btn-sm btn-outline-primary" title="Input / Edit Penilaian">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                @else
                                    <span class="text-muted small">Dikelola tim</span>
                                @endadmin
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                <p class="text-muted mb-0">Data tidak ditemukan.</p>
                                <small class="text-muted">Coba gunakan kata kunci pencarian lain.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION DENGAN MEMPERTAHANKAN SEARCH --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
            <small class="text-muted">
                Menampilkan {{ $destinasis->firstItem() ?? 0 }} sampai {{ $destinasis->lastItem() ?? 0 }} dari {{ $destinasis->total() }} data.
            </small>
            {{ $destinasis->appends(['search' => request('search')])->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection