<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    public const STATUS = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'lunas' => 'Lunas',
        'ditolak' => 'Ditolak',
        'dibatalkan' => 'Dibatalkan',
    ];

    public const CHANNEL = [
        'website' => 'Website TOBSIS',
        'instagram' => 'Instagram',
        'whatsapp' => 'WhatsApp',
        'tiktok' => 'TikTok',
        'langsung' => 'Langsung / Tatap muka',
        'lainnya' => 'Lainnya',
    ];

    protected $fillable = [
        'kode_pesanan',
        'user_id',
        'paket_id',
        'nominal',
        'channel',
        'metode_bayar',
        'bukti_bayar',
        'status',
        'catatan_pelanggan',
        'catatan_admin',
        'tanggal_pesan',
        'dibayar_at',
        'diverifikasi_at',
        'diverifikasi_oleh',
        'mulai_aktif',
        'berakhir',
    ];

    protected $casts = [
        'nominal' => 'integer',
        'tanggal_pesan' => 'datetime',
        'dibayar_at' => 'datetime',
        'diverifikasi_at' => 'datetime',
        'mulai_aktif' => 'date',
        'berakhir' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function feedback(): HasOne
    {
        return $this->hasOne(Feedback::class, 'pesanan_id');
    }

    public function labelStatus(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }

    public function warnaStatus(): string
    {
        return match ($this->status) {
            'lunas' => 'success',
            'menunggu_verifikasi' => 'info',
            'menunggu_pembayaran' => 'warning',
            'ditolak' => 'danger',
            default => 'secondary',
        };
    }

    public function labelChannel(): string
    {
        return self::CHANNEL[$this->channel] ?? $this->channel;
    }

    /**
     * Tandai pesanan lunas dan hitung masa aktif.
     * Jika pelanggan masih punya masa aktif, paket baru menyambung
     * setelah tanggal berakhir terakhir (perpanjangan tidak hangus).
     */
    public function aktifkan(int $adminId, ?\Illuminate\Support\Carbon $tanggalMulai = null): void
    {
        $mulai = ($tanggalMulai ?? now())->copy()->startOfDay();

        $berakhirLama = $this->user->pesanan()
            ->where('status', 'lunas')
            ->where('id', '!=', $this->id)
            ->max('berakhir');

        if ($berakhirLama) {
            $sambung = \Illuminate\Support\Carbon::parse($berakhirLama)->addDay()->startOfDay();
            if ($sambung->greaterThan($mulai)) {
                $mulai = $sambung;
            }
        }

        $durasi = (int) ($this->paket->durasi_bulan ?? 1);

        $this->forceFill([
            'status' => 'lunas',
            'diverifikasi_at' => now(),
            'diverifikasi_oleh' => $adminId,
            'mulai_aktif' => $mulai->toDateString(),
            'berakhir' => $mulai->copy()->addMonthsNoOverflow($durasi)->subDay()->toDateString(),
        ])->save();
    }

    /**
     * Kode pesanan unik, contoh: TBS-20261212-0007.
     */
    public static function buatKode(): string
    {
        $tanggal = now()->format('Ymd');
        $urut = static::whereDate('tanggal_pesan', now()->toDateString())->count() + 1;

        do {
            $kode = 'TBS-' . $tanggal . '-' . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
            $urut++;
        } while (static::where('kode_pesanan', $kode)->exists());

        return $kode;
    }
}
