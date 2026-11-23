
@extends('layouts.app')

@section('title', 'Detail Sesi Perhitungan')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Detail Sesi Perhitungan</h4>
            <p class="text-muted mb-0">
                Matriks keputusan hasil snapshot data penilaian.
            </p>
        </div>

        <a href="{{ route('sesi-perhitungan.index') }}"
           class="btn btn-light border">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- INFORMASI SESI --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <h5 class="fw-bold mb-3">{{ $sesi->nama }}</h5>

            <div class="row g-3">

                <div class="col-md-3">
                    <small class="text-muted d-block">Ambang Ulasan</small>
                    <strong>{{ $sesi->ambang_ulasan }}</strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Rata-rata Rating</small>
                    <strong>
                        {{ number_format((float) $sesi->rata_rata_rating, 3, ',', '.') }}
                    </strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Jumlah Destinasi</small>
                    <strong>
                        {{ $matriks->count() }}
                    </strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block">Status</small>

                    @if($sesi->dipublikasikan)
                        <span class="badge bg-success">
                            Dipublikasikan
                        </span>
                    @else
                        <span class="badge bg-secondary">
                            Belum Dipublikasikan
                        </span>
                    @endif
                </div>

            </div>

            @if($sesi->catatan)
                <hr>

                <small class="text-muted d-block">Catatan</small>

                <p class="mb-0">
                    {{ $sesi->catatan }}
                </p>
            @endif

        </div>
    </div>

    {{-- MATRIKS KEPUTUSAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="mb-3">
                <h5 class="fw-bold mb-1">
                    Matriks Keputusan
                </h5>

                <p class="text-muted small mb-0">
                    Nilai olahan C1–C5 yang tersimpan pada sesi ini.
                </p>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th rowspan="2">No.</th>
                            <th rowspan="2">Destinasi Wisata</th>
                            <th colspan="5" class="text-center">
                                Nilai Olahan
                            </th>
                        </tr>

                        <tr>
                            <th>C1</th>
                            <th>C2</th>
                            <th>C3</th>
                            <th>C4</th>
                            <th>C5</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($matriks as $index => $baris)

                            @php
                                $nilai = $baris->keyBy(function ($item) {
                                    return $item->kriteria->kode;
                                });

                                $destinasi = $baris->first()->destinasi;
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $destinasi->nama }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $destinasi->kecamatan->nama ?? '-' }}
                                    </small>
                                </td>

                                @foreach(['C1', 'C2', 'C3', 'C4', 'C5'] as $kode)

                                    <td class="text-end">
                                        {{ isset($nilai[$kode])
                                            ? number_format(
                                                (float) $nilai[$kode]->nilai_olah,
                                                4,
                                                ',',
                                                '.'
                                            )
                                            : '-' }}
                                    </td>

                                @endforeach
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    Belum ada data matriks pada sesi ini.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- INFORMASI SNAPSHOT --}}
            <div class="alert alert-info mb-0 mt-3">
                <i class="bi bi-info-circle-fill me-2"></i>

                Data di halaman ini merupakan snapshot.
                Perubahan data penilaian utama tidak mengubah
                nilai matriks yang sudah tersimpan.
            </div>

        </div>
    </div>

</div>
@endsection
