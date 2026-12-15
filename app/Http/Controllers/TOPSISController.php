<?php

namespace App\Http\Controllers;

use App\Models\SesiPerhitungan;
use App\Models\SesiMatriks;
use App\Models\BobotKriteria;
use App\Models\HasilTopsis;
use Illuminate\Support\Facades\DB;

class TOPSISController extends Controller
{
    /**
     * Menampilkan halaman perhitungan TOPSIS.
     */
    public function index(SesiPerhitungan $sesi_perhitungan)
    {
        $sesi = $sesi_perhitungan;
        $this->pastikanAksesSesi($sesi);
        $bolehUbah = $sesi->bolehDiubahOleh(auth()->user());

        // Ambil matriks snapshot berdasarkan sesi.
        $matriks = SesiMatriks::with([
            'destinasi',
            'kriteria',
        ])
            ->where('sesi_id', $sesi->id)
            ->get();

        if ($matriks->isEmpty()) {
            return redirect()
                ->route('sesi-perhitungan.show', $sesi->id)
                ->with('error', 'Snapshot matriks belum tersedia.');
        }

        // Ambil kriteria dari snapshot.
        $kriterias = $matriks
            ->pluck('kriteria')
            ->unique('id')
            ->sortBy('urutan')
            ->values();

        // Ambil bobot hasil AHP.
        $bobotKriteria = BobotKriteria::with('kriteria')
            ->where('sesi_id', $sesi->id)
            ->get()
            ->keyBy('kriteria_id');

        // Ambil informasi konsistensi AHP.
        $konsistensi = DB::table('konsistensi_ahp')
            ->where('sesi_id', $sesi->id)
            ->first();

        // Ambil hasil TOPSIS jika sudah pernah dihitung.
        $hasil = HasilTopsis::with('destinasi')
            ->where('sesi_id', $sesi->id)
            ->orderBy('peringkat')
            ->get();

        return view('topsis.index', compact(
            'sesi',
            'matriks',
            'kriterias',
            'bobotKriteria',
            'konsistensi',
            'hasil',
            'bolehUbah'
        ));
    }

