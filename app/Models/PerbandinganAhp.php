<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerbandinganAhp extends Model
{
    protected $table = 'perbandingan_ahp';

    public $timestamps = false;

    protected $fillable = [
        'sesi_id',
        'penilai',
        'kriteria_i',
        'kriteria_j',
        'nilai',
    ];

    protected $casts = [
        'nilai' => 'decimal:6',
    ];

    public function sesi(): BelongsTo
    {
        return $this->belongsTo(SesiPerhitungan::class, 'sesi_id');
    }
}
