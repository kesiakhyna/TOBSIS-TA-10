<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Prioritas - {{ $sesi->nama }} - TOBSIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; background: #f2f4f7; }
        .kertas { max-width: 900px; margin: 20px auto; background: #fff; padding: 36px; }
        h5 { font-size: 15px; }
        @media print { body { background: #fff; } .kertas { margin: 0; padding: 0; } .no-print { display: none !important; } }
    </style>
</head>
<body>
<div class="kertas">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('images/tobsis.png') }}" alt="TOBSIS" style="height:44px;">
            <div>
                <div class="fw-bold">Laporan Prioritas Pengembangan Destinasi Wisata</div>
                <div class="text-muted">Kabupaten Toba &middot; Metode AHP-TOPSIS</div>
            </div>
        </div>
        <div class="text-end small">
            Sesi: <b>{{ $sesi->nama }}</b><br>
            Dicetak {{ now()->translatedFormat('j F Y') }}
            @if(auth()->user()->instansi)<br>Untuk: {{ auth()->user()->instansi }}@endif
        </div>
    </div>

    <h5 class="fw-bold">1. Bobot kriteria</h5>
    <table class="table table-sm table-bordered mb-1">
        <thead class="table-light"><tr><th>Kode</th><th>Kriteria</th><th>Jenis</th><th class="text-end">Bobot</th></tr></thead>
        <tbody>
            @foreach($bobot as $b)
                <tr>
                    <td>{{ $b->kriteria?->kode }}</td>
                    <td>{{ $b->kriteria?->nama }}</td>
                    <td>{{ ucfirst($b->kriteria?->jenis) }}</td>
                    <td class="text-end">{{ number_format((float) $b->bobot, 4, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @if($sesi->konsistensi)
        <p class="mb-3">
            &lambda;max = {{ number_format((float) $sesi->konsistensi->lambda_max, 4, ',', '.') }},
            CI = {{ number_format((float) $sesi->konsistensi->ci, 4, ',', '.') }},
            CR = {{ number_format((float) $sesi->konsistensi->cr, 4, ',', '.') }}
            ({{ $sesi->konsistensi->konsisten ? 'konsisten, CR ≤ 0,10' : 'tidak konsisten' }}).
        </p>
    @endif

    <h5 class="fw-bold">2. Peringkat destinasi</h5>
    <table class="table table-sm table-bordered">
        <thead class="table-light">
            <tr><th>No</th><th>Destinasi</th><th>Desa</th><th>Kecamatan</th><th class="text-end">D+</th><th class="text-end">D-</th><th class="text-end">Preferensi</th></tr>
        </thead>
        <tbody>
            @foreach($hasil as $h)
                <tr>
                    <td>{{ $h->peringkat }}</td>
                    <td>{{ $h->destinasi?->nama }}</td>
                    <td>{{ $h->destinasi?->desa }}</td>
                    <td>{{ $h->destinasi?->kecamatan?->nama }}</td>
                    <td class="text-end">{{ number_format((float) $h->d_plus, 4, ',', '.') }}</td>
                    <td class="text-end">{{ number_format((float) $h->d_minus, 4, ',', '.') }}</td>
                    <td class="text-end fw-bold">{{ number_format((float) $h->nilai_preferensi, 4, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="text-muted mt-3 mb-0">
        Nilai preferensi berkisar 0-1; makin mendekati 1, makin diprioritaskan untuk dikembangkan.
        Dihasilkan oleh TOBSIS (Toba Wisata Insight).
    </p>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
    </div>
</div>
</body>
</html>
