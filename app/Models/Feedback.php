<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    protected $table = 'feedback';

    // Aspek sama dengan form feedback Minggu 12 agar hasilnya bisa dibandingkan.
    public const ASPEK = [
        'skor_kriteria' => 'Kesesuaian kriteria & wilayah',
        'skor_kemudahan' => 'Kemudahan penggunaan',
        'skor_harga' => 'Kesesuaian harga',
        'skor_akses' => 'Login, akses, dan dashboard',
        'skor_layanan' => 'Pemesanan dan respons tim',
    ];

    protected $fillable = [
        'user_id',
        'pesanan_id',
        'skor_kriteria',
        'skor_kemudahan',
        'skor_harga',
        'skor_akses',
        'skor_layanan',
        'akan_merekomendasikan',
        'paling_bernilai',
        'kendala',
        'saran',
    ];

    protected $casts = [
        'skor_kriteria' => 'integer',
        'skor_kemudahan' => 'integer',
        'skor_harga' => 'integer',
        'skor_akses' => 'integer',
        'skor_layanan' => 'integer',
        'akan_merekomendasikan' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    public function rataRata(): float
    {
        $nilai = array_map(fn ($kolom) => (int) $this->{$kolom}, array_keys(self::ASPEK));

        return array_sum($nilai) / count($nilai);
    }
}
