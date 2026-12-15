<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('cari'));
        $hariIni = now()->toDateString();

        $pelanggan = User::where('role', 'pelanggan')
            ->withCount(['pesanan as jumlah_transaksi' => fn ($q) => $q->where('status', 'lunas')])
            ->withSum(['pesanan as total_belanja' => fn ($q) => $q->where('status', 'lunas')], 'nominal')
            ->withMax(['pesanan as aktif_sampai' => fn ($q) => $q->where('status', 'lunas')], 'berakhir')
            ->when($cari !== '', function ($q) use ($cari) {
                $kata = '%' . mb_strtolower($cari) . '%';
                $q->where(function ($w) use ($kata) {
                    $w->whereRaw('LOWER(nama) LIKE ?', [$kata])
                      ->orWhereRaw('LOWER(kode_pelanggan) LIKE ?', [$kata])
                      ->orWhereRaw('LOWER(instansi) LIKE ?', [$kata])
                      ->orWhereRaw('LOWER(email) LIKE ?', [$kata]);
                });
            })
            ->orderBy('kode_pelanggan')
            ->paginate(15)
            ->withQueryString();

        $ringkasan = [
            'total' => User::where('role', 'pelanggan')->count(),
            'aktif' => User::where('role', 'pelanggan')
                ->whereHas('pesanan', fn ($q) => $q->where('status', 'lunas')
                    ->whereDate('mulai_aktif', '<=', $hariIni)
                    ->whereDate('berakhir', '>=', $hariIni))
                ->count(),
            'repeat' => User::where('role', 'pelanggan')
                ->whereHas('pesanan', fn ($q) => $q->where('status', 'lunas'), '>=', 2)
                ->count(),
        ];

        return view('admin.pelanggan.index', compact('pelanggan', 'cari', 'ringkasan', 'hariIni'));
    }

    /**
     * Admin membuatkan akun untuk pelanggan yang membeli lewat WhatsApp/Instagram.
     */
    public function create()
    {
        return view('admin.pelanggan.create', [
            'kodeBerikutnya' => User::kodePelangganBerikutnya(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_pelanggan' => ['required', 'string', 'max:10', 'regex:/^TBS-\d{3,6}$/', Rule::unique('users', 'kode_pelanggan')],
            'nama' => ['required', 'string', 'max:100'],
            'instansi' => ['required', 'string', 'max:150'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:8'],
        ], [
            'kode_pelanggan.regex' => 'Format kode pelanggan: TBS-001.',
            'kode_pelanggan.unique' => 'Kode pelanggan sudah dipakai.',
            'no_hp.regex' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $passwordAwal = $validated['password'] ?: Str::password(10, symbols: false);

        $user = User::create([
            'kode_pelanggan' => strtoupper($validated['kode_pelanggan']),
            'nama' => $validated['nama'],
            'instansi' => $validated['instansi'],
            'no_hp' => $validated['no_hp'],
            'email' => strtolower($validated['email']),
            'password' => $passwordAwal,
            'role' => 'pelanggan',
        ]);

        return redirect()
            ->route('admin.pelanggan.index')
            ->with('success', "Akun {$user->kode_pelanggan} - {$user->nama} dibuat. " .
                "Kirim ke pelanggan: email {$user->email}, password awal {$passwordAwal} (minta diganti di menu Pengaturan).")
            ->with('pelanggan_baru', $user->id);
    }
}
