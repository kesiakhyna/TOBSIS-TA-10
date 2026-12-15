<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kuitansi {{ $pesanan->kode_pesanan }} - TOBSIS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f2f4f7; font-family: Arial, sans-serif; }
        .kertas { max-width: 760px; margin: 24px auto; background: #fff; padding: 40px; border-radius: 8px; }
        .cap { border: 3px solid #198754; color: #198754; border-radius: 8px; padding: 6px 14px;
               font-weight: 700; transform: rotate(-8deg); display: inline-block; letter-spacing: 2px; }
        @media print {
            body { background: #fff; }
            .kertas { margin: 0; box-shadow: none; border-radius: 0; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
<div class="kertas shadow-sm">
    <div class="d-flex justify-content-between align-items-start border-bottom pb-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ asset('images/tobsis.png') }}" alt="TOBSIS" style="height:56px;">
            <div>
                <div class="fw-bold">TOBSIS - Toba Wisata Insight</div>
                <div class="small text-muted">Kelompok 10 D3 Teknologi Informasi, Institut Teknologi Del</div>
                <div class="small text-muted">WhatsApp {{ config('tobsis.whatsapp') }}</div>
            </div>
        </div>
        <div class="text-end">
            <h4 class="fw-bold mb-0">KUITANSI</h4>
            <div class="small">{{ $pesanan->kode_pesanan }}</div>
        </div>
    </div>

    <table class="table table-borderless table-sm mb-4">
        <tr><td style="width:180px" class="text-muted">Telah diterima dari</td><td class="fw-semibold">{{ $pesanan->user->nama }} ({{ $pesanan->user->kode_pelanggan }})</td></tr>
        <tr><td class="text-muted">Instansi</td><td>{{ $pesanan->user->instansi ?? '-' }}</td></tr>
        <tr><td class="text-muted">Tanggal pembayaran</td><td>{{ ($pesanan->dibayar_at ?? $pesanan->tanggal_pesan)->translatedFormat('j F Y') }}</td></tr>
        <tr><td class="text-muted">Metode</td><td>{{ $pesanan->metode_bayar ?? '-' }} &middot; {{ $pesanan->labelChannel() }}</td></tr>
    </table>

    <table class="table table-bordered">
        <thead class="table-light">
            <tr><th>Uraian</th><th class="text-center">Masa aktif</th><th class="text-end">Jumlah</th></tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $pesanan->paket->nama }}</td>
                <td class="text-center">{{ $pesanan->mulai_aktif?->translatedFormat('j M Y') }} - {{ $pesanan->berakhir?->translatedFormat('j M Y') }}</td>
                <td class="text-end">Rp{{ number_format($pesanan->nominal, 0, ',', '.') }}</td>
            </tr>
        </tbody>
        <tfoot>
            <tr><th colspan="2" class="text-end">Total</th><th class="text-end">Rp{{ number_format($pesanan->nominal, 0, ',', '.') }}</th></tr>
        </tfoot>
    </table>

    <div class="d-flex justify-content-between align-items-end mt-5">
        <span class="cap">LUNAS</span>
        <div class="text-center small">
            Diverifikasi {{ $pesanan->diverifikasi_at?->translatedFormat('j F Y') }}<br><br><br>
            <b>{{ $pesanan->verifikator?->nama ?? 'Tim TOBSIS' }}</b>
        </div>
    </div>

    <div class="text-center mt-5 no-print">
        <button onclick="window.print()" class="btn btn-primary">Cetak / Simpan PDF</button>
    </div>
</div>
</body>
</html>
