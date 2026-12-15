<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Paket;
use App\Models\Pesanan;
use App\Models\User;
use App\Support\MingguKuliah;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PesananController extends Controller
{
    /**
     * Daftar seluruh pesanan/transaksi dengan filter status & pencarian.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $cari = trim((string) $request->query('cari'));

        $pesanan = Pesanan::with(['user', 'paket'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($cari !== '', function ($q) use ($cari) {
                $kata = '%' . mb_strtolower($cari) . '%';
                $q->where(function ($w) use ($kata) {
                    $w->whereRaw('LOWER(kode_pesanan) LIKE ?', [$kata])
                      ->orWhereHas('user', function ($u) use ($kata) {
                          $u->whereRaw('LOWER(nama) LIKE ?', [$kata])
                            ->orWhereRaw('LOWER(kode_pelanggan) LIKE ?', [$kata])
                            ->orWhereRaw('LOWER(instansi) LIKE ?', [$kata]);
                      });
                });
            })
            ->orderByRaw("CASE WHEN status = 'menunggu_verifikasi' THEN 0 ELSE 1 END")
            ->orderByDesc('tanggal_pesan')
            ->paginate(15)
            ->withQueryString();

        $jumlahPerStatus = Pesanan::select('status', DB::raw('COUNT(*) AS jumlah'))
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        return view('admin.pesanan.index', compact('pesanan', 'status', 'cari', 'jumlahPerStatus'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['user', 'paket', 'verifikator', 'feedback']);

        $riwayatPelanggan = Pesanan::with('paket')
            ->where('user_id', $pesanan->user_id)
            ->where('id', '!=', $pesanan->id)
            ->orderByDesc('tanggal_pesan')
            ->get();

        return view('admin.pesanan.show', compact('pesanan', 'riwayatPelanggan'));
    }

    /**
     * Setujui pembayaran: status lunas + masa aktif dihitung otomatis.
     */
    public function verifikasi(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->status !== 'menunggu_verifikasi') {
            return back()->with('error', 'Hanya pesanan berstatus "Menunggu Verifikasi" yang dapat disetujui.');
        }

        $request->validate([
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $pesanan) {
            $pesanan->load(['user', 'paket']);
            $pesanan->catatan_admin = $request->input('catatan_admin');
            $pesanan->aktifkan($request->user()->id);
        });

        $pesanan->refresh();

        return redirect()
            ->route('admin.pesanan.show', $pesanan)
            ->with('success', 'Pembayaran disetujui. Akses aktif ' .
                $pesanan->mulai_aktif->translatedFormat('j M Y') . ' s.d. ' .
                $pesanan->berakhir->translatedFormat('j M Y') . '. Kirim kabar ke pelanggan lewat WhatsApp.');
    }

    public function tolak(Request $request, Pesanan $pesanan)
    {
        if ($pesanan->status !== 'menunggu_verifikasi') {
            return back()->with('error', 'Pesanan ini tidak sedang menunggu verifikasi.');
        }

        $validated = $request->validate([
            'catatan_admin' => ['required', 'string', 'max:500'],
        ], [
            'catatan_admin.required' => 'Tuliskan alasan penolakan agar pelanggan tahu apa yang harus diperbaiki.',
        ]);

        $pesanan->update([
            'status' => 'ditolak',
            'catatan_admin' => $validated['catatan_admin'],
            'diverifikasi_at' => now(),
            'diverifikasi_oleh' => $request->user()->id,
        ]);

        return redirect()
            ->route('admin.pesanan.show', $pesanan)
            ->with('success', 'Pembayaran ditolak. Pelanggan dapat mengunggah ulang bukti pembayaran.');
    }

    /**
     * Catat transaksi yang terjadi di luar website
     * (DM Instagram, WhatsApp, tatap muka), agar rekap penjualan lengkap.
     */
    public function create(Request $request)
    {
        $pelanggan = User::where('role', 'pelanggan')->orderBy('kode_pelanggan')->get();
        $paket = Paket::orderBy('urutan')->get();

        return view('admin.pesanan.create', [
            'pelanggan' => $pelanggan,
            'paket' => $paket,
            'pelangganDipilih' => $request->query('pelanggan'),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')->where('role', 'pelanggan')],
            'paket_id' => ['required', 'integer', 'exists:paket,id'],
            'nominal' => ['required', 'integer', 'min:0'],
            'channel' => ['required', Rule::in(array_keys(Pesanan::CHANNEL))],
            'metode_bayar' => ['required', 'string', 'max:30'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'bukti_bayar' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ], [
            'user_id.required' => 'Pilih pelanggan.',
            'paket_id.required' => 'Pilih paket.',
            'nominal.required' => 'Nominal wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal transaksi tidak boleh di masa depan.',
            'bukti_bayar.mimes' => 'Bukti harus berupa JPG, PNG, atau PDF.',
            'bukti_bayar.max' => 'Ukuran bukti maksimal 2 MB.',
        ]);

        $tanggal = Carbon::parse($validated['tanggal']);

        $pesanan = DB::transaction(function () use ($request, $validated, $tanggal) {
            $path = $request->hasFile('bukti_bayar')
                ? $request->file('bukti_bayar')->store('bukti-bayar', 'local')
                : null;

            $pesanan = Pesanan::create([
                'kode_pesanan' => Pesanan::buatKode(),
                'user_id' => $validated['user_id'],
                'paket_id' => $validated['paket_id'],
                'nominal' => $validated['nominal'],
                'channel' => $validated['channel'],
                'metode_bayar' => $validated['metode_bayar'],
                'bukti_bayar' => $path,
                'status' => 'menunggu_verifikasi',
                'catatan_admin' => $validated['catatan_admin'] ?? null,
                'tanggal_pesan' => $tanggal->copy()->setTime(12, 0),
                'dibayar_at' => $tanggal->copy()->setTime(12, 0),
            ]);

            $pesanan->load(['user', 'paket']);
            $pesanan->aktifkan($request->user()->id, $tanggal);

            return $pesanan;
        });

        return redirect()
            ->route('admin.pesanan.show', $pesanan)
            ->with('success', 'Transaksi ' . $pesanan->kode_pesanan . ' tercatat sebagai lunas (' .
                MingguKuliah::label(MingguKuliah::dari($tanggal)) . ').');
    }

    /**
     * Unduh catatan penjualan (CSV) untuk lampiran laporan.
     */
    public function ekspor()
    {
        $data = Pesanan::with(['user', 'paket'])
            ->where('status', 'lunas')
            ->orderBy('tanggal_pesan')
            ->get();

        $namaFile = 'catatan-penjualan-tobsis-' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($data) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8

            fputcsv($out, ['No', 'Minggu', 'Tanggal', 'Kode Pesanan', 'Kode Pelanggan', 'Nama Pelanggan',
                'Instansi', 'Produk', 'Nominal (Rp)', 'Channel', 'Metode Bayar', 'Aktif Mulai', 'Berakhir'], ';');

            foreach ($data as $i => $p) {
                fputcsv($out, [
                    $i + 1,
                    MingguKuliah::dari($p->tanggal_pesan),
                    $p->tanggal_pesan->format('d/m/Y'),
                    $p->kode_pesanan,
                    $p->user?->kode_pelanggan,
                    $p->user?->nama,
                    $p->user?->instansi,
                    $p->paket?->nama,
                    $p->nominal,
                    $p->labelChannel(),
                    $p->metode_bayar,
                    $p->mulai_aktif?->format('d/m/Y'),
                    $p->berakhir?->format('d/m/Y'),
                ], ';');
            }

            fclose($out);
        }, $namaFile, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
