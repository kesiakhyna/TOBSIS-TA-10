<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function create(Request $request, Pesanan $pesanan)
    {
        $this->pastikanBoleh($request, $pesanan);

        if ($pesanan->feedback()->exists()) {
            return redirect()
                ->route('langganan.index')
                ->with('success', 'Terima kasih, feedback untuk pesanan ini sudah Anda kirim.');
        }

        return view('feedback.create', [
            'pesanan' => $pesanan->load('paket'),
            'aspek' => Feedback::ASPEK,
        ]);
    }

    public function store(Request $request, Pesanan $pesanan)
    {
        $this->pastikanBoleh($request, $pesanan);

        if ($pesanan->feedback()->exists()) {
            return redirect()->route('langganan.index');
        }

        $aturan = [];
        $pesan = [];

        foreach (Feedback::ASPEK as $kolom => $label) {
            $aturan[$kolom] = ['required', 'integer', 'between:1,5'];
            $pesan["{$kolom}.required"] = "Beri skor untuk aspek \"{$label}\".";
        }

        $validated = $request->validate($aturan + [
            'akan_merekomendasikan' => ['required', 'boolean'],
            'paling_bernilai' => ['nullable', 'string', 'max:1000'],
            'kendala' => ['nullable', 'string', 'max:1000'],
            'saran' => ['nullable', 'string', 'max:1000'],
        ], $pesan + [
            'akan_merekomendasikan.required' => 'Pilih apakah Anda akan merekomendasikan TOBSIS.',
        ]);

        Feedback::create($validated + [
            'user_id' => $request->user()->id,
            'pesanan_id' => $pesanan->id,
        ]);

        return redirect()
            ->route('langganan.index')
            ->with('success', 'Terima kasih! Feedback Anda membantu kami memperbaiki TOBSIS.');
    }

    private function pastikanBoleh(Request $request, Pesanan $pesanan): void
    {
        if ((int) $pesanan->user_id !== (int) $request->user()->id) {
            abort(403, 'Pesanan ini bukan milik Anda.');
        }

        if ($pesanan->status !== 'lunas') {
            abort(403, 'Feedback dapat diisi setelah pembayaran diverifikasi.');
        }
    }
}
