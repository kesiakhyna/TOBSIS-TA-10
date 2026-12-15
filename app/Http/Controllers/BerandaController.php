<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use App\Models\Kecamatan;
use App\Models\Paket;

class BerandaController extends Controller
{
    /**
     * Halaman depan publik: penjelasan produk, paket & harga, tombol daftar.
     */
    public function index()
    {
        $paket = Paket::where('aktif', true)
            ->orderBy('urutan')
            ->get();

        return view('welcome', [
            'paket' => $paket,
            'jumlahKecamatan' => Kecamatan::count(),
            'jumlahDestinasi' => Destinasi::where('aktif', true)->count(),
        ]);
    }
}
