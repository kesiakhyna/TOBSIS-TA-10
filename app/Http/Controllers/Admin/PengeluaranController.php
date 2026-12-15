<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PengeluaranController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');

        $pengeluaran = Pengeluaran::with('pencatat')
            ->when($kategori, fn ($q) => $q->where('kategori', $kategori))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $totalPerKategori = Pengeluaran::selectRaw('kategori, SUM(nominal) AS total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        return view('admin.pengeluaran.index', compact('pengeluaran', 'kategori', 'totalPerKategori'));
    }

    public function create()
    {
        return view('admin.pengeluaran.create', ['pengeluaran' => new Pengeluaran(['tanggal' => now()])]);
    }

    public function store(Request $request)
    {
        $validated = $this->validasi($request);

        if ($request->hasFile('bukti')) {
            $validated['bukti'] = $request->file('bukti')->store('bukti-pengeluaran', 'local');
        }

        $validated['dicatat_oleh'] = $request->user()->id;

        Pengeluaran::create($validated);

        return redirect()
            ->route('admin.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil dicatat.');
    }

    public function edit(Pengeluaran $pengeluaran)
    {
        return view('admin.pengeluaran.edit', compact('pengeluaran'));
    }

    public function update(Request $request, Pengeluaran $pengeluaran)
    {
        $validated = $this->validasi($request);

        if ($request->hasFile('bukti')) {
            if ($pengeluaran->bukti) {
                Storage::disk('local')->delete($pengeluaran->bukti);
            }
            $validated['bukti'] = $request->file('bukti')->store('bukti-pengeluaran', 'local');
        } else {
            unset($validated['bukti']);
        }

        $pengeluaran->update($validated);

        return redirect()
            ->route('admin.pengeluaran.index')
            ->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Pengeluaran $pengeluaran)
    {
        if ($pengeluaran->bukti) {
            Storage::disk('local')->delete($pengeluaran->bukti);
        }

        $pengeluaran->delete();

        return redirect()
            ->route('admin.pengeluaran.index')
            ->with('success', 'Pengeluaran dihapus.');
    }

    public function bukti(Pengeluaran $pengeluaran)
    {
        if (!$pengeluaran->bukti || !Storage::disk('local')->exists($pengeluaran->bukti)) {
            abort(404, 'Bukti pengeluaran tidak ditemukan.');
        }

        return Storage::disk('local')->response($pengeluaran->bukti);
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'kategori' => ['required', Rule::in(array_keys(Pengeluaran::KATEGORI))],
            'uraian' => ['required', 'string', 'max:150'],
            'nominal' => ['required', 'integer', 'min:1'],
            'bukti' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'tanggal.required' => 'Tanggal wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
            'kategori.required' => 'Pilih kategori sesuai RAB.',
            'uraian.required' => 'Uraian pengeluaran wajib diisi (contoh: Sewa hosting 1 bulan).',
            'nominal.required' => 'Nominal wajib diisi.',
            'nominal.min' => 'Nominal harus lebih dari 0.',
            'bukti.mimes' => 'Bukti harus berupa JPG, PNG, atau PDF.',
            'bukti.max' => 'Ukuran bukti maksimal 2 MB.',
        ]);
    }
}