    /**
     * Melakukan perhitungan TOPSIS.
     */
    public function store(SesiPerhitungan $sesi_perhitungan)
    {
        $sesi = $sesi_perhitungan;
        $this->pastikanAksesSesi($sesi, true);

        // 1. Mengambil snapshot matriks.
        $dataMatriks = SesiMatriks::with([
            'destinasi',
            'kriteria',
        ])
            ->where('sesi_id', $sesi->id)
            ->get();

        if ($dataMatriks->isEmpty()) {
            return back()->with(
                'error',
                'Snapshot matriks belum tersedia.'
            );
        }

        // 2. Mengambil kriteria berdasarkan snapshot.
        $kriterias = $dataMatriks
            ->pluck('kriteria')
            ->unique('id')
            ->sortBy('urutan')
            ->values();

        $jumlahKriteria = $kriterias->count();

        if ($jumlahKriteria !== 5) {
            return back()->with(
                'error',
                'TOPSIS membutuhkan tepat 5 kriteria dalam snapshot.'
            );
        }

        // 3. Memeriksa konsistensi AHP.
        $konsistensi = DB::table('konsistensi_ahp')
            ->where('sesi_id', $sesi->id)
            ->first();

        if (!$konsistensi) {
            return back()->with(
                'error',
                'Perhitungan AHP belum dilakukan.'
            );
        }

        if (!$konsistensi->konsisten || (float) $konsistensi->cr > 0.10) {
            return back()->with(
                'error',
                'Nilai CR AHP belum memenuhi batas konsistensi (CR ≤ 0,10). Perbaiki perbandingan AHP terlebih dahulu.'
            );
        }

        // 4. Mengambil bobot AHP.
        $bobotData = BobotKriteria::where('sesi_id', $sesi->id)
            ->get()
            ->keyBy('kriteria_id');

        if ($bobotData->count() !== $jumlahKriteria) {
            return back()->with(
                'error',
                'Bobot AHP belum lengkap untuk seluruh kriteria.'
            );
        }

        $bobot = [];

        foreach ($kriterias as $kriteria) {
            if (!isset($bobotData[$kriteria->id])) {
                return back()->with(
                    'error',
                    'Bobot AHP untuk ' . $kriteria->kode . ' belum tersedia.'
                );
            }

            $bobot[$kriteria->id] =
                (float) $bobotData[$kriteria->id]->bobot;
        }

        // 5. Menyusun matriks keputusan.
        $alternatif = $dataMatriks->groupBy('destinasi_id');

        $jumlahAlternatif = $alternatif->count();

        if ($jumlahAlternatif < 2) {
            return back()->with(
                'error',
                'TOPSIS membutuhkan minimal dua destinasi.'
            );
        }

        $matriks = [];

        foreach ($alternatif as $destinasiId => $baris) {
            foreach ($kriterias as $kriteria) {
                $nilai = $baris->firstWhere(
                    'kriteria_id',
                    $kriteria->id
                );

                if (!$nilai) {
                    return back()->with(
                        'error',
                        'Data snapshot tidak lengkap untuk seluruh destinasi dan kriteria.'
                    );
                }

                $matriks[$destinasiId][$kriteria->id] =
                    (float) $nilai->nilai_olah;
            }
        }

        // 6. Menghitung pembagi normalisasi.
        $pembagi = [];

        foreach ($kriterias as $kriteria) {
            $jumlahKuadrat = 0;

            foreach ($matriks as $baris) {
                $jumlahKuadrat +=
                    pow($baris[$kriteria->id], 2);
            }

            $pembagi[$kriteria->id] =
                sqrt($jumlahKuadrat);

            if ($pembagi[$kriteria->id] <= 0) {
                return back()->with(
                    'error',
                    'Nilai seluruh alternatif untuk ' .
                    $kriteria->kode .
                    ' tidak dapat dinormalisasi.'
                );
            }
        }

        // 7. Normalisasi matriks.
        $normalisasi = [];

        foreach ($matriks as $destinasiId => $baris) {
            foreach ($kriterias as $kriteria) {
                $idKriteria = $kriteria->id;

                $normalisasi[$destinasiId][$idKriteria] =
                    $baris[$idKriteria] / $pembagi[$idKriteria];
            }
        }

        // 8. Menghitung matriks normalisasi terbobot.
        $terbobot = [];

        foreach ($normalisasi as $destinasiId => $baris) {
            foreach ($kriterias as $kriteria) {
                $idKriteria = $kriteria->id;

                $terbobot[$destinasiId][$idKriteria] =
                    $normalisasi[$destinasiId][$idKriteria]
                    * $bobot[$idKriteria];
            }
        }

        // 9. Menentukan solusi ideal positif dan negatif.
        $idealPositif = [];
        $idealNegatif = [];

        foreach ($kriterias as $kriteria) {
            $idKriteria = $kriteria->id;

            $seluruhNilai = array_column(
                $terbobot,
                $idKriteria
            );

            if ($kriteria->jenis === 'benefit') {
                $idealPositif[$idKriteria] =
                    max($seluruhNilai);

                $idealNegatif[$idKriteria] =
                    min($seluruhNilai);
            } else {
                $idealPositif[$idKriteria] =
                    min($seluruhNilai);

                $idealNegatif[$idKriteria] =
                    max($seluruhNilai);
            }
        }

        // 10. Menghitung jarak dan nilai preferensi.
        $hasilPerhitungan = [];

        foreach ($terbobot as $destinasiId => $baris) {
            $jumlahDPlus = 0;
            $jumlahDMinus = 0;

            foreach ($kriterias as $kriteria) {
                $idKriteria = $kriteria->id;

                $jumlahDPlus += pow(
                    $baris[$idKriteria] -
                    $idealPositif[$idKriteria],
                    2
                );

                $jumlahDMinus += pow(
                    $baris[$idKriteria] -
                    $idealNegatif[$idKriteria],
                    2
                );
            }

            $dPlus = sqrt($jumlahDPlus);
            $dMinus = sqrt($jumlahDMinus);

            $penyebut = $dPlus + $dMinus;

            if ($penyebut <= 0) {
                return back()->with(
                    'error',
                    'Nilai preferensi tidak dapat dihitung karena jarak solusi ideal bernilai nol.'
                );
            }

            $preferensi = $dMinus / $penyebut;

            $hasilPerhitungan[] = [
                'sesi_id' => $sesi->id,
                'destinasi_id' => $destinasiId,
                'd_plus' => $dPlus,
                'd_minus' => $dMinus,
                'nilai_preferensi' => $preferensi,
            ];
        }

        // 11. Mengurutkan nilai preferensi tertinggi.
        usort($hasilPerhitungan, function ($a, $b) {
            return $b['nilai_preferensi']
                <=> $a['nilai_preferensi'];
        });

        // 12. Menambahkan peringkat.
        foreach ($hasilPerhitungan as $index => &$hasil) {
            $hasil['peringkat'] = $index + 1;
        }

        unset($hasil);

        // 13. Menyimpan hasil ke database.
        DB::transaction(function () use (
            $sesi,
            $hasilPerhitungan
        ) {
            HasilTopsis::where('sesi_id', $sesi->id)
                ->delete();

            foreach (array_chunk($hasilPerhitungan, 100) as $chunk) {
                HasilTopsis::insert($chunk);
            }
        });

        return redirect()
            ->route('sesi-perhitungan.topsis', $sesi->id)
            ->with(
                'success',
                'Perhitungan TOPSIS berhasil dilakukan dan hasil peringkat telah disimpan.'
            );
    }
}
