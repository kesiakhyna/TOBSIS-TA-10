<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use App\Models\Pesanan;
use App\Support\MingguKuliah;

class LaporanController extends Controller
{
    /**
     * Rekap penjualan per minggu perkuliahan + indikator rubrik.
     */
    public function penjualan()
    {
        $transaksi = Pesanan::with(['user', 'paket'])
            ->where('status', 'lunas')
            ->orderBy('tanggal_pesan')
            ->orderBy('id')
            ->get();

        [$mingguAwal, $mingguAkhir] = $this->rentangMinggu($transaksi->map(fn ($p) => $p->tanggal_pesan));

        // Siapkan baris kosong untuk setiap minggu agar grafik tidak bolong.
        $perMinggu = [];
        for ($m = $mingguAwal; $m <= $mingguAkhir; $m++) {
            $perMinggu[$m] = [
                'minggu' => $m,
                'label' => MingguKuliah::label($m),
                'transaksi' => 0,
                'pendapatan' => 0,
                'pelanggan' => [],
                'pelanggan_baru' => 0,
                'repeat' => 0,
            ];
        }

        $sudahBeli = [];

        foreach ($transaksi as $p) {
            $m = MingguKuliah::dari($p->tanggal_pesan);
            if (!isset($perMinggu[$m])) {
                continue;
            }

            $perMinggu[$m]['transaksi']++;
            $perMinggu[$m]['pendapatan'] += $p->nominal;
            $perMinggu[$m]['pelanggan'][$p->user_id] = true;

            if (isset($sudahBeli[$p->user_id])) {
                $perMinggu[$m]['repeat']++;
            } else {
                $perMinggu[$m]['pelanggan_baru']++;
            }

            $sudahBeli[$p->user_id] = ($sudahBeli[$p->user_id] ?? 0) + 1;
        }

        foreach ($perMinggu as &$baris) {
            $baris['pelanggan'] = count($baris['pelanggan']);
        }
        unset($baris);

        $totalTransaksi = $transaksi->count();
        $repeatBuyer = collect($sudahBeli)->filter(fn ($n) => $n >= 2)->count();

        $ringkasan = [
            'transaksi' => $totalTransaksi,
            'pendapatan' => (int) $transaksi->sum('nominal'),
            'pelanggan_unik' => count($sudahBeli),
            'repeat_buyer' => $repeatBuyer,
            'rata_rata' => $totalTransaksi ? (int) round($transaksi->avg('nominal')) : 0,
            'target' => (int) config('tobsis.target_transaksi', 20),
        ];

        // Indikator rubrik: transaksi Minggu 13 >= 2x Minggu 11.
        $m11 = $perMinggu[11]['transaksi'] ?? 0;
        $m13 = $perMinggu[13]['transaksi'] ?? 0;
        $indikatorPertumbuhan = [
            'm11' => $m11,
            'm13' => $m13,
            'rasio' => $m11 > 0 ? round($m13 / $m11, 2) : null,
        ];

        $perChannel = $transaksi->groupBy('channel')->map(fn ($g) => [
            'label' => $g->first()->labelChannel(),
            'transaksi' => $g->count(),
            'pendapatan' => (int) $g->sum('nominal'),
        ])->sortByDesc('transaksi');

        $perPaket = $transaksi->groupBy('paket_id')->map(fn ($g) => [
            'label' => $g->first()->paket?->nama ?? '-',
            'transaksi' => $g->count(),
            'pendapatan' => (int) $g->sum('nominal'),
        ])->sortByDesc('transaksi');

        return view('admin.laporan.penjualan', [
            'perMinggu' => array_values($perMinggu),
            'ringkasan' => $ringkasan,
            'indikatorPertumbuhan' => $indikatorPertumbuhan,
            'perChannel' => $perChannel,
            'perPaket' => $perPaket,
            'transaksi' => $transaksi->sortByDesc('tanggal_pesan'),
        ]);
    }

    /**
     * Laporan keuangan: pemasukan, pengeluaran per kategori vs RAB, laba & margin.
     */
    public function keuangan()
    {
        $pemasukan = Pesanan::where('status', 'lunas')->get(['nominal', 'tanggal_pesan']);
        $pengeluaran = Pengeluaran::orderBy('tanggal')->get();

        $totalPemasukan = (int) $pemasukan->sum('nominal');
        $totalPengeluaran = (int) $pengeluaran->sum('nominal');
        $labaKotor = $totalPemasukan - $totalPengeluaran;

        $rab = config('tobsis.rab', []);
        $perKategori = [];

        foreach (Pengeluaran::KATEGORI as $kode => $label) {
            $realisasi = (int) $pengeluaran->where('kategori', $kode)->sum('nominal');
            $anggaran = (int) ($rab[$kode] ?? 0);

            $perKategori[] = [
                'label' => $label,
                'anggaran' => $anggaran,
                'realisasi' => $realisasi,
                'sisa' => $anggaran - $realisasi,
                'serapan' => $anggaran > 0 ? round($realisasi / $anggaran * 100, 1) : null,
            ];
        }

        $tanggalSemua = $pemasukan->pluck('tanggal_pesan')->merge($pengeluaran->pluck('tanggal'));
        [$mingguAwal, $mingguAkhir] = $this->rentangMinggu($tanggalSemua);

        $perMinggu = [];
        for ($m = $mingguAwal; $m <= $mingguAkhir; $m++) {
            $perMinggu[$m] = ['label' => MingguKuliah::label($m), 'masuk' => 0, 'keluar' => 0];
        }
        foreach ($pemasukan as $p) {
            $m = MingguKuliah::dari($p->tanggal_pesan);
            if (isset($perMinggu[$m])) {
                $perMinggu[$m]['masuk'] += $p->nominal;
            }
        }
        foreach ($pengeluaran as $k) {
            $m = MingguKuliah::dari($k->tanggal);
            if (isset($perMinggu[$m])) {
                $perMinggu[$m]['keluar'] += $k->nominal;
            }
        }

        return view('admin.laporan.keuangan', [
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'labaKotor' => $labaKotor,
            'margin' => $totalPemasukan > 0 ? round($labaKotor / $totalPemasukan * 100, 1) : null,
            'totalRab' => array_sum($rab),
            'perKategori' => $perKategori,
            'perMinggu' => array_values($perMinggu),
            'pengeluaranTanpaBukti' => $pengeluaran->whereNull('bukti')->count(),
        ]);
    }

    /**
     * Minggu pertama laporan (default Minggu 10) s.d. minggu terakhir yang ada datanya / minggu berjalan.
     */
    private function rentangMinggu($daftarTanggal): array
    {
        $awal = (int) config('tobsis.minggu_laporan_awal', 10);
        $akhir = max($awal, MingguKuliah::sekarang());

        foreach ($daftarTanggal as $tanggal) {
            if ($tanggal) {
                $m = MingguKuliah::dari($tanggal);
                $awal = min($awal, max(1, $m));
                $akhir = max($akhir, $m);
            }
        }

        return [$awal, $akhir];
    }
}
