<?php

namespace App\Providers;

use App\Models\Pesanan;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Nama hari & bulan berbahasa Indonesia (contoh: 12 Desember 2026).
        \Illuminate\Support\Carbon::setLocale('id');

        // [BARU - Minggu 14] @admin ... @endadmin untuk tombol yang hanya boleh dilihat admin.
        Blade::if('admin', fn () => auth()->user()?->isAdmin() ?? false);

        // Data yang dipakai navbar & sidebar di semua halaman.
        View::composer(['partials.navbar', 'partials.sidebar'], function ($view) {
            $user = auth()->user();

            $view->with([
                'jumlahMenungguVerifikasi' => $user?->isAdmin()
                    ? Pesanan::where('status', 'menunggu_verifikasi')->count()
                    : 0,
                'langgananNav' => ($user && !$user->isAdmin()) ? $user->langgananAktif() : null,
            ]);
        });
    }
}
