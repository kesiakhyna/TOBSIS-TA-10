<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BobotKriteria extends Model
{
    protected $table = 'bobot_kriteria';

    public $timestamps = false;

    protected $fillable = [
        'sesi_id',
        'kriteria_id',
        'bobot',
    ];

    protected $casts = [
        'bobot' => 'decimal:6',
    ];

    public function sesi(): BelongsTo
    {
        return $this->belongsTo(SesiPerhitungan::class, 'sesi_id');
    }

    public function kriteria(): BelongsTo
    {
        return $this->belongsTo(Kriteria::class, 'kriteria_id');
    }
}
