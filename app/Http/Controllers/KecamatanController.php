<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use Illuminate\Http\Request;

class KecamatanController extends Controller
{
    public function index()
    {
        $kecamatans = Kecamatan::orderBy('nama')
            ->paginate(10);

        return view('kecamatan.index', compact('kecamatans'));
    }

    public function create()
    {
        return view('kecamatan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:60|unique:kecamatan,nama',
        ], [
            'nama.required' => 'Nama kecamatan wajib diisi.',
            'nama.unique' => 'Kecamatan tersebut sudah terdaftar.',
            'nama.max' => 'Nama kecamatan maksimal 60 karakter.',
        ]);

        Kecamatan::create($validated);

        return redirect()
            ->route('kecamatan.index')
            ->with('success', 'Data kecamatan berhasil ditambahkan.');
    }

    public function edit(Kecamatan $kecamatan)
    {
        return view('kecamatan.edit', compact('kecamatan'));
    }

    public function update(Request $request, Kecamatan $kecamatan)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:60|unique:kecamatan,nama,' . $kecamatan->id,
        ], [
            'nama.required' => 'Nama kecamatan wajib diisi.',
            'nama.unique' => 'Kecamatan tersebut sudah terdaftar.',
            'nama.max' => 'Nama kecamatan maksimal 60 karakter.',
        ]);

        $kecamatan->update($validated);

        return redirect()
            ->route('kecamatan.index')
            ->with('success', 'Data kecamatan berhasil diperbarui.');
    }

    public function destroy(Kecamatan $kecamatan)
    {
        if ($kecamatan->destinasi()->exists()) {
            return redirect()
                ->route('kecamatan.index')
                ->with('error', 'Kecamatan tidak dapat dihapus karena masih memiliki data destinasi wisata.');
        }

        $kecamatan->delete();

        return redirect()
            ->route('kecamatan.index')
            ->with('success', 'Data kecamatan berhasil dihapus.');
    }
}