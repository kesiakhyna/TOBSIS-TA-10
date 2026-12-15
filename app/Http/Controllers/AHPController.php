<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\SesiPerhitungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AHPController extends Controller
{
    public function index(SesiPerhitungan $sesi_perhitungan)
    {
        $sesi = $sesi_perhitungan;
        $this->pastikanAksesSesi($sesi);
        $bolehUbah = $sesi->bolehDiubahOleh(auth()->user());

        // Ambil kriteria aktif berdasarkan ID agar urutan
        // perbandingan dan penyimpanan selalu konsisten.
        $kriterias = Kriteria::where('aktif', true)
            ->orderBy('id')
            ->get();

        if ($kriterias->count() !== 5) {
            return redirect()
                ->route('sesi-perhitungan.show', $sesi->id)
                ->with('error', 'Perhitungan AHP membutuhkan tepat 5 kriteria aktif (C1-C5).');
        }

        $pairs = [];

        for ($i = 0; $i < $kriterias->count(); $i++) {
            for ($j = $i + 1; $j < $kriterias->count(); $j++) {
                $kriteriaI = $kriterias[$i];
                $kriteriaJ = $kriterias[$j];

                $pairs[] = [
                    'kriteria_i' => $kriteriaI,
                    'kriteria_j' => $kriteriaJ,
                    'key' => $kriteriaI->id . '_' . $kriteriaJ->id,
                ];
            }
        }

        $perbandingan = DB::table('perbandingan_ahp')
            ->where('sesi_id', $sesi->id)
            ->get()
            ->keyBy(function ($item) {
                return $item->kriteria_i . '_' . $item->kriteria_j;
            });

        $hasilBobot = DB::table('bobot_kriteria')
            ->join('kriteria', 'bobot_kriteria.kriteria_id', '=', 'kriteria.id')
            ->where('bobot_kriteria.sesi_id', $sesi->id)
            ->select(
                'kriteria.kode',
                'kriteria.nama',
                'bobot_kriteria.bobot'
            )
            ->orderBy('kriteria.id')
            ->get();

        $konsistensi = DB::table('konsistensi_ahp')
            ->where('sesi_id', $sesi->id)
            ->first();

        return view('ahp.index', compact(
            'sesi',
            'kriterias',
            'pairs',
            'perbandingan',
            'hasilBobot',
            'konsistensi',
            'bolehUbah'
        ));
    }

    public function store(Request $request, SesiPerhitungan $sesi_perhitungan)
    {
        $sesi = $sesi_perhitungan;
        $this->pastikanAksesSesi($sesi, true);

        $kriterias = Kriteria::where('aktif', true)
            ->orderBy('id')
            ->get();

        if ($kriterias->count() !== 5) {
            return back()->with('error', 'Perhitungan AHP membutuhkan tepat 5 kriteria aktif.');
        }

        $jumlahPasangan = ($kriterias->count() * ($kriterias->count() - 1)) / 2;

        // Nilai skala Saaty beserta nilai kebalikannya.
        $skalaSaaty = [
            '0.111111',
            '0.125000',
            '0.142857',
            '0.166667',
            '0.200000',
            '0.250000',
            '0.333333',
            '0.500000',
            '1.000000',
            '2.000000',
            '3.000000',
            '4.000000',
            '5.000000',
            '6.000000',
            '7.000000',
            '8.000000',
            '9.000000',
        ];

        $validated = $request->validate([
            'penilai' => [
                'required',
                'string',
                'max:100',
            ],
            'nilai' => [
                'required',
                'array',
                'size:' . $jumlahPasangan,
            ],
            'nilai.*' => [
                'required',
                Rule::in($skalaSaaty),
            ],
        ], [
            'penilai.required' => 'Nama pakar wajib diisi.',
            'nilai.required' => 'Semua perbandingan wajib diisi.',
            'nilai.size' => 'Jumlah perbandingan tidak lengkap.',
            'nilai.*.required' => 'Semua nilai perbandingan wajib dipilih.',
            'nilai.*.in' => 'Nilai perbandingan tidak sesuai skala Saaty.',
        ]);

        $n = $kriterias->count();

        // Matriks perbandingan awal.
        $matriks = [];

        foreach ($kriterias as $i => $kriteriaI) {
            foreach ($kriterias as $j => $kriteriaJ) {
                $matriks[$i][$j] = ($i === $j) ? 1.0 : 0.0;
            }
        }

        $dataPerbandingan = [];

        for ($i = 0; $i < $n; $i++) {
            for ($j = $i + 1; $j < $n; $j++) {
                $kriteriaI = $kriterias[$i];
                $kriteriaJ = $kriterias[$j];

                $key = $kriteriaI->id . '_' . $kriteriaJ->id;

                $nilai = (float) $validated['nilai'][$key];

                // Nilai kebalikan otomatis.
                $matriks[$i][$j] = $nilai;
                $matriks[$j][$i] = 1 / $nilai;

                $dataPerbandingan[] = [
                    'sesi_id' => $sesi->id,
                    'penilai' => $validated['penilai'],
                    'kriteria_i' => $kriteriaI->id,
                    'kriteria_j' => $kriteriaJ->id,
                    'nilai' => $nilai,
                ];
            }
        }

        // Geometric Mean setiap baris.
        $geometricMean = [];
        $totalGeometricMean = 0;

        for ($i = 0; $i < $n; $i++) {
            $produk = 1.0;

            for ($j = 0; $j < $n; $j++) {
                $produk *= $matriks[$i][$j];
            }

            $geometricMean[$i] = pow($produk, 1 / $n);
            $totalGeometricMean += $geometricMean[$i];
        }

        // Normalisasi menjadi bobot prioritas.
        $bobot = [];

        for ($i = 0; $i < $n; $i++) {
            $bobot[$i] = $geometricMean[$i] / $totalGeometricMean;
        }

        // Menghitung Aw.
        $hasilAw = [];

        for ($i = 0; $i < $n; $i++) {
            $jumlah = 0;

            for ($j = 0; $j < $n; $j++) {
                $jumlah += $matriks[$i][$j] * $bobot[$j];
            }

            $hasilAw[$i] = $jumlah;
        }

        // Lambda Max.
        $jumlahLambda = 0;

        for ($i = 0; $i < $n; $i++) {
            $jumlahLambda += $hasilAw[$i] / $bobot[$i];
        }

        $lambdaMax = $jumlahLambda / $n;

        // Consistency Index.
        $ci = ($lambdaMax - $n) / ($n - 1);

        // Menghindari nilai negatif sangat kecil akibat presisi komputer.
        $ci = max(0, $ci);

        // Random Index untuk n = 5.
        $ri = 1.12;

        // Consistency Ratio.
        $cr = $ci / $ri;

        $konsisten = $cr <= 0.10;

        DB::transaction(function () use (
            $sesi,
            $dataPerbandingan,
            $kriterias,
            $bobot,
            $lambdaMax,
            $ci,
            $cr,
            $konsisten,
            $validated
        ) {
            // Satu set penilaian pakar untuk satu sesi.
            DB::table('perbandingan_ahp')
                ->where('sesi_id', $sesi->id)
                ->delete();

            DB::table('perbandingan_ahp')->insert($dataPerbandingan);

            // Ganti bobot hasil perhitungan sebelumnya.
            DB::table('bobot_kriteria')
                ->where('sesi_id', $sesi->id)
                ->delete();

            $dataBobot = [];

            foreach ($kriterias as $i => $kriteria) {
                $dataBobot[] = [
                    'sesi_id' => $sesi->id,
                    'kriteria_id' => $kriteria->id,
                    'bobot' => $bobot[$i],
                ];
            }

            DB::table('bobot_kriteria')->insert($dataBobot);

            // [BARU - Minggu 14] Bobot berubah, maka hasil TOPSIS lama tidak berlaku lagi.
            DB::table('hasil_topsis')
                ->where('sesi_id', $sesi->id)
                ->delete();

            DB::table('konsistensi_ahp')->updateOrInsert(
                ['sesi_id' => $sesi->id],
                [
                    'lambda_max' => $lambdaMax,
                    'ci' => $ci,
                    'cr' => $cr,
                    'konsisten' => $konsisten,
                ]
            );
        });

        return redirect()
            ->route('sesi-perhitungan.ahp', $sesi->id)
            ->with(
                'success',
                $konsisten
                    ? 'Perhitungan AHP berhasil. Penilaian pakar konsisten.'
                    : 'Perhitungan AHP berhasil, tetapi penilaian belum konsisten. Silakan periksa kembali perbandingan.'
            );
    }
}
