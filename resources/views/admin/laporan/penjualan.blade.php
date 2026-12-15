@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Laporan Penjualan</h4>
            <p class="text-muted mb-0">Rekap transaksi lunas per minggu perkuliahan, untuk Bab 4 laporan akhir.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.pesanan.ekspor') }}" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i>Unduh catatan penjualan (CSV)
            </a>
            <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i></button>
        </div>
    </div>

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">
        @php
            $kartu = [
                ['Total transaksi', $ringkasan['transaksi'] . ' / ' . $ringkasan['target'], 'Target rubrik ≥ ' . $ringkasan['target'], 'bi-receipt', 'primary'],
                ['Pendapatan kotor', 'Rp' . number_format($ringkasan['pendapatan'], 0, ',', '.'), 'Rata-rata Rp' . number_format($ringkasan['rata_rata'], 0, ',', '.') . '/transaksi', 'bi-cash-stack', 'success'],
                ['Pelanggan unik', $ringkasan['pelanggan_unik'], 'Orang/instansi berbeda', 'bi-people', 'info'],
                ['Repeat buyer', $ringkasan['repeat_buyer'], 'Membeli ≥ 2 kali', 'bi-arrow-repeat', 'warning'],
            ];
        @endphp
        @foreach($kartu as [$label, $nilai, $ket, $ikon, $warna])
            <div class="col-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <span class="small text-muted">{{ $label }}</span>
                            <i class="bi {{ $ikon }} text-{{ $warna }}"></i>
                        </div>
                        <div class="fs-4 fw-bold mt-1">{{ $nilai }}</div>
                        <div class="small text-muted">{{ $ket }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- PROGRESS TARGET & PERTUMBUHAN --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    @php $persen = $ringkasan['target'] ? min(100, round($ringkasan['transaksi'] / $ringkasan['target'] * 100)) : 0; @endphp
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-semibold">Capaian target transaksi</span>
                        <span>{{ $persen }}%</span>
                    </div>
                    <div class="progress" style="height: 12px;">
                        <div class="progress-bar {{ $persen >= 100 ? 'bg-success' : '' }}" style="width: {{ $persen }}%"></div>
                    </div>
                    <div class="small text-muted mt-2">
                        {{ $ringkasan['transaksi'] }} dari {{ $ringkasan['target'] }} transaksi terdokumentasi.
                        @if($ringkasan['transaksi'] < $ringkasan['target'])
                            Kurang {{ $ringkasan['target'] - $ringkasan['transaksi'] }} transaksi.
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="fw-semibold mb-1">Pertumbuhan Minggu 13 vs Minggu 11</div>
                    <div class="d-flex align-items-baseline gap-3">
                        <span class="fs-4 fw-bold">{{ $indikatorPertumbuhan['m11'] }} &rarr; {{ $indikatorPertumbuhan['m13'] }}</span>
                        @if($indikatorPertumbuhan['rasio'] !== null)
                            <span class="badge {{ $indikatorPertumbuhan['rasio'] >= 2 ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ number_format($indikatorPertumbuhan['rasio'], 2, ',', '.') }}x
                            </span>
                        @else
                            <span class="badge bg-secondary">M11 = 0, rasio tidak dapat dihitung</span>
                        @endif
                    </div>
                    <div class="small text-muted mt-2">Rubrik "Sangat Baik": transaksi Minggu 13 ≥ 2x Minggu 11.</div>
                </div>
            </div>
        </div>
    </div>

    {{-- GRAFIK TREN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0"><i class="bi bi-graph-up me-2 text-primary"></i>Tren transaksi per minggu</h6>
        </div>
        <div class="card-body">
            <div style="height: 320px;"><canvas id="grafikTren"></canvas></div>
        </div>
    </div>

    {{-- TABEL PER MINGGU --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Rekap per minggu</h6></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Minggu</th>
                            <th class="text-center">Transaksi</th>
                            <th class="text-end">Pendapatan</th>
                            <th class="text-center">Pelanggan</th>
                            <th class="text-center">Pelanggan baru</th>
                            <th class="text-center">Transaksi berulang</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($perMinggu as $m)
                            <tr>
                                <td>{{ $m['label'] }}</td>
                                <td class="text-center">{{ $m['transaksi'] }}</td>
                                <td class="text-end">Rp{{ number_format($m['pendapatan'], 0, ',', '.') }}</td>
                                <td class="text-center">{{ $m['pelanggan'] }}</td>
                                <td class="text-center">{{ $m['pelanggan_baru'] }}</td>
                                <td class="text-center">{{ $m['repeat'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light fw-semibold">
                        <tr>
                            <td>Total</td>
                            <td class="text-center">{{ $ringkasan['transaksi'] }}</td>
                            <td class="text-end">Rp{{ number_format($ringkasan['pendapatan'], 0, ',', '.') }}</td>
                            <td class="text-center">{{ $ringkasan['pelanggan_unik'] }}</td>
                            <td class="text-center">{{ collect($perMinggu)->sum('pelanggan_baru') }}</td>
                            <td class="text-center">{{ collect($perMinggu)->sum('repeat') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        @foreach([['Per channel', $perChannel], ['Per paket', $perPaket]] as [$judul, $data])
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">{{ $judul }}</h6></div>
                    <div class="card-body p-0">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr><th>{{ $judul === 'Per channel' ? 'Channel' : 'Paket' }}</th><th class="text-center">Transaksi</th><th class="text-end">Pendapatan</th><th class="text-end">%</th></tr>
                            </thead>
                            <tbody>
                                @forelse($data as $baris)
                                    <tr>
                                        <td>{{ $baris['label'] }}</td>
                                        <td class="text-center">{{ $baris['transaksi'] }}</td>
                                        <td class="text-end">Rp{{ number_format($baris['pendapatan'], 0, ',', '.') }}</td>
                                        <td class="text-end">{{ $ringkasan['transaksi'] ? round($baris['transaksi'] / $ringkasan['transaksi'] * 100) : 0 }}%</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- CATATAN PENJUALAN --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Catatan penjualan</h6></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th><th>Tanggal</th><th>Kode Pelanggan</th><th>Nama Pelanggan</th>
                            <th>Produk</th><th class="text-end">Nominal</th><th>Channel</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi->values() as $i => $p)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $p->tanggal_pesan->format('d/m/Y') }}</td>
                                <td>{{ $p->user?->kode_pelanggan }}</td>
                                <td>{{ $p->user?->nama }}</td>
                                <td>{{ $p->paket?->nama }}</td>
                                <td class="text-end">Rp{{ number_format($p->nominal, 0, ',', '.') }}</td>
                                <td>{{ $p->labelChannel() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-3">Belum ada transaksi lunas.</td></tr>
                        @endforelse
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
        new Chart(document.getElementById('grafikTren'), {
            type: 'line',
            data: {
                labels: data.map(function (d) { return 'M' + d.minggu; }),
                datasets: [
                    {
                        label: 'Transaksi', data: data.map(function (d) { return d.transaksi; }),
                        borderColor: '#0D6EFD', backgroundColor: '#0D6EFD', tension: 0, yAxisID: 'y'
                    },
                    {
                        label: 'Pendapatan (Rp)', data: data.map(function (d) { return d.pendapatan; }),
                        borderColor: '#1F9D6B', backgroundColor: '#1F9D6B', borderDash: [5, 4], tension: 0, yAxisID: 'y1'
                    }
                ]
            },
            options: {
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    tooltip: { callbacks: { title: function (i) { return data[i[0].dataIndex].label; } } }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 }, title: { display: true, text: 'Transaksi' } },
                    y1: {
                        beginAtZero: true, position: 'right', grid: { drawOnChartArea: false },
                        title: { display: true, text: 'Pendapatan (Rp)' },
                        ticks: { callback: function (v) { return 'Rp' + Number(v).toLocaleString('id-ID'); } }
                    }
                }
            }
        });
    })();
</script>
@endpush
