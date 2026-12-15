<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengeluaran extends Model
{
    protected $table = 'pengeluaran';

    // Kategori mengikuti Rencana Anggaran Biaya pada proposal PKM-K.
    public const KATEGORI = [
        'bahan_habis_pakai' => 'Bahan habis pakai',
        'sewa_jasa' => 'Sewa dan jasa',
        'transportasi' => 'Transportasi lokal',
        'lain_lain' => 'Lain-lain',
    ];

    protected $fillable = [
        'tanggal',
        'kategori',
        'uraian',
        'nominal',
        'bukti',
        'dicatat_oleh',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'integer',
    ];

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    public function labelKategori(): string
    {
        return self::KATEGORI[$this->kategori] ?? $this->kategori;
    }
}
