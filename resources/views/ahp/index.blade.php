@extends('layouts.app')

@section('title', 'Perhitungan AHP')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Perhitungan AHP</h4>
            <p class="text-muted mb-0">
                Perbandingan berpasangan dan perhitungan bobot kriteria.
            </p>
        </div>

        <a href="{{ route('sesi-perhitungan.show', $sesi->id) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Sesi
        </a>
    </div>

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
            <strong>Periksa kembali input berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI SESI --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="fw-bold mb-3">Informasi Sesi</h6>

            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-muted">Nama Sesi</small>
                    <div class="fw-semibold">{{ $sesi->nama }}</div>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Ambang Ulasan</small>
                    <div class="fw-semibold">{{ $sesi->ambang_ulasan }}</div>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Rata-rata Rating</small>
                    <div class="fw-semibold">
                        {{ number_format((float) $sesi->rata_rata_rating, 3, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PETUNJUK --}}
    <div class="alert alert-info border-0 mb-4">
        <h6 class="fw-bold">
            <i class="bi bi-info-circle me-1"></i>
            Petunjuk Pengisian
        </h6>

        Isi perbandingan berdasarkan penilaian pakar menggunakan skala Saaty.
        Nilai yang dipilih menunjukkan tingkat kepentingan kriteria pertama
        dibandingkan kriteria kedua. Jika kriteria kedua lebih penting,
        pilih nilai pecahan seperti 1/3 atau 1/5.

        <hr>

        <div class="row g-2">
            <div class="col-md-4">1 = Sama penting</div>
            <div class="col-md-4">3 = Sedikit lebih penting</div>
            <div class="col-md-4">5 = Lebih penting</div>
            <div class="col-md-4">7 = Sangat lebih penting</div>
            <div class="col-md-4">9 = Mutlak lebih penting</div>
            <div class="col-md-4">2, 4, 6, 8 = Nilai antara</div>
        </div>
    </div>

    {{-- FORM PERBANDINGAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Matriks Perbandingan Berpasangan</h6>
        </div>

        <div class="card-body">

            <form action="{{ route('sesi-perhitungan.ahp.store', $sesi->id) }}"
                  method="POST">

                @csrf

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Nama Pakar / Penilai
                    </label>

                    <input type="text"
                           name="penilai"
                           class="form-control"
                           value="{{ old('penilai', 'Pakar 1') }}"
                           placeholder="Contoh: Pakar 1"
                           maxlength="100"
                           required>
                </div>

                @php
                    $opsiSaaty = [
                        '0.111111' => '1/9 - Kriteria kedua mutlak lebih penting',
                        '0.125000' => '1/8',
                        '0.142857' => '1/7 - Kriteria kedua sangat lebih penting',
                        '0.166667' => '1/6',
                        '0.200000' => '1/5 - Kriteria kedua lebih penting',
                        '0.250000' => '1/4',
                        '0.333333' => '1/3 - Kriteria kedua sedikit lebih penting',
                        '0.500000' => '1/2',
                        '1.000000' => '1 - Sama penting',
                        '2.000000' => '2',
                        '3.000000' => '3 - Kriteria pertama sedikit lebih penting',
                        '4.000000' => '4',
                        '5.000000' => '5 - Kriteria pertama lebih penting',
                        '6.000000' => '6',
                        '7.000000' => '7 - Kriteria pertama sangat lebih penting',
                        '8.000000' => '8',
                        '9.000000' => '9 - Kriteria pertama mutlak lebih penting',
                    ];
                @endphp

                <div class="row g-3">
                    @foreach($pairs as $pair)
                        @php
                            $dataLama = $perbandingan->get($pair['key']);
                            $nilaiLama = $dataLama->nilai ?? '1.000000';
                            $namaInput = 'nilai.' . $pair['key'];
                            $nilaiTerpilih = old($namaInput, $nilaiLama);
                        @endphp

                        <div class="col-12">
                            <div class="border rounded-3 p-3">
                                <div class="row align-items-center g-3">

                                    <div class="col-md-5">
                                        <div class="fw-semibold">
                                            {{ $pair['kriteria_i']->kode }}
                                            - {{ $pair['kriteria_i']->nama }}
                                        </div>
                                        <small class="text-muted">
                                            Kriteria pertama
                                        </small>
                                    </div>

                                    <div class="col-md-2 text-center">
                                        <span class="badge bg-light text-dark border">
                                            dibandingkan
                                        </span>
                                    </div>

                                    <div class="col-md-5">
                                        <div class="fw-semibold">
                                            {{ $pair['kriteria_j']->kode }}
                                            - {{ $pair['kriteria_j']->nama }}
                                        </div>
                                        <small class="text-muted">
                                            Kriteria kedua
                                        </small>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label small fw-semibold">
                                            Tingkat kepentingan
                                        </label>

                                        <select name="nilai[{{ $pair['key'] }}]"
                                                class="form-select"
                                                required>
                                            @foreach($opsiSaaty as $nilai => $label)
                                                <option value="{{ $nilai }}"
                                                    {{ (string) $nilaiTerpilih === (string) $nilai ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-end align-items-center gap-2 mt-4">
                    {{-- [BARU - Minggu 14] hanya pemilik sesi / admin yang boleh menghitung ulang --}}
                    @if($bolehUbah)
                        @if($konsistensi && $konsistensi->konsisten)
                            <a href="{{ route('sesi-perhitungan.topsis', $sesi->id) }}" class="btn btn-outline-success">
                                Lanjut ke TOPSIS <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        @endif
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-calculator me-1"></i>
                            Hitung AHP
                        </button>
                    @else
                        <span class="text-muted small">
                            <i class="bi bi-lock me-1"></i>Sesi ini milik pengguna lain dan hanya dapat dilihat.
                        </span>
                    @endif
                </div>

            </form>
        </div>
    </div>

    {{-- HASIL BOBOT --}}
    @if($hasilBobot->isNotEmpty())
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Hasil Bobot Prioritas Kriteria</h6>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th width="70">No.</th>
                                <th>Kode</th>
                                <th>Nama Kriteria</th>
                                <th width="180" class="text-end">Bobot Prioritas</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($hasilBobot as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <span class="badge bg-primary">
                                            {{ $item->kode }}
                                        </span>
                                    </td>
                                    <td>{{ $item->nama }}</td>
                                    <td class="text-end fw-semibold">
                                        {{ number_format((float) $item->bobot, 6, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3">Total Bobot</th>
                                <th class="text-end">
                                    {{ number_format($hasilBobot->sum('bobot'), 6, ',', '.') }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    @endif

    {{-- UJI KONSISTENSI --}}
    @if($konsistensi)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Pengujian Konsistensi AHP</h6>
            </div>

            <div class="card-body">

                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100">
                            <small class="text-muted">Lambda Max</small>
                            <h5 class="fw-bold mt-2 mb-0">
                                {{ number_format((float) $konsistensi->lambda_max, 6, ',', '.') }}
                            </h5>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100">
                            <small class="text-muted">Consistency Index (CI)</small>
                            <h5 class="fw-bold mt-2 mb-0">
                                {{ number_format((float) $konsistensi->ci, 6, ',', '.') }}
                            </h5>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100">
                            <small class="text-muted">Consistency Ratio (CR)</small>
                            <h5 class="fw-bold mt-2 mb-0">
                                {{ number_format((float) $konsistensi->cr, 6, ',', '.') }}
                            </h5>
                        </div>
                    </div>
                </div>

                @if($konsistensi->konsisten)
                    <div class="alert alert-success mb-0">
                        <strong>Penilaian Konsisten.</strong>
                        Nilai CR tidak lebih dari 0,10. Bobot dapat digunakan
                        pada tahap perhitungan TOPSIS.
                    </div>
                @else
                    <div class="alert alert-danger mb-0">
                        <strong>Penilaian Belum Konsisten.</strong>
                        Nilai CR lebih dari 0,10. Silakan evaluasi kembali
                        perbandingan berpasangan dengan pakar.
                    </div>
                @endif

            </div>
        </div>
    @endif

</div>
@endsection
