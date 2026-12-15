@extends('layouts.app')

@section('title', 'Konfirmasi Pesanan')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('langganan.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke Langganan</a>
        <h4 class="fw-bold mt-2 mb-1">Konfirmasi Pesanan</h4>
        <p class="text-muted mb-0">Periksa paket, pilih cara bayar, lalu buat pesanan.</p>
    </div>

    @include('partials.alert')

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('langganan.store') }}">
                        @csrf
                        <input type="hidden" name="paket_id" value="{{ $paket->id }}">

                        <h6 class="fw-bold mb-3">Metode pembayaran</h6>

                        @forelse($rekening as $i => $r)
                            <label class="d-flex align-items-start gap-3 border rounded-3 p-3 mb-2" style="cursor:pointer;">
                                <input class="form-check-input mt-1" type="radio" name="metode_bayar" value="{{ $r['metode'] }}"
                                       @checked(old('metode_bayar', $rekening[0]['metode']) === $r['metode'])>
                                <span>
                                    <span class="fw-semibold d-block">{{ $r['metode'] }}</span>
                                    <span class="small text-muted">{{ $r['nomor'] }} a.n. {{ $r['atas_nama'] }}</span>
                                </span>
                            </label>
                        @empty
                            <div class="alert alert-warning small">
                                Nomor rekening belum diatur oleh tim. Hubungi WhatsApp
                                <b>{{ config('tobsis.whatsapp') }}</b> untuk informasi pembayaran.
                            </div>
                            <input type="hidden" name="metode_bayar" value="Konfirmasi via WhatsApp">
                        @endforelse

                        <div class="mt-3">
                            <label for="catatan_pelanggan" class="form-label small fw-semibold">Catatan untuk tim (opsional)</label>
                            <textarea name="catatan_pelanggan" id="catatan_pelanggan" rows="2" class="form-control"
                                      placeholder="Contoh: mohon kuitansi atas nama instansi">{{ old('catatan_pelanggan') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-4">
                            <i class="bi bi-bag-check me-1"></i>Buat pesanan
                        </button>
                        <p class="small text-muted text-center mt-2 mb-0">
                            Setelah pesanan dibuat, transfer sesuai nominal lalu unggah bukti pembayaran.
                        </p>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Ringkasan</h6></div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $paket->nama }}</span>
                        <span>Rp{{ number_format($paket->harga_normal ?: $paket->harga, 0, ',', '.') }}</span>
                    </div>
                    @if($paket->hemat() > 0)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Diskon promo</span>
                            <span>- Rp{{ number_format($paket->hemat(), 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Total bayar</span>
                        <span class="text-primary">Rp{{ number_format($paket->harga, 0, ',', '.') }}</span>
                    </div>
                    <div class="small text-muted mt-3">
                        <i class="bi bi-calendar-check me-1"></i>
                        Masa akses {{ $paket->durasi_bulan }} bulan,
                        @if($berakhirTerakhir && $berakhirTerakhir->isFuture())
                            disambung mulai {{ $berakhirTerakhir->copy()->addDay()->translatedFormat('j F Y') }}.
                        @else
                            dimulai saat pembayaran diverifikasi.
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
