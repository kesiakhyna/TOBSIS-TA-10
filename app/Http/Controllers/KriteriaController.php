<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KriteriaController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::orderBy('urutan')->get();

        return view('kriteria.index', compact('kriterias'));
    }

    public function create()
    {
        return view('kriteria.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateKriteria($request);

        Kriteria::create($validated);

        return redirect()->route('kriteria.index')
            ->with('success', 'Data kriteria berhasil ditambahkan.');
    }

    public function edit(Kriteria $kriteria)
    {
        return view('kriteria.edit', compact('kriteria'));
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $validated = $this->validateKriteria($request, $kriteria->id);

        $kriteria->update($validated);

        return redirect()->route('kriteria.index')
            ->with('success', 'Data kriteria berhasil diperbarui.');
    }

    public function toggleStatus(Kriteria $kriteria)
    {
        $kriteria->update([
            'aktif' => !$kriteria->aktif,
        ]);

        $pesan = $kriteria->aktif
            ? 'Kriteria berhasil diaktifkan.'
            : 'Kriteria berhasil dinonaktifkan.';

        return redirect()->route('kriteria.index')->with('success', $pesan);
    }

    private function validateKriteria(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'kode' => [
                'required',
                'string',
                'max:10',
                Rule::unique('kriteria', 'kode')->ignore($id),
            ],
            'nama' => 'required|string|max:100',
            'indikator' => 'required|string',
            'satuan' => 'nullable|string|max:50',
            'jenis' => 'required|in:benefit,cost',
            'transformasi' => 'required|in:none,log,rating_terbobot',
            'sumber_data' => 'nullable|string|max:255',
            'urutan' => 'required|integer|min:1',
            'aktif' => 'required|boolean',
        ], [
            'kode.required' => 'Kode kriteria wajib diisi.',
            'kode.unique' => 'Kode kriteria sudah digunakan.',
            'nama.required' => 'Nama kriteria wajib diisi.',
            'indikator.required' => 'Indikator kriteria wajib diisi.',
            'jenis.required' => 'Jenis kriteria wajib dipilih.',
            'transformasi.required' => 'Transformasi data wajib dipilih.',
            'urutan.required' => 'Urutan kriteria wajib diisi.',
        ]);
    }
}
