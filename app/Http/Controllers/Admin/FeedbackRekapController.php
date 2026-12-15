<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Support\Carbon;

class FeedbackRekapController extends Controller
{
    /**
     * Rekap skor per aspek, dibandingkan sebelum dan sesudah iterasi Minggu 13,
     * agar dampak perbaikan dapat diukur.
     */
    public function index()
    {
        $semua = Feedback::with(['user', 'pesanan.paket'])
            ->orderByDesc('created_at')
            ->get();

        $tanggalIterasi = Carbon::parse(config('tobsis.tanggal_iterasi', '2026-12-03'))->startOfDay();

        $sebelum = $semua->filter(fn ($f) => $f->created_at < $tanggalIterasi);
        $sesudah = $semua->filter(fn ($f) => $f->created_at >= $tanggalIterasi);

        $rekap = [];
        foreach (Feedback::ASPEK as $kolom => $label) {
            $rekap[] = [
                'label' => $label,
                'rata_semua' => $semua->count() ? round($semua->avg($kolom), 2) : null,
                'rata_sebelum' => $sebelum->count() ? round($sebelum->avg($kolom), 2) : null,
                'rata_sesudah' => $sesudah->count() ? round($sesudah->avg($kolom), 2) : null,
                'skor_rendah' => $semua->where($kolom, '<=', 3)->count(),
            ];
        }

        $jawabRekomendasi = $semua->whereNotNull('akan_merekomendasikan');

        return view('admin.feedback.index', [
            'feedback' => $semua,
            'rekap' => $rekap,
            'jumlahSebelum' => $sebelum->count(),
            'jumlahSesudah' => $sesudah->count(),
            'tanggalIterasi' => $tanggalIterasi,
            'persenRekomendasi' => $jawabRekomendasi->count()
                ? round($jawabRekomendasi->where('akan_merekomendasikan', true)->count() / $jawabRekomendasi->count() * 100)
                : null,
        ]);
    }
}
