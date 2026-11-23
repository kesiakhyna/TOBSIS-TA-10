<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\DestinasiData;
use App\Models\Kriteria;
use App\Models\NilaiKriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PenilaianController extends Controller
{
    public function index()
    {
        $destinasis = Destinasi::with([
            'kecamatan.dataPendukung',
            'data',
            'nilaiKriteria.kriteria',
        ])
            ->orderBy('nama')
            ->paginate(10);

        return view('penilaian.index', compact('destinasis'));
    }

    public function create()
    {
        // Hanya tampilkan destinasi aktif yang belum memiliki
        // data penilaian C1-C3.
        $destinasis = Destinasi::with('kecamatan')
            ->where('aktif', true)
            ->whereDoesntHave('data')
            ->whereDoesntHave('nilaiKriteria', function ($query) {
                $query->whereHas('kriteria', function ($kriteria) {
                    $kriteria->where('kode', 'C3');
                });
            })
            ->orderBy('nama')
            ->get();

        return view('penilaian.create', compact('destinasis'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePenilaian($request);

        $kriteriaC3 = Kriteria::where('kode', 'C3')
            ->where('aktif', true)
            ->firstOrFail();

        DB::transaction(function () use ($validated, $kriteriaC3) {

            DestinasiData::updateOrCreate(
                [
                    'destinasi_id' => $validated['destinasi_id'],
                ],
                [
                    'rating' => $validated['rating'],
                    'jumlah_ulasan' => $validated['jumlah_ulasan'],
                    'sumber_rating' => $validated['sumber_rating'],
                    'tanggal_akses' => $validated['tanggal_akses'],
                ]
            );

            NilaiKriteria::updateOrCreate(
                [
                    'destinasi_id' => $validated['destinasi_id'],
                    'kriteria_id' => $kriteriaC3->id,
                ],
                [
                    'nilai_mentah' => $validated['jarak'],
                    'tahun_data' => $validated['tahun_data'],
                    'sumber' => $validated['sumber_data'],
                ]
            );
        });

        return redirect()
            ->route('penilaian.index')
            ->with('success', 'Data penilaian destinasi berhasil disimpan.');
    }


    public function edit(Destinasi $penilaian)
    {
        // Nama parameter $penilaian harus sama dengan
        // parameter {penilaian} pada route.
        $destinasi = $penilaian;

        $destinasi->load([
            'kecamatan',
            'data',
            'nilaiKriteria.kriteria',
        ]);

        return view('penilaian.edit', compact('destinasi'));
    }

    public function update(Request $request, Destinasi $penilaian)
    {
        $destinasi = $penilaian;

        $validated = $this->validatePenilaian($request, $destinasi);

        $kriteriaC3 = Kriteria::where('kode', 'C3')
            ->where('aktif', true)
            ->firstOrFail();

        DB::transaction(function () use ($validated, $destinasi, $kriteriaC3) {

            DestinasiData::updateOrCreate(
                [
                    'destinasi_id' => $destinasi->id,
                ],
                [
                    'rating' => $validated['rating'],
                    'jumlah_ulasan' => $validated['jumlah_ulasan'],
                    'sumber_rating' => $validated['sumber_rating'],
                    'tanggal_akses' => $validated['tanggal_akses'],
                ]
            );

            NilaiKriteria::updateOrCreate(
                [
                    'destinasi_id' => $destinasi->id,
                    'kriteria_id' => $kriteriaC3->id,
                ],
                [
                    'nilai_mentah' => $validated['jarak'],
                    'tahun_data' => $validated['tahun_data'],
                    'sumber' => $validated['sumber_data'],
                ]
            );
        });

        return redirect()
            ->route('penilaian.index')
            ->with('success', 'Data penilaian destinasi berhasil diperbarui.');
    }


    private function validatePenilaian(
        Request $request,
        ?Destinasi $destinasi = null
    ): array {

        $destinasiRule = $destinasi
            ? [
                'required',
                'integer',
                Rule::in([$destinasi->id]),
            ]
            : [
                'required',
                'integer',
                Rule::exists('destinasi', 'id')
                    ->where('aktif', true),
            ];

        return $request->validate([
            'destinasi_id' => $destinasiRule,

            'rating' => [
                'required',
                'numeric',
                'between:1,5',
            ],

            'jumlah_ulasan' => [
                'required',
                'integer',
                'min:0',
            ],

            'sumber_rating' => [
                'required',
                'string',
                'max:150',
            ],

            'tanggal_akses' => [
                'required',
                'date',
            ],

            'jarak' => [
                'required',
                'numeric',
                'gt:0',
            ],

            'tahun_data' => [
                'required',
                'integer',
                'min:2000',
                'max:2100',
            ],

            'sumber_data' => [
                'required',
                'string',
                'max:150',
            ],
        ], [
            'destinasi_id.required' => 'Destinasi wajib dipilih.',
            'destinasi_id.exists' => 'Destinasi tidak ditemukan atau sudah dinonaktifkan.',

            'rating.required' => 'Rating wajib diisi.',
            'rating.between' => 'Rating harus berada di antara 1 sampai 5.',

            'jumlah_ulasan.required' => 'Jumlah ulasan wajib diisi.',
            'jumlah_ulasan.min' => 'Jumlah ulasan tidak boleh negatif.',

            'sumber_rating.required' => 'Sumber rating wajib diisi.',
            'tanggal_akses.required' => 'Tanggal akses data wajib diisi.',

            'jarak.required' => 'Jarak tempuh wajib diisi.',
            'jarak.gt' => 'Jarak tempuh harus lebih besar dari 0 km.',

            'tahun_data.required' => 'Tahun data wajib diisi.',
            'sumber_data.required' => 'Sumber data jarak wajib diisi.',
        ]);
    }
}
