<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SesiMatriks extends Model
{
    protected $table = 'sesi_matriks';

    public $timestamps = false;

    protected $fillable = [
        'sesi_id',
        'destinasi_id',
        'kriteria_id',
        'jenis',
        'nilai_mentah',
        'nilai_olah',
        'tahun_data',
        'sumber',
    ];

    protected $casts = [
        'nilai_mentah' => 'decimal:4',
        'nilai_olah' => 'decimal:6',
        'tahun_data' => 'integer',
    ];

    public function sesi(): BelongsTo
    {
        return $this->belongsTo(SesiPerhitungan::class, 'sesi_id');
    }

    public function destinasi(): BelongsTo
    {
        return $this->belongsTo(Destinasi::class, 'destinasi_id');
    }

    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_id');
    }
}
