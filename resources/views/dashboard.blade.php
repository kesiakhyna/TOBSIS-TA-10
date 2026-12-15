@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

@php
    // [BARU - Iterasi Minggu 13] Cari URL menu tanpa error walau nama route berbeda.
    // Fungsi mengambil nama route pertama yang terdaftar; jika tidak ada, pakai '#'.
    $menuUrl = function (array $names) {
        foreach ($names as $name) {
            if (\Illuminate\Support\Facades\Route::has($name)) {
                return route($name);
            }
        }
        return '#';
    };

    // [BARU - Minggu 14] Data master dikelola tim; pelanggan cukup memeriksa.
    $isAdmin = auth()->user()?->isAdmin();

    $langkah = [
        ['icon' => 'bi-geo-alt',      'judul' => 'Data Wilayah',
         'teks'  => $isAdmin ? 'Isi kecamatan dan destinasi wisata yang akan dinilai.'
                             : 'Periksa kecamatan dan destinasi wisata yang dinilai.',
         'url'   => $menuUrl(['kecamatan.index', 'destinasi.index', 'wilayah.index'])],
        ['icon' => 'bi-sliders',      'judul' => 'Data Kriteria',
         'teks'  => 'Periksa lima kriteria penilaian dan pastikan statusnya aktif.',
         'url'   => $menuUrl(['kriteria.index'])],
        ['icon' => 'bi-clipboard-data','judul' => 'Pengelolaan Penilaian',
         'teks'  => $isAdmin ? 'Masukkan nilai setiap destinasi untuk tiap kriteria.'
                             : 'Lihat nilai setiap destinasi untuk tiap kriteria.',
         'url'   => $menuUrl(['penilaian.index', 'nilai.index', 'alternatif.index'])],
        ['icon' => 'bi-folder2-open', 'judul' => 'Manajemen Sesi',
         'teks'  => 'Buat sesi perhitungan agar hasil tersimpan per periode.',
         'url'   => $menuUrl(['sesi-perhitungan.index', 'sesi.index', 'manajemen-sesi.index'])],
        ['icon' => 'bi-calculator',   'judul' => 'Perhitungan AHP & TOPSIS',
         'teks'  => 'Hitung bobot kriteria (AHP), lalu peringkat destinasi (TOPSIS).',
         'url'   => $menuUrl(['ahp.index', 'perhitungan-ahp.index', 'topsis.index'])],
        ['icon' => 'bi-trophy',       'judul' => 'Hasil Prioritas',
         'teks'  => 'Lihat urutan destinasi yang paling layak dikembangkan.',
         'url'   => $menuUrl(['hasil-prioritas.index', 'hasil.index', 'prioritas.index'])],
    ];
@endphp

{{-- BANNER --}}
<div class="dashboard-banner">
    <div class="banner-overlay"></div>

    <div class="banner-content">
        <h1>Toba Wisata Insight</h1>
        <p>Data untuk Prioritas, Wisata untuk Masa Depan</p>
    </div>
</div>

