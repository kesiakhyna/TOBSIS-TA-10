<?php

namespace App\Http\Controllers;

use App\Models\BobotKriteria;
use App\Models\HasilTopsis;
use App\Models\SesiPerhitungan;
use Illuminate\Support\Facades\DB;

class HasilPrioritasController extends Controller
{
    /**
     * Daftar sesi yang sudah punya hasil TOPSIS (milik pengguna + yang dipublikasikan).
     */
    public function index()
    {
        $user = auth()->user();

        $sesiList = SesiPerhitungan::with(['pembuat', 'konsistensi'])
            ->withCount('hasilTopsis')
            ->whereHas('hasilTopsis')
            ->terlihatOleh($user)
            ->orderByDesc('dipublikasikan')
            ->orderByDesc('id')
            ->get();

        if ($sesiList->count() === 1) {
            return redirect()->route('hasil-prioritas.show', $sesiList->first());
        }

        return view('hasil-prioritas.index', compact('sesiList'));
    }

    public function show(SesiPerhitungan $sesi_perhitungan)
    {
        $sesi = $sesi_perhitungan;
        $this->pastikanAksesSesi($sesi);

        [$hasil, $bobot] = $this->dataHasil($sesi);

        if ($hasil->isEmpty()) {
            return redirect()
                ->route('sesi-perhitungan.topsis', $sesi)
                ->with('error', 'Sesi ini belum memiliki hasil TOPSIS. Jalankan perhitungan terlebih dahulu.');
        }

        $sesi->load(['pembuat', 'konsistensi']);

        $perKecamatan = $hasil
            ->groupBy(fn ($h) => $h->destinasi?->kecamatan?->nama ?? '-')
            ->map(fn ($g, $nama) => [
                'kecamatan' => $nama,
                'jumlah' => $g->count(),
                'rata' => round($g->avg(fn ($h) => (float) $h->nilai_preferensi), 4),
                'terbaik' => $g->sortBy('peringkat')->first(),
            ])
            ->sortByDesc('rata')
            ->values();

        return view('hasil-prioritas.show', compact('sesi', 'hasil', 'bobot', 'perKecamatan'));
    }

    /**
     * Versi siap cetak / simpan PDF dari browser (Ctrl+P).
     */
    public function cetak(SesiPerhitungan $sesi_perhitungan)
    {
        $sesi = $sesi_perhitungan;
        $this->pastikanAksesSesi($sesi);

        [$hasil, $bobot] = $this->dataHasil($sesi);

        abort_if($hasil->isEmpty(), 404, 'Hasil TOPSIS belum tersedia.');

        $sesi->load(['pembuat', 'konsistensi']);

        return view('hasil-prioritas.cetak', compact('sesi', 'hasil', 'bobot'));
    }

    /**
     * Admin menandai satu sesi sebagai hasil resmi yang dapat dilihat semua pelanggan.
     */
    public function publikasi(SesiPerhitungan $sesi_perhitungan)
    {
        $sesi = $sesi_perhitungan;

        if (!$sesi->dipublikasikan && !$sesi->hasilTopsis()->exists()) {
            return back()->with('error', 'Sesi tanpa hasil TOPSIS tidak dapat dipublikasikan.');
        }

        DB::transaction(function () use ($sesi) {
            $baru = !$sesi->dipublikasikan;

            // Hanya satu sesi boleh dipublikasikan (sesuai indeks unik di database).
            SesiPerhitungan::where('dipublikasikan', true)->update(['dipublikasikan' => false]);

            if ($baru) {
                $sesi->update(['dipublikasikan' => true]);
            }
        });

        return redirect()->route('hasil-prioritas.show', $sesi)->with('success', $sesi->fresh()->dipublikasikan
            ? 'Sesi dipublikasikan. Pelanggan dapat melihat hasil ini.'
            : 'Publikasi sesi dibatalkan.');
    }

    private function dataHasil(SesiPerhitungan $sesi): array
    {
        $hasil = HasilTopsis::with('destinasi.kecamatan')
            ->where('sesi_id', $sesi->id)
            ->orderBy('peringkat')
            ->get();

        $bobot = BobotKriteria::with('kriteria')
            ->where('sesi_id', $sesi->id)
            ->get()
            ->sortBy(fn ($b) => $b->kriteria?->urutan)
            ->values();

        return [$hasil, $bobot];
    }
}
