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
        return $this->hasMany(PerbandinganAHP::class, 'sesi_id');
    }

    public function bobotKriteria(): HasMany
    {
        return $this->hasMany(BobotKriteria::class, 'sesi_id');
    }

    public function hasilTopsis(): HasMany
    {
        return $this->hasMany(HasilTopsis::class, 'sesi_id');
    }
}
