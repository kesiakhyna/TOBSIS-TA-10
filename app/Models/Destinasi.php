<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Destinasi extends Model
{
    protected $table = 'destinasi';

    protected $fillable = [
        'nama',
        'desa',
        'kecamatan_id',
        'kategori',
        'aktif',
        'catatan',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class, 'kecamatan_id');
    }

    public function data(): HasOne
    {
        return $this->hasOne(DestinasiData::class, 'destinasi_id');
    }

    public function nilaiKriteria(): HasMany
    {
        return $this->hasMany(NilaiKriteria::class, 'destinasi_id');
    }
}
