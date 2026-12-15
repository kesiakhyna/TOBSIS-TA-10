<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KonsistensiAhp extends Model
{
    protected $table = 'konsistensi_ahp';

    public $timestamps = false;

    protected $fillable = [
        'sesi_id',
        'lambda_max',
        'ci',
        'cr',
        'konsisten',
    ];

    protected $casts = [
        'lambda_max' => 'decimal:6',
        'ci' => 'decimal:6',
        'cr' => 'decimal:6',
        'konsisten' => 'boolean',
    ];

    public function sesi(): BelongsTo
    {
        return $this->belongsTo(SesiPerhitungan::class, 'sesi_id');
    }
}
