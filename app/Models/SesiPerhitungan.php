<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SesiPerhitungan extends Model
{
    protected $table = 'sesi_perhitungan';

    protected $fillable = [
        'nama',
        'catatan',
        'dibuat_oleh',
        'ambang_ulasan',
        'rata_rata_rating',
        'dipublikasikan',
    ];

    protected $casts = [
        'ambang_ulasan' => 'integer',
        'rata_rata_rating' => 'decimal:3',
        'dipublikasikan' => 'boolean',
    ];

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    public function matriks(): HasMany
    {
        return $this->hasMany(SesiMatriks::class, 'sesi_id');
    }

    public function perbandinganAHP(): HasMany
    {
        return $this->hasMany(PerbandinganAhp::class, 'sesi_id');
    }

    public function bobotKriteria(): HasMany
    {
        return $this->hasMany(BobotKriteria::class, 'sesi_id');
    }

    public function konsistensi(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(KonsistensiAhp::class, 'sesi_id');
    }

    /**
     * Admin boleh membuka semua sesi; pelanggan hanya sesi miliknya
     * atau sesi yang dipublikasikan tim (hanya untuk dilihat).
     */
    public function bolehDilihatOleh(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $user->isAdmin()
            || (int) $this->dibuat_oleh === (int) $user->id
            || $this->dipublikasikan;
    }

    public function bolehDiubahOleh(?User $user): bool
    {
        if (!$user) {
            return false;
        }

        return $user->isAdmin() || (int) $this->dibuat_oleh === (int) $user->id;
    }

    /**
     * Sesi yang terlihat oleh pengguna (dipakai di daftar sesi, dashboard, hasil).
     */
    public function scopeTerlihatOleh($query, User $user)
    {
        if ($user->isAdmin()) {
            return $query;
        }

        return $query->where(function ($q) use ($user) {
            $q->where('dibuat_oleh', $user->id)
              ->orWhere('dipublikasikan', true);
        });
    }

    public function hasilTopsis(): HasMany
    {
        return $this->hasMany(HasilTopsis::class, 'sesi_id');
    }
}
