<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Kecamatan extends Model
{
    protected $table = 'kecamatan';

    public $timestamps = false;

    protected $fillable = [
        'nama',
    ];

    public function destinasi(): HasMany
    {
        return $this->hasMany(Destinasi::class, 'kecamatan_id');
    }

    public function dataPendukung(): HasOne
    {
        return $this->hasOne(DataPendukungKecamatan::class, 'kecamatan_id');
    }
}
