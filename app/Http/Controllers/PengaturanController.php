<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class PengaturanController extends Controller
{
    public function index(Request $request)
    {
        return view('pengaturan.index', ['user' => $request->user()]);
    }

    public function updateProfil(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'instansi' => ['nullable', 'string', 'max:150'],
            'no_hp' => ['nullable', 'string', 'max:20', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'no_hp.regex' => 'Nomor WhatsApp tidak valid. Contoh: 081234567890.',
            'email.unique' => 'Email sudah dipakai akun lain.',
        ]);

        $validated['email'] = strtolower($validated['email']);

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'password_lama' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        if (!Hash::check($request->input('password_lama'), $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama salah.']);
        }

        $user->update(['password' => $request->input('password')]);

        return back()->with('success', 'Password berhasil diganti.');
    }
}
