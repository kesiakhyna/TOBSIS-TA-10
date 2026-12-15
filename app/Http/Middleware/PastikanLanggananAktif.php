<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PastikanLanggananAktif
{
    /**
     * Pelanggan tanpa langganan aktif diarahkan ke halaman Langganan.
     * Admin selalu boleh lewat.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && !$user->punyaAkses()) {
            return redirect()
                ->route('langganan.index')
                ->with('error', 'Fitur analisis aktif setelah pembayaran paket diverifikasi. Silakan pilih paket terlebih dahulu.');
        }

        return $next($request);
    }
}
