<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DataPendukungKecamatan extends Model
{
    protected $table = 'data_pendukung_kecamatan';

    protected $fillable = [
        'kecamatan_id',
        'jumlah_kamar',
        'jumlah_rumah_makan',
        'tahun_data',
        'sumber',
    ];

    protected $casts = [
        'jumlah_kamar' => 'integer',
        'jumlah_rumah_makan' => 'integer',
        'tahun_data' => 'integer',
    ];

    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class);
    }
}
