<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // [BARU - Minggu 14] Alias middleware TOBSIS.
        $middleware->alias([
            'admin' => \App\Http\Middleware\PastikanAdmin::class,
            'langganan' => \App\Http\Middleware\PastikanLanggananAktif::class,
        ]);

        // Pengguna yang belum login diarahkan ke halaman login,
        // yang sudah login diarahkan ke dashboard saat membuka /login.
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
