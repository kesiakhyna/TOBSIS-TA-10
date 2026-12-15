@extends('layouts.app')

@section('title', 'Perhitungan TOPSIS')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Perhitungan TOPSIS</h4>
            <p class="text-muted mb-0">
                Perhitungan perangkingan destinasi wisata menggunakan metode TOPSIS.
            </p>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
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

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI SESI --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-info-circle me-2 text-primary"></i>
                Informasi Sesi
            </h6>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <small class="text-muted d-block">Nama Sesi</small>
                    <strong>{{ $sesi->nama }}</strong>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Jumlah Alternatif</small>
                    <strong>{{ $matriks->pluck('destinasi_id')->unique()->count() }} Destinasi</strong>
                </div>

                <div class="col-md-4">
                    <small class="text-muted d-block">Jumlah Kriteria</small>
                    <strong>{{ $kriterias->count() }} Kriteria</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- STATUS AHP --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h6 class="fw-bold mb-1">Status Bobot AHP</h6>
                    <p class="text-muted small mb-0">
                        Bobot kriteria yang digunakan dalam perhitungan TOPSIS.
                    </p>
                </div>

                @if($konsistensi && $konsistensi->konsisten && (float) $konsistensi->cr <= 0.10)
                    <span class="badge bg-success">AHP Konsisten</span>
                @else
                    <span class="badge bg-danger">AHP Belum Konsisten</span>
                @endif
            </div>

            @if($konsistensi)
                <div class="row g-3 mt-2">
                    <div class="col-md-4">
                        <small class="text-muted d-block">Lambda Max</small>
                        <strong>{{ rtrim(rtrim(number_format((float) $konsistensi->lambda_max, 4, '.', ''), '0'), '.') }}</strong>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted d-block">Consistency Index (CI)</small>
                        <strong>{{ rtrim(rtrim(number_format((float) $konsistensi->ci, 4, '.', ''), '0'), '.') }}</strong>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted d-block">Consistency Ratio (CR)</small>
                        <strong>{{ rtrim(rtrim(number_format((float) $konsistensi->cr, 4, '.', ''), '0'), '.') }}</strong>
                    </div>
                </div>
            @else
                <div class="alert alert-warning mt-3 mb-0">
                    Perhitungan AHP belum dilakukan untuk sesi ini.
                </div>
            @endif
        </div>
    </div>

    {{-- BOBOT KRITERIA --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-sliders me-2 text-primary"></i>
                Bobot Kriteria AHP
            </h6>
        </div>

        <div class="card-body">
            @if($bobotKriteria->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Kriteria</th>
                                <th>Jenis</th>
                                <th class="text-end">Bobot</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kriterias as $kriteria)
                                @php
                                    $dataBobot = $bobotKriteria->get($kriteria->id);
                                @endphp
                                <tr>
                                    <td>{{ $kriteria->kode }}</td>
                                    <td>{{ $kriteria->nama }}</td>
                                    <td>
                                        <span class="badge {{ $kriteria->jenis === 'benefit' ? 'bg-success' : 'bg-warning text-dark' }}">
                                            {{ ucfirst($kriteria->jenis) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        {{ $dataBobot ? rtrim(rtrim(number_format((float) $dataBobot->bobot, 4, '.', ''), '0'), '.') : '-' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-warning mb-0">
                    Bobot AHP belum tersedia.
                </div>
            @endif
        </div>
    </div>

    {{-- MATRIKS KEPUTUSAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-grid-3x3-gap me-2 text-primary"></i>
                Matriks Keputusan (Snapshot)
            </h6>
            <small class="text-muted">
                Nilai yang digunakan berasal dari snapshot sesi perhitungan.
            </small>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Destinasi</th>
                            @foreach($kriterias as $kriteria)
                                <th class="text-center">
                                    {{ $kriteria->kode }}
                                    <small class="d-block text-muted">{{ $kriteria->jenis }}</small>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $kelompokMatriks = $matriks->groupBy('destinasi_id');
                        @endphp

                        @foreach($kelompokMatriks as $baris)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $baris->first()->destinasi->nama ?? '-' }}
                                </td>

                                @foreach($kriterias as $kriteria)
                                    @php
                                        $nilai = $baris->firstWhere('kriteria_id', $kriteria->id);
                                    @endphp
                                    <td class="text-end">
                                        {{ $nilai ? rtrim(rtrim(number_format((float) $nilai->nilai_olah, 4, '.', ''), '0'), '.') : '-' }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- TOMBOL PERHITUNGAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h6 class="fw-bold mb-1">Proses Perhitungan TOPSIS</h6>
                <p class="text-muted small mb-0">
                    Sistem akan menghitung normalisasi, matriks terbobot, solusi ideal,
                    jarak solusi, dan nilai preferensi.
                </p>
            </div>

            {{-- [BARU - Minggu 14] tombol menyesuaikan hak akses dan langkah berikutnya --}}
            <div class="d-flex flex-wrap gap-2">
                @if($hasil->isNotEmpty())
                    <a href="{{ route('hasil-prioritas.show', $sesi->id) }}" class="btn btn-success">
                        <i class="bi bi-trophy me-1"></i>Lihat Hasil Prioritas
                    </a>
                @endif

                @if($bolehUbah)
                    <form action="{{ route('sesi-perhitungan.topsis.store', $sesi->id) }}"
                          method="POST"
                          onsubmit="return confirm('Apakah Anda yakin ingin melakukan perhitungan TOPSIS untuk sesi ini?')">
                        @csrf
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-calculator me-1"></i>
                            Hitung TOPSIS
                        </button>
                    </form>
                @else
                    <span class="text-muted small align-self-center">
                        <i class="bi bi-lock me-1"></i>Sesi ini hanya dapat dilihat.
                    </span>
                @endif
            </div>
        </div>
    </div>

    {{-- HASIL PERINGKAT --}}
    @if($hasil->isNotEmpty())
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-trophy me-2 text-warning"></i>
                    Hasil Perangkingan TOPSIS
                </h6>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center">Peringkat</th>
                                <th>Nama Destinasi</th>
                                <th class="text-end">D+</th>
                                <th class="text-end">D-</th>
                                <th class="text-end">Nilai Preferensi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($hasil as $item)
                                <tr>
                                    <td class="text-center">
                                        @if($item->peringkat == 1)
                                            <span class="badge bg-warning text-dark">1</span>
                                        @else
                                            <strong>{{ $item->peringkat }}</strong>
                                        @endif
                                    </td>

                                    <td>{{ $item->destinasi->nama ?? '-' }}</td>

                                    <td class="text-end">
                                        {{ rtrim(rtrim(number_format((float) $item->d_plus, 4, '.', ''), '0'), '.') }}
                                    </td>

                                    <td class="text-end">
                                        {{ rtrim(rtrim(number_format((float) $item->d_minus, 4, '.', ''), '0'), '.') }}
                                    </td>

                                    <td class="text-end fw-bold">
                                        {{ rtrim(rtrim(number_format((float) $item->nilai_preferensi, 4, '.', ''), '0'), '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            Belum ada hasil TOPSIS. Klik tombol Hitung TOPSIS untuk memulai perhitungan.
        </div>
    @endif

</div>
@endsection