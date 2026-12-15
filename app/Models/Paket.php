<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paket extends Model
{
    protected $table = 'paket';

    protected $fillable = [
        'kode',
        'nama',
        'durasi_bulan',
        'harga',
        'harga_normal',
        'khusus_perpanjangan',
        'keterangan',
        'aktif',
        'urutan',
    ];

    protected $casts = [
        'durasi_bulan' => 'integer',
        'harga' => 'integer',
        'harga_normal' => 'integer',
        'khusus_perpanjangan' => 'boolean',
        'aktif' => 'boolean',
        'urutan' => 'integer',
    ];

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'paket_id');
    }

    public function hemat(): int
    {
        return $this->harga_normal ? max(0, $this->harga_normal - $this->harga) : 0;
    }

    /**
     * Apakah paket boleh dibeli oleh pengguna tertentu.
     */
    public function bolehDibeliOleh(User $user): bool
    {
        if (!$this->aktif) {
            return false;
        }

        return !$this->khusus_perpanjangan || $user->pernahBerlangganan();
    }
}
