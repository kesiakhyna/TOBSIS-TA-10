<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
| Menyiapkan / memperbarui database TOBSIS dari database/schema.sql
| tanpa pgAdmin. Jalankan: php artisan tobsis:database
| Aman dijalankan berulang kali (data lama tidak dihapus).
*/
Artisan::command('tobsis:database', function () {
    $file = database_path('schema.sql');

    if (!file_exists($file)) {
        $this->error('File database/schema.sql tidak ditemukan.');
        return 1;
    }

    $this->info('Menjalankan database/schema.sql ke database "' . config('database.connections.' . config('database.default') . '.database') . '" ...');

    try {
        \Illuminate\Support\Facades\DB::unprepared(file_get_contents($file));
    } catch (\Throwable $e) {
        $this->error('Gagal: ' . $e->getMessage());
        return 1;
    }

    $tabel = ['users', 'kriteria', 'kecamatan', 'destinasi', 'paket', 'pesanan', 'pengeluaran', 'feedback'];
    foreach ($tabel as $t) {
        $this->line(str_pad($t, 14) . ': ' . \Illuminate\Support\Facades\DB::table($t)->count() . ' baris');
    }

    $this->info('Selesai. Database TOBSIS sudah siap.');
    return 0;
})->purpose('Menyiapkan / memperbarui tabel database TOBSIS dari database/schema.sql');
