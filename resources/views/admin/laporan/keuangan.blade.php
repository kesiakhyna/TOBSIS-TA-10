@extends('layouts.app')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Laporan Keuangan</h4>
            <p class="text-muted mb-0">Pemasukan, pengeluaran per item, laba kotor, dan perbandingan dengan RAB proposal.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.pengeluaran.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Catat Pengeluaran</a>
            <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i></button>
        </div>
    </div>

    @if($pengeluaranTanpaBukti > 0)
        <div class="alert alert-warning">
            <i class="bi bi-paperclip me-1"></i>
            {{ $pengeluaranTanpaBukti }} pengeluaran belum memiliki bukti.
            <a href="{{ route('admin.pengeluaran.index') }}">Lengkapi buktinya</a> agar laporan memenuhi rubrik dokumentasi keuangan.
        </div>
    @endif

    <div class="row g-3 mb-4">
        @foreach([
            ['Pemasukan (penjualan)', $totalPemasukan, 'success'],
            ['Pengeluaran', $totalPengeluaran, 'danger'],
            ['Laba kotor', $labaKotor, $labaKotor >= 0 ? 'primary' : 'danger'],
        ] as [$label, $nilai, $warna])
            <div class="col-md-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="small text-muted">{{ $label }}</div>
                        <div class="fs-4 fw-bold text-{{ $warna }}">
                            {{ $nilai < 0 ? '-' : '' }}Rp{{ number_format(abs($nilai), 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
        <div class="col-md-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="small text-muted">Margin laba kotor</div>
                    <div class="fs-4 fw-bold">{{ $margin === null ? '-' : number_format($margin, 1, ',', '.') . '%' }}</div>
                    <div class="small text-muted">Laba kotor / pemasukan</div>
                </div>
            </div>
        </div>
    </div>

    {{-- REALISASI VS RAB --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0"><i class="bi bi-clipboard-data me-2 text-primary"></i>Realisasi pengeluaran vs RAB proposal</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kategori</th>
                            <th class="text-end">RAB</th>
                            <th class="text-end">Realisasi</th>
                            <th class="text-end">Sisa</th>
                            <th style="width: 220px;">Serapan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($perKategori as $k)
                            <tr>
                                <td>{{ $k['label'] }}</td>
                                <td class="text-end">Rp{{ number_format($k['anggaran'], 0, ',', '.') }}</td>
                                <td class="text-end">Rp{{ number_format($k['realisasi'], 0, ',', '.') }}</td>
                                <td class="text-end {{ $k['sisa'] < 0 ? 'text-danger fw-semibold' : '' }}">
                                    {{ $k['sisa'] < 0 ? '-' : '' }}Rp{{ number_format(abs($k['sisa']), 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($k['serapan'] !== null)
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                <div class="progress-bar {{ $k['serapan'] > 100 ? 'bg-danger' : '' }}"
                                                     style="width: {{ min(100, $k['serapan']) }}%"></div>
                                            </div>
                                            <span class="small">{{ number_format($k['serapan'], 1, ',', '.') }}%</span>
                                        </div>
                                    @else - @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light fw-semibold">
                        <tr>
                            <td>Total</td>
                            <td class="text-end">Rp{{ number_format($totalRab, 0, ',', '.') }}</td>
                            <td class="text-end">Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
                            <td class="text-end">Rp{{ number_format($totalRab - $totalPengeluaran, 0, ',', '.') }}</td>
                            <td>{{ $totalRab ? number_format($totalPengeluaran / $totalRab * 100, 1, ',', '.') . '%' : '-' }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white small text-muted">
            Angka RAB diambil dari <code>config/tobsis.php</code> (Lampiran 2 proposal). Sesuaikan jika proposal final berbeda.
        </div>
    </div>

    {{-- PER MINGGU --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Arus kas per minggu</h6></div>
        <div class="card-body">
            <div style="height: 300px;" class="mb-3"><canvas id="grafikKas"></canvas></div>
            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light">
                        <tr><th>Minggu</th><th class="text-end">Masuk</th><th class="text-end">Keluar</th><th class="text-end">Selisih</th><th class="text-end">Kumulatif</th></tr>
                    </thead>
                    <tbody>
                        @php $kumulatif = 0; @endphp
                        @foreach($perMinggu as $m)
                            @php $selisih = $m['masuk'] - $m['keluar']; $kumulatif += $selisih; @endphp
                            <tr>
                                <td>{{ $m['label'] }}</td>
                                <td class="text-end">Rp{{ number_format($m['masuk'], 0, ',', '.') }}</td>
                                <td class="text-end">Rp{{ number_format($m['keluar'], 0, ',', '.') }}</td>
                                <td class="text-end {{ $selisih < 0 ? 'text-danger' : '' }}">{{ $selisih < 0 ? '-' : '' }}Rp{{ number_format(abs($selisih), 0, ',', '.') }}</td>
                                <td class="text-end {{ $kumulatif < 0 ? 'text-danger' : '' }}">{{ $kumulatif < 0 ? '-' : '' }}Rp{{ number_format(abs($kumulatif), 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script>
    (function () {
        var data = @json($perMinggu);
        new Chart(document.getElementById('grafikKas'), {
            type: 'line',
            data: {
                labels: data.map(function (d) { return d.label.split(' (')[0]; }),
                datasets: [
                    { label: 'Pemasukan', data: data.map(function (d) { return d.masuk; }), borderColor: '#1F9D6B', backgroundColor: '#1F9D6B', tension: 0 },
                    { label: 'Pengeluaran', data: data.map(function (d) { return d.keluar; }), borderColor: '#DC3545', backgroundColor: '#DC3545', tension: 0 }
                ]
            },
            options: {
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: { y: { beginAtZero: true, ticks: { callback: function (v) { return 'Rp' + Number(v).toLocaleString('id-ID'); } } } }
            }
        });
    })();
</script>
@endpush