{{-- [BARU - Iterasi Minggu 13] PANDUAN "MULAI DI SINI" --}}
<div class="dashboard-card mt-3" id="panduanMulai" style="min-height: auto; height: auto;">
    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h5 class="mb-1">
                <i class="bi bi-signpost-split-fill text-primary me-2"></i>
                Mulai di sini: 6 langkah menentukan prioritas wisata
            </h5>
            <p class="text-muted small mb-0">
                Ikuti langkah berurutan. Klik kartu untuk langsung membuka menunya.
            </p>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary" id="tutupPanduan">
            <i class="bi bi-x-lg me-1"></i>Sembunyikan
        </button>
    </div>

    <div class="row g-3">
        @foreach($langkah as $i => $l)
            <div class="col-12 col-md-6 col-xl-2">
                <a href="{{ $l['url'] }}" class="text-decoration-none text-reset">
                    <div class="h-100 p-3 rounded-3 border bg-light position-relative">
                        <span class="badge rounded-pill bg-primary position-absolute top-0 start-0 m-2">
                            {{ $i + 1 }}
                        </span>
                        <div class="text-center mt-3">
                            <i class="bi {{ $l['icon'] }} fs-3 text-primary"></i>
                            <div class="fw-semibold small mt-2">{{ $l['judul'] }}</div>
                            <div class="text-muted small mt-1" style="font-size: .75rem;">{{ $l['teks'] }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="small text-muted mt-3">
        <i class="bi bi-whatsapp me-1"></i>
        Butuh bantuan? Hubungi tim TOBSIS di WhatsApp <b>{{ config('tobsis.whatsapp') }}</b>.
    </div>
</div>

{{-- [BARU] tombol untuk menampilkan lagi panduan yang disembunyikan --}}
<div class="text-end mt-2 d-none" id="bukaPanduanWrap">
    <button type="button" class="btn btn-sm btn-link text-decoration-none" id="bukaPanduan">
        <i class="bi bi-signpost-split me-1"></i>Tampilkan panduan penggunaan
    </button>
</div>

{{-- [BARU - Minggu 14] RINGKASAN USAHA (khusus admin) --}}
@if($ringkasanUsaha)
<div class="dashboard-card mt-3" style="min-height: auto; height: auto;">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h5 class="mb-0"><i class="bi bi-briefcase-fill text-primary me-2"></i>Ringkasan Usaha</h5>
        <a href="{{ route('admin.laporan.penjualan') }}" class="btn btn-sm btn-outline-primary">Laporan penjualan</a>
    </div>
    <div class="row g-3">
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.laporan.penjualan') }}" class="d-block p-3 rounded-3 border text-decoration-none text-reset h-100">
                <div class="small text-muted">Transaksi lunas</div>
                <div class="fs-4 fw-bold">{{ $ringkasanUsaha['transaksi'] }}
                    <span class="fs-6 text-muted fw-normal">/ {{ config('tobsis.target_transaksi') }}</span></div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.laporan.keuangan') }}" class="d-block p-3 rounded-3 border text-decoration-none text-reset h-100">
                <div class="small text-muted">Pendapatan kotor</div>
                <div class="fs-4 fw-bold">Rp{{ number_format($ringkasanUsaha['pendapatan'], 0, ',', '.') }}</div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.pelanggan.index') }}" class="d-block p-3 rounded-3 border text-decoration-none text-reset h-100">
                <div class="small text-muted">Pelanggan unik</div>
                <div class="fs-4 fw-bold">{{ $ringkasanUsaha['pelanggan'] }}</div>
            </a>
        </div>
        <div class="col-6 col-xl-3">
            <a href="{{ route('admin.pesanan.index', ['status' => 'menunggu_verifikasi']) }}"
               class="d-block p-3 rounded-3 border text-decoration-none text-reset h-100 {{ $ringkasanUsaha['menunggu'] > 0 ? 'border-danger' : '' }}">
                <div class="small text-muted">Menunggu verifikasi</div>
                <div class="fs-4 fw-bold {{ $ringkasanUsaha['menunggu'] > 0 ? 'text-danger' : '' }}">{{ $ringkasanUsaha['menunggu'] }}</div>
            </a>
        </div>
    </div>
</div>
@endif

{{-- STATISTIK --}}
<div class="row g-3 mt-1">

    {{-- JUMLAH KECAMATAN --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="bi bi-map-fill"></i>
            </div>

            <div>
                <h3>{{ number_format($jumlahKecamatan, 0, ',', '.') }}</h3>
                <p>Kecamatan</p>
            </div>
        </div>
    </div>

    {{-- JUMLAH DESTINASI --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="bi bi-geo-alt-fill"></i>
            </div>

            <div>
                <h3>{{ number_format($jumlahDestinasi, 0, ',', '.') }}</h3>
                <p>Destinasi Wisata Aktif</p>
            </div>
        </div>
    </div>

    {{-- JUMLAH KAMAR --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="bi bi-buildings-fill"></i>
            </div>

            <div>
                <h3>{{ number_format($jumlahKamar, 0, ',', '.') }}</h3>
                <p>Jumlah Kamar</p>
            </div>
        </div>
    </div>

    {{-- JUMLAH RUMAH MAKAN --}}
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="bi bi-shop"></i>
            </div>

            <div>
                <h3>{{ number_format($jumlahRumahMakan, 0, ',', '.') }}</h3>
                <p>Rumah Makan & Restoran</p>
            </div>
        </div>
    </div>

</div>

{{-- GRAFIK DAN DAFTAR PRIORITAS --}}
<div class="row g-3 mt-1">

    {{-- GRAFIK PRIORITAS --}}
    <div class="col-12 col-xl-5">
        <div class="dashboard-card h-100">

            <h5>
                <i class="bi bi-bar-chart-fill text-primary me-2"></i>
                Grafik Prioritas Pengembangan
            </h5>

            @if($sesiTerakhir && $prioritas->isNotEmpty())

                <p class="text-muted small mt-3 mb-3">
                    Lima destinasi dengan nilai preferensi tertinggi.
                </p>

                <div class="d-flex flex-column gap-3 mt-3">

                    @foreach($prioritas as $item)

                        @php
                            $nilai = (float) $item->nilai_preferensi;

                            $persentase = max(
                                0,
                                min(100, $nilai * 100)
                            );
                        @endphp

                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2 gap-2">

                                <span class="fw-semibold small">
                                    {{ $item->destinasi?->nama ?? 'Destinasi tidak ditemukan' }}
                                </span>

                                <span class="text-primary fw-bold small">
                                    {{ number_format($nilai, 4, ',', '.') }}
                                </span>

                            </div>

                            <div class="progress" style="height: 9px;">
                                <div
                                    class="progress-bar"
                                    role="progressbar"
                                    style="width: {{ $persentase }}%;"
                                    aria-valuenow="{{ $persentase }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100">
                                </div>
                            </div>
                        </div>

                    @endforeach

                </div>

                {{-- [BARU] penjelasan arti nilai preferensi --}}
                <div class="mt-4 pt-3 border-top">
                    <small class="text-muted d-block">
                        Sumber sesi:
                        <strong>{{ $sesiTerakhir->nama }}</strong>
                    </small>
                    <small class="text-muted d-block mt-1">
                        <i class="bi bi-info-circle me-1"></i>
                        Nilai preferensi 0–1: makin mendekati 1, makin diprioritaskan untuk dikembangkan.
                    </small>
                </div>

            @else

                {{-- [BARU] pesan kosong yang mengarahkan langkah berikutnya --}}
                <div class="chart-placeholder">
                    <i class="bi bi-bar-chart-line"></i>

                    <p>
                        Hasil perhitungan TOPSIS belum tersedia.
                    </p>
                    <p class="small text-muted mb-2">
                        Lengkapi data wilayah, kriteria, dan penilaian, lalu jalankan perhitungan.
                    </p>
                    <a href="{{ $langkah[4]['url'] }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-calculator me-1"></i>Mulai perhitungan
                    </a>
                </div>

            @endif

        </div>
    </div>

    {{-- DAFTAR PRIORITAS --}}
    <div class="col-12 col-xl-7">
        <div class="dashboard-card h-100">

            <h5>
                <i class="bi bi-trophy-fill text-warning me-2"></i>
                Daftar Prioritas Destinasi Wisata
            </h5>

            @if($sesiTerakhir)
                <p class="text-muted small mt-2 mb-0">
                    Sesi: {{ $sesiTerakhir->nama }}
                </p>
            @endif

            <div class="table-responsive mt-4">

                <table class="table priority-table">

                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Destinasi Wisata</th>
                            <th>Kecamatan</th>
                            <th>Nilai Preferensi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($prioritas as $item)

                            <tr>
                                <td>
                                    <span class="fw-bold">
                                        {{ $item->peringkat }}
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    {{ $item->destinasi?->nama ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->destinasi?->kecamatan?->nama ?? '-' }}
                                </td>

                                <td>
                                    <span class="fw-semibold text-primary">
                                        {{ number_format((float) $item->nilai_preferensi, 4, ',', '.') }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="empty-data">
                                    Data pemeringkatan belum tersedia.
                                    {{-- [BARU] --}}
                                    <div class="small mt-1">
                                        Ikuti panduan <b>Mulai di sini</b> di atas untuk menghasilkan peringkat.
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

{{-- [BARU] simpan pilihan sembunyikan/tampilkan panduan di browser --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var panduan = document.getElementById('panduanMulai');
        var bukaWrap = document.getElementById('bukaPanduanWrap');
        var KEY = 'tobsis_sembunyikan_panduan';

        function set(hidden) {
            panduan.classList.toggle('d-none', hidden);
            bukaWrap.classList.toggle('d-none', !hidden);
            try { localStorage.setItem(KEY, hidden ? '1' : '0'); } catch (e) {}
        }

        try { if (localStorage.getItem(KEY) === '1') set(true); } catch (e) {}

        document.getElementById('tutupPanduan').addEventListener('click', function () { set(true); });
        document.getElementById('bukaPanduan').addEventListener('click', function () { set(false); });
    });
</script>

@endsection