
@extends('layouts.app')

@section('title', 'Data Pendukung Kecamatan')

@section('content')
<div class="container-fluid">

    {{-- HEADER HALAMAN --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Pendukung Kecamatan</h4>
            <p class="text-muted mb-0">
                Kelola jumlah kamar dan rumah makan pada setiap kecamatan.
            </p>
        </div>

        {{-- TOMBOL INPUT --}}
        @admin
        @if($jumlahBelumDiinput > 0)
            <a href="{{ route('pendukung-kecamatan.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Input Data Kecamatan
            </a>
        @else
            <button type="button" class="btn btn-success" disabled>
                <i class="bi bi-check-circle me-1"></i>
                Seluruh Kecamatan Sudah Diinput
            </button>
        @endif
        @endadmin
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="bi bi-map-fill"></i>
                </div>
                <div>
                    <h3>{{ $kecamatans->total() }}</h3>
                    <p>Total Kecamatan</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div>
                    <h3>{{ $kecamatans->total() - $jumlahBelumDiinput }}</h3>
                    <p>Sudah Memiliki Data</p>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon orange">
                    <i class="bi bi-exclamation-circle-fill"></i>
                </div>
                <div>
                    <h3>{{ $jumlahBelumDiinput }}</h3>
                    <p>Belum Diinput</p>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL DATA --}}
    <div class="dashboard-card">

        <div class="mb-4">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-building text-primary me-2"></i>
                Daftar Data Pendukung
            </h5>

            <p class="text-muted small mb-0">
                Setiap kecamatan hanya memiliki satu data C4 dan C5.
            </p>
        </div>

        <div class="table-responsive">
            <table class="table align-middle priority-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kecamatan</th>
                        <th class="text-center">Jumlah Destinasi</th>
                        <th class="text-center">C4 — Kamar</th>
                        <th class="text-center">C5 — Rumah Makan</th>
                        <th class="text-center">Tahun Data</th>
                        <th>Sumber Data</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kecamatans as $index => $kecamatan)

                        @php
                            $data = $kecamatan->dataPendukung;
                        @endphp

                        <tr>
                            <td>
                                {{ $kecamatans->firstItem() + $index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $kecamatan->nama }}
                            </td>

                            <td class="text-center">
                                {{ $kecamatan->destinasi_count }}
                            </td>

                            <td class="text-center">
                                {{ $data?->jumlah_kamar ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $data?->jumlah_rumah_makan ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $data?->tahun_data ?? '-' }}
                            </td>

                            <td>
                                {{ $data?->sumber ?? '-' }}
                            </td>

                            <td>
                                @if($data)
                                    <span class="badge bg-success-subtle text-success">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis">
                                        Belum diinput
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                @admin
                                @if($data)

                                    <a href="{{ route('pendukung-kecamatan.edit', $data->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Edit Data">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                @else

                                    <a href="{{ route('pendukung-kecamatan.create', ['kecamatan_id' => $kecamatan->id]) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Input Data">
                                        <i class="bi bi-plus-lg"></i>
                                    </a>

                                @endif
                                @else
                                    <span class="text-muted small">Dikelola tim</span>
                                @endadmin
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                                <span class="text-muted">
                                    Belum ada data kecamatan.
                                </span>
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">

            <small class="text-muted">
                Menampilkan {{ $kecamatans->firstItem() ?? 0 }}
                sampai {{ $kecamatans->lastItem() ?? 0 }}
                dari {{ $kecamatans->total() }} data.
            </small>

            {{ $kecamatans->links('pagination::bootstrap-5') }}

        </div>

    </div>

</div>
@endsection
