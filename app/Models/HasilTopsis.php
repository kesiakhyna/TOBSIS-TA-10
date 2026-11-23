<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilTopsis extends Model
{
    protected $table = 'hasil_topsis';

    public $timestamps = false;

    protected $fillable = [
        'sesi_id',
        'destinasi_id',
        'd_plus',
        'd_minus',
        'nilai_preferensi',
        'peringkat',
    ];

    protected $casts = [
        'd_plus' => 'decimal:6',
        'd_minus' => 'decimal:6',
        'nilai_preferensi' => 'decimal:6',
        'peringkat' => 'integer',
    ];

    public function sesi(): BelongsTo
    {
        return $this->belongsTo(SesiPerhitungan::class, 'sesi_id');
    }

    public function destinasi(): BelongsTo
    {
        return $this->belongsTo(Destinasi::class, 'destinasi_id');
    }
}
