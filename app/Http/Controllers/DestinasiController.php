<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DestinasiController extends Controller
{
    public function index(Request $request)
    {
        // 1. Siapkan query
        $query = Destinasi::with('kecamatan');

        // 2. Logika Search (Nama Destinasi, Desa, atau Kecamatan)
        $search = trim($request->search);
        
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(nama) LIKE ?', ['%' . strtolower($search) . '%'])
                  ->orWhereRaw('LOWER(desa) LIKE ?', ['%' . strtolower($search) . '%']) // Bisa cari desa juga
                  ->orWhereHas('kecamatan', function ($kecamatan) use ($search) {
                      $kecamatan->whereRaw('LOWER(nama) LIKE ?', ['%' . strtolower($search) . '%']);
                  });
            });
        }

        // 3. Eksekusi
        $destinasis = $query->orderBy('nama')
            ->paginate(10)
            ->appends(['search' => $search]);

        return view('destinasi.index', compact('destinasis'));
    }

    // Form tambah destinasi
    public function create()
    {
        $kecamatans = Kecamatan::orderBy('nama')->get();

        return view('destinasi.create', compact('kecamatans'));
    }

    // Menyimpan destinasi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'desa' => 'required|string|max:100',
            'kecamatan_id' => 'required|exists:kecamatan,id',
            'kategori' => 'required|in:alam,budaya,buatan',
            'aktif' => 'required|boolean',
            'catatan' => 'nullable|string',
        ], [
            'nama.required' => 'Nama destinasi wajib diisi.',
            'desa.required' => 'Nama desa wajib diisi.',
            'kecamatan_id.required' => 'Kecamatan wajib dipilih.',
            'kecamatan_id.exists' => 'Kecamatan tidak ditemukan.',
            'kategori.required' => 'Kategori destinasi wajib dipilih.',
            'aktif.required' => 'Status destinasi wajib dipilih.',
        ]);

        Destinasi::create($validated);

        return redirect()
            ->route('destinasi.index')
            ->with('success', 'Destinasi wisata berhasil ditambahkan.');
    }

    // Form edit destinasi
    public function edit(Destinasi $destinasi)
    {
        $kecamatans = Kecamatan::orderBy('nama')->get();

        return view('destinasi.edit', compact('destinasi', 'kecamatans'));
    }

    // Memperbarui destinasi
    public function update(Request $request, Destinasi $destinasi)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:150',
            'desa' => 'required|string|max:100',
            'kecamatan_id' => 'required|exists:kecamatan,id',
            'kategori' => 'required|in:alam,budaya,buatan',
            'aktif' => 'required|boolean',
            'catatan' => 'nullable|string',
        ], [
            'nama.required' => 'Nama destinasi wajib diisi.',
            'desa.required' => 'Nama desa wajib diisi.',
            'kecamatan_id.required' => 'Kecamatan wajib dipilih.',
            'kecamatan_id.exists' => 'Kecamatan tidak ditemukan.',
            'kategori.required' => 'Kategori destinasi wajib dipilih.',
            'aktif.required' => 'Status destinasi wajib dipilih.',
        ]);

        $destinasi->update($validated);

        return redirect()
            ->route('destinasi.index')
            ->with('success', 'Destinasi wisata berhasil diperbarui.');
    }

    // Menghapus destinasi
    public function destroy(Destinasi $destinasi)
    {
        // Cegah penghapusan jika sudah digunakan dalam data penilaian/perhitungan
        $digunakan = DB::table('destinasi_data')
                ->where('destinasi_id', $destinasi->id)
                ->exists()
            || DB::table('nilai_kriteria')
                ->where('destinasi_id', $destinasi->id)
                ->exists()
            || DB::table('sesi_matriks')
                ->where('destinasi_id', $destinasi->id)
                ->exists()
            || DB::table('hasil_topsis')
                ->where('destinasi_id', $destinasi->id)
                ->exists();

        if ($digunakan) {
            return redirect()
                ->route('destinasi.index')
                ->with('error', 'Destinasi tidak dapat dihapus karena sudah digunakan dalam data penilaian atau perhitungan.');
        }

        $destinasi->delete();

        return redirect()
            ->route('destinasi.index')
            ->with('success', 'Destinasi wisata berhasil dihapus.');
    }
}
