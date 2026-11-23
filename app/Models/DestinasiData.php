<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DestinasiData extends Model
{
    protected $table = 'destinasi_data';

    protected $fillable = [
        'destinasi_id',
        'rating',
        'jumlah_ulasan',
        'sumber_rating',
        'tanggal_akses',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
        'jumlah_ulasan' => 'integer',
        'tanggal_akses' => 'date',
    ];

    public function destinasi(): BelongsTo
    {
        return $this->belongsTo(Destinasi::class, 'destinasi_id');
    }
}
