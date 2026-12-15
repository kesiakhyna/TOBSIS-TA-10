<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Tabel users dibuat dari schema.sql (kolom "nama", bukan "name").
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'kode_pelanggan',
        'no_hp',
        'instansi',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Kompatibilitas: kode Laravel bawaan memakai $user->name.
     */
    public function getNameAttribute(): ?string
    {
        return $this->nama;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'user_id');
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class, 'user_id');
    }

    /**
     * Pesanan lunas yang masa aktifnya mencakup hari ini.
     */
    public function langgananAktif(): ?Pesanan
    {
        $hariIni = now()->toDateString();

        return $this->pesanan()
            ->where('status', 'lunas')
            ->whereDate('mulai_aktif', '<=', $hariIni)
            ->whereDate('berakhir', '>=', $hariIni)
            ->orderByDesc('berakhir')
            ->first();
    }

    /**
     * Tanggal berakhir paling akhir dari seluruh pesanan lunas
     * (dipakai untuk menyambung masa aktif saat perpanjangan).
     */
    public function berakhirTerakhir(): ?\Illuminate\Support\Carbon
    {
        $tanggal = $this->pesanan()
            ->where('status', 'lunas')
            ->max('berakhir');

        return $tanggal ? \Illuminate\Support\Carbon::parse($tanggal) : null;
    }

    public function pernahBerlangganan(): bool
    {
        return $this->pesanan()->where('status', 'lunas')->exists();
    }

    public function isDemo(): bool
    {
        return $this->role === 'demo';
    }

    public function punyaAkses(): bool
    {
        // Akun demo boleh memakai semua fitur pelanggan tanpa pesanan,
        // sehingga tidak ikut terhitung di laporan penjualan.
        return $this->isAdmin() || $this->isDemo() || $this->langgananAktif() !== null;
    }

    /**
     * Kode pelanggan berikutnya: TBS-001, TBS-002, dan seterusnya.
     */
    public static function kodePelangganBerikutnya(): string
    {
        $angka = static::whereNotNull('kode_pelanggan')
            ->where('kode_pelanggan', 'like', 'TBS-%')
            ->pluck('kode_pelanggan')
            ->map(fn ($kode) => (int) substr($kode, 4))
            ->max() ?? 0;

        return 'TBS-' . str_pad((string) ($angka + 1), 3, '0', STR_PAD_LEFT);
    }
}