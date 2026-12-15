<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\Destinasi;
use App\Models\SesiPerhitungan;
use App\Models\HasilTopsis;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik kecamatan.
        $jumlahKecamatan = Kecamatan::count();

        // Jumlah destinasi wisata yang aktif.
        $jumlahDestinasi = Destinasi::where('aktif', true)->count();

        // Total jumlah kamar hotel dan penginapan.
        $jumlahKamar = (int) DB::table('data_pendukung_kecamatan')
            ->sum('jumlah_kamar');

        // Total rumah makan, restoran, dan kafe.
        $jumlahRumahMakan = (int) DB::table('data_pendukung_kecamatan')
            ->sum('jumlah_rumah_makan');

        $user = auth()->user();

        // [BARU - Minggu 14] Sesi terbaru milik pengguna yang sudah punya hasil TOPSIS.
        // Admin melihat semua sesi; pelanggan melihat sesinya sendiri,
        // atau sesi yang dipublikasikan tim jika belum punya sesi.
        $sesiTerakhir = SesiPerhitungan::whereHas('hasilTopsis')
            ->when(!$user->isAdmin(), fn ($q) => $q->where('dibuat_oleh', $user->id))
            ->orderByDesc('id')
            ->first();

        if (!$sesiTerakhir) {
            $sesiTerakhir = SesiPerhitungan::whereHas('hasilTopsis')
                ->where('dipublikasikan', true)
                ->first();
        }

        // Ambil lima destinasi dengan peringkat tertinggi.
        $prioritas = collect();

        if ($sesiTerakhir) {
            $prioritas = HasilTopsis::with([
                'destinasi.kecamatan',
            ])
                ->where('sesi_id', $sesiTerakhir->id)
                ->orderBy('peringkat')
                ->limit(5)
                ->get();
        }

        // Ringkasan usaha untuk admin; status langganan untuk pelanggan.
        $ringkasanUsaha = null;

        if ($user->isAdmin()) {
            $ringkasanUsaha = [
                'transaksi' => \App\Models\Pesanan::where('status', 'lunas')->count(),
                'pendapatan' => (int) \App\Models\Pesanan::where('status', 'lunas')->sum('nominal'),
                'pelanggan' => \App\Models\Pesanan::where('status', 'lunas')->distinct('user_id')->count('user_id'),
                'menunggu' => \App\Models\Pesanan::where('status', 'menunggu_verifikasi')->count(),
            ];
        }

        $langgananAktif = $user->isAdmin() ? null : $user->langgananAktif();

        return view('dashboard', compact(
            'ringkasanUsaha',
            'langgananAktif',
            'jumlahKecamatan',
            'jumlahDestinasi',
            'jumlahKamar',
            'jumlahRumahMakan',
            'sesiTerakhir',
            'prioritas'
        ));
    }
}
