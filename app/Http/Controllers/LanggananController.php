<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class LanggananController extends Controller
{
    /**
     * Status langganan, pilihan paket, dan riwayat pesanan pelanggan.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        $paket = Paket::where('aktif', true)->orderBy('urutan')->get();

        $riwayat = $user->pesanan()
            ->with(['paket', 'feedback'])
            ->orderByDesc('tanggal_pesan')
            ->get();

        $pesananBerjalan = $riwayat->first(fn ($p) => in_array($p->status, ['menunggu_pembayaran', 'menunggu_verifikasi']));

        return view('langganan.index', [
            'paket' => $paket,
            'riwayat' => $riwayat,
            'langgananAktif' => $user->langgananAktif(),
            'berakhirTerakhir' => $user->berakhirTerakhir(),
            'pernahBerlangganan' => $user->pernahBerlangganan(),
            'pesananBerjalan' => $pesananBerjalan,
        ]);
    }

    /**
     * Ringkasan pesanan sebelum dikonfirmasi.
     */
    public function checkout(Request $request)
    {
        $user = $request->user();

        $paket = Paket::where('kode', $request->query('paket'))
            ->where('aktif', true)
            ->first();

        if (!$paket) {
            return redirect()
                ->route('langganan.index')
                ->with('error', 'Silakan pilih paket terlebih dahulu.');
        }

        if (!$paket->bolehDibeliOleh($user)) {
            return redirect()
                ->route('langganan.index')
                ->with('error', 'Promo perpanjangan hanya untuk pelanggan yang sudah pernah berlangganan. Silakan pilih paket 1 bulan atau 3 bulan.');
        }

        $pesananBerjalan = $user->pesanan()
            ->whereIn('status', ['menunggu_pembayaran', 'menunggu_verifikasi'])
            ->first();

        if ($pesananBerjalan) {
            return redirect()
                ->route('langganan.show', $pesananBerjalan)
                ->with('error', 'Anda masih punya pesanan yang belum selesai. Selesaikan atau batalkan pesanan ini terlebih dahulu.');
        }

        return view('langganan.checkout', [
            'paket' => $paket,
            'rekening' => $this->rekening(),
            'berakhirTerakhir' => $user->berakhirTerakhir(),
        ]);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'paket_id' => ['required', 'integer', Rule::exists('paket', 'id')->where('aktif', true)],
            'metode_bayar' => ['required', 'string', 'max:30'],
            'catatan_pelanggan' => ['nullable', 'string', 'max:500'],
        ], [
            'paket_id.required' => 'Paket wajib dipilih.',
            'paket_id.exists' => 'Paket tidak tersedia.',
            'metode_bayar.required' => 'Pilih metode pembayaran.',
        ]);

        $paket = Paket::findOrFail($validated['paket_id']);

        if (!$paket->bolehDibeliOleh($user)) {
            return redirect()
                ->route('langganan.index')
                ->with('error', 'Paket ini hanya untuk perpanjangan pelanggan lama.');
        }

        $adaBerjalan = $user->pesanan()
            ->whereIn('status', ['menunggu_pembayaran', 'menunggu_verifikasi'])
            ->first();

        if ($adaBerjalan) {
            return redirect()->route('langganan.show', $adaBerjalan);
        }

        $pesanan = Pesanan::create([
            'kode_pesanan' => Pesanan::buatKode(),
            'user_id' => $user->id,
            'paket_id' => $paket->id,
            'nominal' => $paket->harga,
            'channel' => 'website',
            'metode_bayar' => $validated['metode_bayar'],
            'status' => 'menunggu_pembayaran',
            'catatan_pelanggan' => $validated['catatan_pelanggan'] ?? null,
            'tanggal_pesan' => now(),
        ]);

        return redirect()
            ->route('langganan.show', $pesanan)
            ->with('success', 'Pesanan dibuat. Silakan transfer sesuai nominal, lalu unggah bukti pembayaran.');
    }

    public function show(Request $request, Pesanan $pesanan)
    {
        $this->pastikanPemilik($request, $pesanan);

        $pesanan->load(['paket', 'user', 'feedback']);

        return view('langganan.show', [
            'pesanan' => $pesanan,
            'rekening' => $this->rekening(),
        ]);
    }

    public function uploadBukti(Request $request, Pesanan $pesanan)
    {
        $this->pastikanPemilik($request, $pesanan, true);

        if (!in_array($pesanan->status, ['menunggu_pembayaran', 'ditolak'])) {
            return back()->with('error', 'Bukti pembayaran untuk pesanan ini sudah diterima.');
        }

        $request->validate([
            'bukti_bayar' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'bukti_bayar.required' => 'Pilih file bukti pembayaran.',
            'bukti_bayar.mimes' => 'Bukti pembayaran harus berupa JPG, PNG, atau PDF.',
            'bukti_bayar.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        // Disimpan di disk privat; hanya pemilik dan admin yang bisa membuka.
        $lama = $pesanan->bukti_bayar;
        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'local');

        $pesanan->update([
            'bukti_bayar' => $path,
            'status' => 'menunggu_verifikasi',
            'dibayar_at' => now(),
            'catatan_admin' => null,
        ]);

        if ($lama && $lama !== $path) {
            Storage::disk('local')->delete($lama);
        }

        return redirect()
            ->route('langganan.show', $pesanan)
            ->with('success', 'Bukti pembayaran terkirim. Tim TOBSIS akan memverifikasi paling lambat 1x24 jam kerja.');
    }

    public function batal(Request $request, Pesanan $pesanan)
    {
        $this->pastikanPemilik($request, $pesanan, true);

        if ($pesanan->status !== 'menunggu_pembayaran') {
            return back()->with('error', 'Pesanan yang sudah dibayar tidak dapat dibatalkan. Hubungi tim TOBSIS.');
        }

        $pesanan->update(['status' => 'dibatalkan']);

        return redirect()
            ->route('langganan.index')
            ->with('success', 'Pesanan dibatalkan.');
    }

    public function kuitansi(Request $request, Pesanan $pesanan)
    {
        $this->pastikanPemilik($request, $pesanan);

        if ($pesanan->status !== 'lunas') {
            return redirect()
                ->route('langganan.show', $pesanan)
                ->with('error', 'Kuitansi tersedia setelah pembayaran diverifikasi.');
        }

        $pesanan->load(['paket', 'user', 'verifikator']);

        return view('langganan.kuitansi', compact('pesanan'));
    }

    public function lihatBukti(Request $request, Pesanan $pesanan)
    {
        $this->pastikanPemilik($request, $pesanan);

        if (!$pesanan->bukti_bayar || !Storage::disk('local')->exists($pesanan->bukti_bayar)) {
            abort(404, 'Bukti pembayaran tidak ditemukan.');
        }

        return Storage::disk('local')->response($pesanan->bukti_bayar);
    }

    private function pastikanPemilik(Request $request, Pesanan $pesanan, bool $hanyaPemilik = false): void
    {
        $user = $request->user();
        $pemilik = (int) $pesanan->user_id === (int) $user->id;

        if (!$pemilik && ($hanyaPemilik || !$user->isAdmin())) {
            abort(403, 'Pesanan ini bukan milik Anda.');
        }
    }

    private function rekening(): array
    {
        return array_values(array_filter(
            config('tobsis.rekening', []),
            fn ($r) => !empty($r['nomor'])
        ));
    }
}
