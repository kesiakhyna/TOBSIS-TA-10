
@extends('layouts.app')

@section('title', 'Data Kriteria')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Kriteria</h4>
            <p class="text-muted mb-0">Kelola lima kriteria penilaian sistem pendukung keputusan.</p>
        </div>

        <a href="{{ route('kriteria.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kriteria
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <div class="dashboard-card">
        <div class="mb-3">
            <h5 class="fw-bold mb-1">Daftar Kriteria SPK</h5>
            <p class="text-muted small mb-0">
                Kriteria yang aktif akan digunakan dalam proses perhitungan AHP-TOPSIS.
            </p>
        </div>

        <div class="table-responsive">
            <table class="table align-middle priority-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Indikator</th>
                        <th>Satuan</th>
                        <th>Jenis</th>
                        <th>Transformasi</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kriterias as $index => $kriteria)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="fw-bold">{{ $kriteria->kode }}</span></td>
                            <td class="fw-semibold">{{ $kriteria->nama }}</td>
                            <td>{{ $kriteria->indikator }}</td>
                            <td>{{ $kriteria->satuan ?: '-' }}</td>
                            <td>
                                {{ $kriteria->jenis === 'benefit' ? 'Benefit' : 'Cost' }}
                            </td>
                            <td>
                                @switch($kriteria->transformasi)
                                    @case('log')
                                        Logaritma
                                        @break
                                    @case('rating_terbobot')
                                        Rating Terbobot
                                        @break
                                    @default
                                        Tanpa Transformasi
                                @endswitch
                            </td>
                            <td>
                                @if($kriteria->aktif)
                                    <span class="badge bg-success-subtle text-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('kriteria.edit', $kriteria->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('kriteria.toggle-status', $kriteria->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin mengubah status kriteria ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm {{ $kriteria->aktif ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                                title="{{ $kriteria->aktif ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="bi {{ $kriteria->aktif ? 'bi-toggle-on' : 'bi-toggle-off' }}"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                Belum ada data kriteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
