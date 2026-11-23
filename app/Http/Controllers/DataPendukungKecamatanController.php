<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\DataPendukungKecamatan;
use Illuminate\Http\Request;

class DataPendukungKecamatanController extends Controller
{
    /**
     * Menampilkan seluruh data pendukung kecamatan.
     */
    public function index()
    {
        $kecamatans = Kecamatan::with('dataPendukung')
            ->withCount('destinasi')
            ->orderBy('nama')
            ->paginate(10);

        $jumlahBelumDiinput = Kecamatan::whereDoesntHave('dataPendukung')
            ->count();

        return view(
            'pendukung-kecamatan.index',
            compact('kecamatans', 'jumlahBelumDiinput')
        );
    }

    /**
     * Form tambah data pendukung kecamatan.
     */
    public function create()
    {
        // Hanya kecamatan yang belum memiliki data pendukung.
        $kecamatans = Kecamatan::whereDoesntHave('dataPendukung')
            ->orderBy('nama')
            ->get();

        return view(
            'pendukung-kecamatan.create',
            compact('kecamatans')
        );
    }

    /**
     * Menyimpan data pendukung kecamatan.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kecamatan_id' => [
                'required',
                'integer',
                'exists:kecamatan,id',
                'unique:data_pendukung_kecamatan,kecamatan_id',
            ],

            'jumlah_kamar' => [
                'required',
                'integer',
                'min:0',
            ],

            'jumlah_rumah_makan' => [
                'required',
                'integer',
                'min:0',
            ],

            'tahun_data' => [
                'required',
                'integer',
                'min:2000',
                'max:2100',
            ],

            'sumber' => [
                'required',
                'string',
                'max:150',
            ],
        ], [
            'kecamatan_id.required' => 'Kecamatan wajib dipilih.',
            'kecamatan_id.exists' => 'Kecamatan tidak ditemukan.',
            'kecamatan_id.unique' => 'Data pendukung untuk kecamatan ini sudah tersedia.',

            'jumlah_kamar.required' => 'Jumlah kamar wajib diisi.',
            'jumlah_kamar.min' => 'Jumlah kamar tidak boleh negatif.',

            'jumlah_rumah_makan.required' => 'Jumlah rumah makan wajib diisi.',
            'jumlah_rumah_makan.min' => 'Jumlah rumah makan tidak boleh negatif.',

            'tahun_data.required' => 'Tahun data wajib diisi.',
            'sumber.required' => 'Sumber data wajib diisi.',
        ]);

        DataPendukungKecamatan::create($validated);

        return redirect()
            ->route('pendukung-kecamatan.index')
            ->with('success', 'Data pendukung kecamatan berhasil ditambahkan.');
    }

    /**
     * Form edit data pendukung kecamatan.
     */
    public function edit(DataPendukungKecamatan $pendukung_kecamatan)
    {
        $pendukung_kecamatan->load('kecamatan');

        return view(
            'pendukung-kecamatan.edit',
            compact('pendukung_kecamatan')
        );
    }

    /**
     * Memperbarui data pendukung kecamatan.
     */
    public function update(
        Request $request,
        DataPendukungKecamatan $pendukung_kecamatan
    ) {
        $validated = $request->validate([
            'jumlah_kamar' => [
                'required',
                'integer',
                'min:0',
            ],

            'jumlah_rumah_makan' => [
                'required',
                'integer',
                'min:0',
            ],

            'tahun_data' => [
                'required',
                'integer',
                'min:2000',
                'max:2100',
            ],

            'sumber' => [
                'required',
                'string',
                'max:150',
            ],
        ], [
            'jumlah_kamar.required' => 'Jumlah kamar wajib diisi.',
            'jumlah_kamar.min' => 'Jumlah kamar tidak boleh negatif.',

            'jumlah_rumah_makan.required' => 'Jumlah rumah makan wajib diisi.',
            'jumlah_rumah_makan.min' => 'Jumlah rumah makan tidak boleh negatif.',

            'tahun_data.required' => 'Tahun data wajib diisi.',
            'sumber.required' => 'Sumber data wajib diisi.',
        ]);

        $pendukung_kecamatan->update($validated);

        return redirect()
            ->route('pendukung-kecamatan.index')
            ->with('success', 'Data pendukung kecamatan berhasil diperbarui.');
    }
}
