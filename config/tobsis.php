<?php

return [

    // Kontak yang tampil di halaman pelanggan.
    'whatsapp' => '0877-9469-2821',
    'instagram' => '',

    /*
    | Tujuan pembayaran yang ditampilkan saat pelanggan memesan.
    | ISI nomor dan nama pemilik rekening / e-wallet tim di bawah ini.
    | Baris yang nomornya kosong ('') tidak ditampilkan ke pelanggan.
    */
    'rekening' => [
        [
            'metode' => 'Transfer Bank',
            'nomor' => '901236685019',
            'atas_nama' => 'Kesia Khayana Margareth Barasa',
        ],
        [
            'metode' => 'DANA',
            'nomor' => '085835379702',
            'atas_nama' => 'Kesia Khayana Margareth Barasa',
        ],
    ],

    /*
    | Penomoran minggu perkuliahan untuk rekap penjualan.
    | Minggu 10 = 8-14 Nov 2026 (batas pengumpulan Sabtu 14 Nov 2026),
    | sehingga Minggu 1 dimulai Minggu, 6 Sep 2026.
    */
    'awal_minggu_1' => '2026-09-06',
    'minggu_laporan_awal' => 10,

    // Tanggal iterasi Minggu 13 diterapkan (pembanding feedback sebelum/sesudah).
    'tanggal_iterasi' => '2026-12-03',

    // Target penjualan untuk indikator laporan (rubrik: >= 20 transaksi).
    'target_transaksi' => 20,

    /*
    | Rencana Anggaran Biaya proposal PKM-K (Lampiran 2), per kategori.
    | Sesuaikan jika angka proposal final berbeda.
    */
    'rab' => [
        'bahan_habis_pakai' => 4700000,
        'sewa_jasa' => 980000,
        'transportasi' => 920000,
        'lain_lain' => 900000,
    ],
];
