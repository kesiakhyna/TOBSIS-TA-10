<?php

namespace App\Http\Controllers;

use App\Models\SesiPerhitungan;

abstract class Controller
{
    /**
     * [BARU - Minggu 14] Hentikan permintaan jika pengguna tidak berhak
     * membuka (atau mengubah) sesi perhitungan milik pelanggan lain.
     */
    protected function pastikanAksesSesi(SesiPerhitungan $sesi, bool $ubah = false): void
    {
        $user = auth()->user();

        $boleh = $ubah ? $sesi->bolehDiubahOleh($user) : $sesi->bolehDilihatOleh($user);

        if (!$boleh) {
            abort(403, $ubah
                ? 'Sesi ini bukan milik Anda sehingga tidak dapat diubah.'
                : 'Anda tidak memiliki akses ke sesi ini.');
        }
    }
}
