
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="dashboard-banner">
    <div class="banner-overlay"></div>
    <div class="banner-content">
        <h1>Toba Wisata Insight</h1>
        <p>Data untuk Prioritas, Wisata untuk Masa Depan</p>
    </div>
</div>

<div class="row g-3 mt-1">

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="bi bi-map-fill"></i>
            </div>
            <div>
                <h3>0</h3>
                <p>Kecamatan</p>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="bi bi-buildings-fill"></i>
            </div>
            <div>
                <h3>0</h3>
                <p>Hotel & Akomodasi</p>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon purple">
                <i class="bi bi-bar-chart-fill"></i>
            </div>
            <div>
                <h3>0</h3>
                <p>Jumlah Kamar</p>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon green">
                <i class="bi bi-star-fill"></i>
            </div>
            <div>
                <h3>0</h3>
                <p>Kunjungan Wisatawan</p>
            </div>
        </div>
    </div>

</div>

<div class="row g-3 mt-1">

    <div class="col-12 col-xl-5">
        <div class="dashboard-card">
            <h5>
                <i class="bi bi-bar-chart-fill text-primary me-2"></i>
                Grafik Prioritas Pengembangan
            </h5>

            <div class="chart-placeholder">
                <i class="bi bi-bar-chart-line"></i>
                <p>Grafik akan ditampilkan setelah perhitungan TOPSIS tersedia.</p>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-7">
        <div class="dashboard-card">
            <h5>
                <i class="bi bi-trophy-fill text-warning me-2"></i>
                Daftar Prioritas Kecamatan
            </h5>

            <div class="table-responsive mt-4">
                <table class="table priority-table">
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Kecamatan</th>
                            <th>Nilai Preferensi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="4" class="empty-data">
                                Data pemeringkatan belum tersedia.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection
