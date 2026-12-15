@extends('layouts.app')

@section('title', 'Hasil Prioritas - ' . $sesi->nama)

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
        <div>
            <a href="{{ route('hasil-prioritas.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Semua hasil</a>
            <h4 class="fw-bold mt-2 mb-1">
                Hasil Prioritas: {{ $sesi->nama }}
                @if($sesi->dipublikasikan)<span class="badge bg-success align-middle fs-6">Resmi TOBSIS</span>@endif
            </h4>
            <p class="text-muted mb-0 small">
                {{ $sesi->created_at?->translatedFormat('j F Y') }} &middot; {{ $hasil->count() }} destinasi
                @if($sesi->konsistensi)
                    &middot; CR = {{ number_format((float) $sesi->konsistensi->cr, 4, ',', '.') }}
                    ({{ $sesi->konsistensi->konsisten ? 'konsisten' : 'tidak konsisten' }})
                @endif
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @admin
                <form method="POST" action="{{ route('hasil-prioritas.publikasi', $sesi) }}">
                    @csrf
                    @method('PATCH')
                    <button class="btn {{ $sesi->dipublikasikan ? 'btn-outline-secondary' : 'btn-success' }}"
                            onclick="return confirm('{{ $sesi->dipublikasikan ? 'Batalkan publikasi sesi ini?' : 'Publikasikan sesi ini untuk semua pelanggan? Sesi lain yang sedang dipublikasikan akan diganti.' }}')">
                        <i class="bi {{ $sesi->dipublikasikan ? 'bi-eye-slash' : 'bi-megaphone' }} me-1"></i>
                        {{ $sesi->dipublikasikan ? 'Batalkan publikasi' : 'Publikasikan ke pelanggan' }}
                    </button>
                </form>
            @endadmin
            <a href="{{ route('sesi-perhitungan.topsis', $sesi) }}" class="btn btn-outline-primary">
                <i class="bi bi-calculator me-1"></i>Detail perhitungan
            </a>
            <a href="{{ route('hasil-prioritas.cetak', $sesi) }}" target="_blank" class="btn btn-primary">
                <i class="bi bi-printer me-1"></i>Cetak / PDF
            </a>
        </div>
    </div>

    @include('partials.alert')

    {{-- TIGA TERATAS --}}
    <div class="row g-3 mb-4">
        @foreach($hasil->take(3) as $h)
            @php $warna = ['warning', 'secondary', 'danger'][$loop->index]; @endphp
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex gap-3 align-items-center">
                        <div class="rounded-circle bg-{{ $warna }} bg-opacity-25 text-{{ $warna }} d-flex align-items-center justify-content-center fw-bold fs-4"
                             style="width:56px;height:56px;flex-shrink:0;">{{ $h->peringkat }}</div>
                        <div>
                            <div class="fw-bold">{{ $h->destinasi?->nama }}</div>
                            <div class="small text-muted">{{ $h->destinasi?->desa }}, Kec. {{ $h->destinasi?->kecamatan?->nama }}</div>
                            <div class="small">Nilai preferensi <b class="text-primary">{{ number_format((float) $h->nilai_preferensi, 4, ',', '.') }}</b></div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        {{-- GRAFIK --}}
        <div class="col-xl-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Nilai preferensi seluruh destinasi</h6>
                </div>
                <div class="card-body">
                    <div style="height: {{ max(260, $hasil->count() * 30) }}px;"><canvas id="grafikHasil"></canvas></div>
                    <p class="small text-muted mt-2 mb-0">
                        <i class="bi bi-info-circle me-1"></i>Nilai 0-1: makin mendekati 1, makin diprioritaskan untuk dikembangkan.
                    </p>
                </div>
            </div>
        </div>

        {{-- BOBOT & KECAMATAN --}}
        <div class="col-xl-5">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Bobot kriteria (AHP)</h6></div>
                <div class="card-body">
                    @foreach($bobot as $b)
                        @php $persen = (float) $b->bobot * 100; @endphp
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small">
                                <span>{{ $b->kriteria?->kode }} - {{ $b->kriteria?->nama }}
                                    <span class="badge {{ $b->kriteria?->jenis === 'cost' ? 'bg-warning text-dark' : 'bg-success' }}">{{ ucfirst($b->kriteria?->jenis) }}</span>
                                </span>
                                <b>{{ number_format($persen, 1, ',', '.') }}%</b>
                            </div>
                            <div class="progress" style="height: 6px;"><div class="progress-bar" style="width: {{ $persen }}%"></div></div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Ringkasan per kecamatan</h6></div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr><th>Kecamatan</th><th class="text-center">Destinasi</th><th class="text-end">Rata-rata</th><th>Terbaik</th></tr>
                        </thead>
                        <tbody>
                            @foreach($perKecamatan as $k)
                                <tr>
                                    <td>{{ $k['kecamatan'] }}</td>
                                    <td class="text-center">{{ $k['jumlah'] }}</td>
                                    <td class="text-end">{{ number_format($k['rata'], 4, ',', '.') }}</td>
                                    <td class="small">#{{ $k['terbaik']->peringkat }} {{ $k['terbaik']->destinasi?->nama }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL LENGKAP --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Peringkat lengkap</h6></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Peringkat</th><th>Destinasi</th><th>Kecamatan</th><th>Kategori</th>
                            <th class="text-end">D+</th><th class="text-end">D-</th><th class="text-end">Nilai preferensi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($hasil as $h)
                            <tr>
                                <td class="fw-bold">{{ $h->peringkat }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $h->destinasi?->nama }}</div>
                                    <div class="small text-muted">{{ $h->destinasi?->desa }}</div>
                                </td>
                                <td>{{ $h->destinasi?->kecamatan?->nama }}</td>
                                <td class="text-capitalize small">{{ $h->destinasi?->kategori }}</td>
                                <td class="text-end small">{{ number_format((float) $h->d_plus, 4, ',', '.') }}</td>
                                <td class="text-end small">{{ number_format((float) $h->d_minus, 4, ',', '.') }}</td>
                                <td class="text-end fw-semibold text-primary">{{ number_format((float) $h->nilai_preferensi, 4, ',', '.') }}</td>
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
@php
    $dataGrafik = $hasil->map(function ($h) {
        return [
            'nama' => $h->peringkat . '. ' . ($h->destinasi?->nama ?? '-'),
            'nilai' => round((float) $h->nilai_preferensi, 4),
        ];
    })->values();
@endphp
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.js"></script>
<script>
    (function () {
        var data = @json($dataGrafik);
        new Chart(document.getElementById('grafikHasil'), {
            type: 'bar',
            data: {
                labels: data.map(function (d) { return d.nama; }),
                datasets: [{ label: 'Nilai preferensi', data: data.map(function (d) { return d.nilai; }), backgroundColor: '#0D6EFD', borderRadius: 4 }]
            },
            options: {
                indexAxis: 'y', maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { min: 0, max: 1 } }
            }
        });
    })();
</script>
@endpush
