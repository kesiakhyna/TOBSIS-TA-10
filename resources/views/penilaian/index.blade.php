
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

        <a href="{{ route('penilaian.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Input Penilaian
        </a>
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

        <div class="table-responsive">
            <table class="table align-middle priority-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Destinasi</th>
                        <th>Kecamatan</th>
                        <th class="text-center">C1</th>
                        <th class="text-center">C2</th>
                        <th class="text-center">C3</th>
                        <th class="text-center">C4</th>
                        <th class="text-center">C5</th>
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

                            <td class="fw-semibold">
                                {{ $destinasi->nama }}
                            </td>

                            <td>
                                {{ $destinasi->kecamatan->nama ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $destinasi->data->rating ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $destinasi->data->jumlah_ulasan ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $c3->nilai_mentah ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $pendukung->jumlah_kamar ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $pendukung->jumlah_rumah_makan ?? '-' }}
                            </td>

                            <td>
                                @if($lengkap)
                                    <span class="badge bg-success-subtle text-success">
                                        Lengkap
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis">
                                        Belum lengkap
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <a href="{{ route('penilaian.edit', $destinasi->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Input / Edit Penilaian">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                <p class="text-muted mb-0">
                                    Belum ada destinasi wisata.
                                </p>
                                <small class="text-muted">
                                    Tambahkan destinasi terlebih dahulu.
                                </small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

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
