<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Kriteria;
use App\Models\SesiMatriks;
use App\Models\SesiPerhitungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SesiPerhitunganController extends Controller
{
    /**
     * Daftar seluruh sesi perhitungan.
     */
    public function index()
    {
        // [BARU - Minggu 14] Pelanggan hanya melihat sesi miliknya
        // dan sesi yang dipublikasikan tim; admin melihat semua.
        $sesi = SesiPerhitungan::withCount('matriks')
            ->with(['pembuat', 'konsistensi'])
            ->withCount('hasilTopsis')
            ->terlihatOleh(auth()->user())
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('sesi-perhitungan.index', compact('sesi'));
    }

    /**
     * Form membuat sesi baru.
     */
    public function create()
    {
        $jumlahDestinasi = Destinasi::where('aktif', true)->count();

        return view(
            'sesi-perhitungan.create',
            compact('jumlahDestinasi')
        );
    }

    /**
     * Simpan sesi dan bentuk snapshot matriks C1-C5.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
            ],
            'catatan' => [
                'nullable',
                'string',
            ],
            'ambang_ulasan' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $destinasiList = Destinasi::with([
            'data',
            'nilaiKriteria',
            'kecamatan.dataPendukung',
        ])
            ->where('aktif', true)
            ->orderBy('nama')
            ->get();

        if ($destinasiList->isEmpty()) {
            throw ValidationException::withMessages([
                'nama' => 'Belum ada destinasi wisata aktif untuk dihitung.',
            ]);
        }

        // Ambil lima kriteria aktif berdasarkan kode.
        $kriteriaList = Kriteria::whereIn('kode', [
            'C1', 'C2', 'C3', 'C4', 'C5',
        ])
            ->where('aktif', true)
            ->get()
            ->keyBy('kode');

        foreach (['C1', 'C2', 'C3', 'C4', 'C5'] as $kode) {
            if (!$kriteriaList->has($kode)) {
                throw ValidationException::withMessages([
                    'nama' => "Kriteria {$kode} belum tersedia atau sedang tidak aktif.",
                ]);
            }
        }

        /*
         * Validasi kelengkapan data setiap destinasi.
         */
        $masalah = [];

        foreach ($destinasiList as $destinasi) {
            $dataRating = $destinasi->data;

            if (
                !$dataRating ||
                $dataRating->rating === null ||
                $dataRating->jumlah_ulasan === null
            ) {
                $masalah[] = "{$destinasi->nama}: data rating atau jumlah ulasan belum lengkap.";
            }

            $nilaiC3 = $destinasi->nilaiKriteria
                ->firstWhere('kriteria_id', $kriteriaList['C3']->id);

            if (!$nilaiC3 || (float) $nilaiC3->nilai_mentah < 0) {
                $masalah[] = "{$destinasi->nama}: jarak tempuh C3 belum diisi atau tidak valid.";
            }

            $dataPendukung = $destinasi->kecamatan?->dataPendukung;

            if (!$dataPendukung) {
                $namaKecamatan = $destinasi->kecamatan?->nama ?? 'Kecamatan tidak diketahui';

                $masalah[] = "{$destinasi->nama}: data C4 dan C5 untuk Kecamatan {$namaKecamatan} belum tersedia.";
            }
        }

        if (!empty($masalah)) {
            throw ValidationException::withMessages([
                'nama' => array_slice($masalah, 0, 15),
            ]);
        }

        /*
         * Rata-rata rating untuk parameter C pada Weighted Rating.
         */
        $rataRataRating = $destinasiList->avg(function ($destinasi) {
            return (float) $destinasi->data->rating;
        });

        $ambangUlasan = (int) $validated['ambang_ulasan'];

        DB::transaction(function () use (
            $validated,
            $destinasiList,
            $kriteriaList,
            $rataRataRating,
            $ambangUlasan
        ) {
            // Buat sesi.
            $sesi = SesiPerhitungan::create([
                'nama' => $validated['nama'],
                'catatan' => $validated['catatan'] ?? null,
                'dibuat_oleh' => auth()->id(),
                'ambang_ulasan' => $ambangUlasan,
                'rata_rata_rating' => round($rataRataRating, 3),
                'dipublikasikan' => false,
            ]);

            $matriks = [];

            foreach ($destinasiList as $destinasi) {
                $dataRating = $destinasi->data;
                $dataPendukung = $destinasi->kecamatan->dataPendukung;

                $nilaiC3 = $destinasi->nilaiKriteria
                    ->firstWhere('kriteria_id', $kriteriaList['C3']->id);

                $rating = (float) $dataRating->rating;
                $jumlahUlasan = (int) $dataRating->jumlah_ulasan;

                // C1: Weighted Rating.
                $nilaiC1 = (
                    ($jumlahUlasan / ($jumlahUlasan + $ambangUlasan)) * $rating
                ) + (
                    ($ambangUlasan / ($jumlahUlasan + $ambangUlasan)) * $rataRataRating
                );

                // C2: Logaritma natural dari 1 + jumlah ulasan.
                $nilaiC2 = log(1 + $jumlahUlasan);

                // C3: Jarak tempuh jalan raya.
                $nilaiC3Mentah = (float) $nilaiC3->nilai_mentah;

                // C4 dan C5: Data pendukung tingkat kecamatan.
                $nilaiC4 = (float) $dataPendukung->jumlah_kamar;
                $nilaiC5 = (float) $dataPendukung->jumlah_rumah_makan;

                $tahunRating = $dataRating->tanggal_akses
                    ? (int) substr((string) $dataRating->tanggal_akses, 0, 4)
                    : null;

                $nilaiC3Sumber = $nilaiC3->sumber;
                $nilaiC3Tahun = $nilaiC3->tahun_data;

                $dataKriteria = [
                    'C1' => [
                        'mentah' => $rating,
                        'olah' => $nilaiC1,
                        'sumber' => $dataRating->sumber_rating,
                        'tahun' => $tahunRating,
                    ],
                    'C2' => [
                        'mentah' => $jumlahUlasan,
                        'olah' => $nilaiC2,
                        'sumber' => $dataRating->sumber_rating,
                        'tahun' => $tahunRating,
                    ],
                    'C3' => [
                        'mentah' => $nilaiC3Mentah,
                        'olah' => $nilaiC3Mentah,
                        'sumber' => $nilaiC3Sumber,
                        'tahun' => $nilaiC3Tahun,
                    ],
                    'C4' => [
                        'mentah' => $nilaiC4,
                        'olah' => $nilaiC4,
                        'sumber' => $dataPendukung->sumber,
                        'tahun' => $dataPendukung->tahun_data,
                    ],
                    'C5' => [
                        'mentah' => $nilaiC5,
                        'olah' => $nilaiC5,
                        'sumber' => $dataPendukung->sumber,
                        'tahun' => $dataPendukung->tahun_data,
                    ],
                ];

                foreach ($dataKriteria as $kode => $nilai) {
                    $kriteria = $kriteriaList[$kode];

                    $matriks[] = [
                        'sesi_id' => $sesi->id,
                        'destinasi_id' => $destinasi->id,
                        'kriteria_id' => $kriteria->id,
                        'jenis' => $kriteria->jenis,
                        'nilai_mentah' => $nilai['mentah'],
                        'nilai_olah' => $nilai['olah'],
                        'tahun_data' => $nilai['tahun'],
                        'sumber' => $nilai['sumber'],
                    ];
                }
            }

            // Simpan seluruh snapshot sekaligus.
            SesiMatriks::insert($matriks);
        });

        return redirect()
            ->route('sesi-perhitungan.index')
            ->with('success', 'Sesi perhitungan dan snapshot matriks berhasil dibuat.');
    }

    /**
     * [BARU - Minggu 14] Pintasan menu Perhitungan AHP / TOPSIS:
     * buka sesi terakhir milik pengguna (bukan sesi milik pelanggan lain).
     */
    public function bukaTerakhir(string $tujuan)
    {
        $user = auth()->user();

        $sesi = SesiPerhitungan::query()
            ->when(!$user->isAdmin(), fn ($q) => $q->where('dibuat_oleh', $user->id))
            ->latest('id')
            ->first();

        if (!$sesi) {
            return redirect()
                ->route('sesi-perhitungan.index')
                ->with('error', 'Buat sesi perhitungan terlebih dahulu.');
        }

        return redirect()->route(
            $tujuan === 'topsis' ? 'sesi-perhitungan.topsis' : 'sesi-perhitungan.ahp',
            $sesi->id
        );
    }

    /**
     * Detail sesi dan matriks keputusan.
     */
    public function show(SesiPerhitungan $sesi_perhitungan)
    {
        $sesi = $sesi_perhitungan;
        $this->pastikanAksesSesi($sesi);

        $matriks = SesiMatriks::with([
            'destinasi.kecamatan',
            'kriteria',
        ])
            ->where('sesi_id', $sesi->id)
            ->orderBy('destinasi_id')
            ->orderBy('kriteria_id')
            ->get()
            ->groupBy('destinasi_id');

        return view(
            'sesi-perhitungan.show',
            compact('sesi', 'matriks')
        );
    }
}
