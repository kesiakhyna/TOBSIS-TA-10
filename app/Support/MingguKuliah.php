<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Mengubah tanggal menjadi nomor minggu perkuliahan (Minggu 10, 11, ...)
 * agar rekap penjualan sama dengan penomoran laporan mingguan Keteknowiraan.
 */
class MingguKuliah
{
    public static function awal(): Carbon
    {
        return Carbon::parse(config('tobsis.awal_minggu_1', '2026-09-06'))->startOfDay();
    }

    public static function dari($tanggal): int
    {
        $tanggal = Carbon::parse($tanggal)->startOfDay();
        $selisih = (int) floor(self::awal()->diffInDays($tanggal, false));

        return (int) floor($selisih / 7) + 1;
    }

    public static function sekarang(): int
    {
        return self::dari(now());
    }

    /**
     * Rentang tanggal (Minggu s.d. Sabtu) untuk nomor minggu tertentu.
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    public static function rentang(int $minggu): array
    {
        $mulai = self::awal()->addDays(($minggu - 1) * 7);

        return [$mulai, $mulai->copy()->addDays(6)];
    }

    public static function label(int $minggu): string
    {
        [$mulai, $selesai] = self::rentang($minggu);

        return "Minggu {$minggu} (" . $mulai->translatedFormat('j M') . ' - ' . $selesai->translatedFormat('j M') . ')';
    }
}
