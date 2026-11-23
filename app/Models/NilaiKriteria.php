<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NilaiKriteria extends Model
{
    protected $table = 'nilai_kriteria';

    protected $fillable = [
        'destinasi_id',
        'kriteria_id',
        'nilai_mentah',
        'tahun_data',
        'sumber',
    ];

    protected $casts = [
        'nilai_mentah' => 'decimal:4',
        'tahun_data' => 'integer',
    ];

    public function destinasi(): BelongsTo
    {
        return $this->belongsTo(Destinasi::class, 'destinasi_id');
    }

    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_id');
    }
}
