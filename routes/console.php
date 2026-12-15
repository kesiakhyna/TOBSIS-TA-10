<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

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

Artisan::command('tobsis:akun-demo', function () {
    $akun = [
        [
            'nama' => 'Admin TOBSIS',
            'instansi' => 'Tim TOBSIS - Kelompok 10 D3TI IT Del',
            'no_hp' => '087794692821',
            'email' => 'admin@tobsis.demo',
            'password' => 'AdminTobsis2026',
            'role' => 'admin',
            'kode_pelanggan' => null,
        ],
        [
            'nama' => 'Pelanggan Demo',
            'instansi' => 'Desa Wisata (akun demo)',
            'no_hp' => '081200000000',
            'email' => 'pelanggan@tobsis.demo',
            'password' => 'DemoTobsis2026',
            'role' => 'demo',
            'kode_pelanggan' => 'DEMO',
        ],
    ];

    foreach ($akun as $a) {
        \App\Models\User::updateOrCreate(
            ['email' => $a['email']],
            [
                'nama' => $a['nama'],
                'instansi' => $a['instansi'],
                'no_hp' => $a['no_hp'],
                'password' => $a['password'],
                'role' => $a['role'],
                'kode_pelanggan' => $a['kode_pelanggan'],
            ]
        );
        $this->line(str_pad($a['role'], 10) . $a['email'] . '  /  ' . $a['password']);
    }

    $this->info('Akun demo siap. Akun pelanggan demo tidak ikut terhitung di laporan penjualan.');
    return 0;
})->purpose('Membuat atau mereset akun demo admin dan pelanggan TOBSIS');