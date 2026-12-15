@extends('layouts.app')

@section('title', 'Data Kriteria')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Kriteria</h4>
            <p class="text-muted mb-0">Kelola lima kriteria penilaian sistem pendukung keputusan.</p>
        </div>

        @admin
        <a href="{{ route('kriteria.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kriteria
        </a>
        @endadmin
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

    {{-- [BARU - Iterasi Minggu 13] Panduan membaca tabel kriteria --}}
    <div class="alert alert-info border-0 shadow-sm mb-4">
        <div class="d-flex justify-content-between align-items-center">
            <div class="fw-semibold">
                <i class="bi bi-info-circle me-2"></i>Cara membaca tabel kriteria
            </div>
            <button class="btn btn-sm btn-link text-decoration-none p-0"
                    type="button" data-bs-toggle="collapse" data-bs-target="#panduanKriteria"
                    aria-expanded="true" aria-controls="panduanKriteria">
                Tampilkan / sembunyikan
            </button>
        </div>

        <div class="collapse show mt-3" id="panduanKriteria">
            <div class="row g-3 small">
                <div class="col-md-4">
                    <div class="fw-semibold mb-1">Indikator &amp; Satuan</div>
                    Data yang diukur untuk setiap kecamatan/objek wisata, beserta satuannya
                    (misalnya jumlah pengunjung per tahun).
                </div>
                <div class="col-md-4">
                    <div class="fw-semibold mb-1">Jenis</div>
                    <span class="badge bg-success-subtle text-success">Benefit</span>
                    makin tinggi nilainya, makin baik (contoh: jumlah pengunjung).<br>
                    <span class="badge bg-warning-subtle text-warning-emphasis mt-1">Cost</span>
                    makin rendah nilainya, makin baik (contoh: jarak tempuh, biaya).
                </div>
                <div class="col-md-4">
                    <div class="fw-semibold mb-1">Transformasi</div>
                    <b>Logaritma:</b> meredam angka yang terlalu besar agar tidak mendominasi.<br>
                    <b>Rating Terbobot:</b> data kualitatif diubah menjadi skor.<br>
                    <b>Tanpa Transformasi:</b> nilai dipakai apa adanya.
                </div>
            </div>
            <div class="small mt-3">
                <i class="bi bi-chat-dots me-1"></i>
                Kriteria belum sesuai kebutuhan instansi/destinasi Anda? Hubungi tim TOBSIS di
                WhatsApp <b>0877-9469-2821</b> untuk penyesuaian kriteria dan wilayah.
            </div>
        </div>
    </div>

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
                        {{-- [BARU] tooltip penjelasan --}}
                        <th>
                            Jenis
                            <i class="bi bi-info-circle text-muted ms-1" data-bs-toggle="tooltip"
                               title="Benefit = makin tinggi makin baik. Cost = makin rendah makin baik."></i>
                        </th>
                        <th>
                            Transformasi
                            <i class="bi bi-info-circle text-muted ms-1" data-bs-toggle="tooltip"
                               title="Cara data diolah sebelum dihitung: Logaritma, Rating Terbobot, atau apa adanya."></i>
                        </th>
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
                                {{-- [BARU] badge + keterangan singkat --}}
                                @if($kriteria->jenis === 'benefit')
                                    <span class="badge bg-success-subtle text-success">Benefit</span>
                                    <div class="text-muted small">Makin tinggi makin baik</div>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis">Cost</span>
                                    <div class="text-muted small">Makin rendah makin baik</div>
                                @endif
                            </td>
                            <td>
                                @switch($kriteria->transformasi)
                                    @case('log')
                                        Logaritma
                                        <div class="text-muted small">Meredam angka yang sangat besar</div>
                                        @break
                                    @case('rating_terbobot')
                                        Rating Terbobot
                                        <div class="text-muted small">Data kualitatif diubah jadi skor</div>
                                        @break
                                    @default
                                        Tanpa Transformasi
                                        <div class="text-muted small">Nilai dipakai apa adanya</div>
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
                                @admin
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
                                @else
                                    <span class="text-muted small">Dikelola tim</span>
                                @endadmin
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                {{-- [BARU] pesan kosong yang mengarahkan langkah berikutnya --}}
                                <i class="bi bi-list-check fs-3 d-block mb-2"></i>
                                Belum ada data kriteria.<br>
                                @admin
                                <a href="{{ route('kriteria.create') }}" class="btn btn-sm btn-primary mt-2">
                                    <i class="bi bi-plus-lg me-1"></i> Tambah kriteria pertama
                                </a>
                                @endadmin
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- [BARU] aktifkan tooltip Bootstrap --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.bootstrap) {
            document.querySelectorAll('[data-bs-toggle="tooltip"]')
                .forEach(function (el) { new bootstrap.Tooltip(el); });
        }
    });
</script>
@endsection