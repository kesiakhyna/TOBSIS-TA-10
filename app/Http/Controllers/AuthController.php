<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (!Auth::attempt($kredensial, $request->boolean('ingat'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau password salah.']);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        // Pelanggan baru tanpa langganan langsung diarahkan memilih paket.
        if (!$user->punyaAkses()) {
            return redirect()->route('langganan.index');
        }

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(Request $request)
    {
        return view('auth.register', [
            'paketDipilih' => $request->query('paket'),
        ]);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'instansi' => ['required', 'string', 'max:150'],
            'no_hp' => ['required', 'string', 'max:20', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'setuju' => ['accepted'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'instansi.required' => 'Instansi / lembaga wajib diisi (contoh: Dinas Pariwisata Kab. Toba, Desa Wisata ...).',
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_hp.regex' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan masuk.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
            'setuju.accepted' => 'Centang persetujuan untuk melanjutkan.',
        ]);

        $user = DB::transaction(function () use ($validated) {
            // Akun pertama yang mendaftar (saat belum ada admin) otomatis menjadi admin tim TOBSIS.
            $jadiAdmin = !User::where('role', 'admin')->exists();

            return User::create([
                'nama' => $validated['nama'],
                'instansi' => $validated['instansi'],
                'no_hp' => $validated['no_hp'],
                'email' => strtolower($validated['email']),
                'password' => $validated['password'],
                'role' => $jadiAdmin ? 'admin' : 'pelanggan',
                'kode_pelanggan' => $jadiAdmin ? null : User::kodePelangganBerikutnya(),
            ]);
        });

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->isAdmin()) {
            return redirect()
                ->route('dashboard')
                ->with('success', 'Akun admin TOBSIS berhasil dibuat.');
        }

        $paket = $request->input('paket');

        return redirect()
            ->route($paket ? 'langganan.checkout' : 'langganan.index', $paket ? ['paket' => $paket] : [])
            ->with('success', "Akun berhasil dibuat. Kode pelanggan Anda: {$user->kode_pelanggan}.");
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('success', 'Anda telah keluar.');
    }
}
