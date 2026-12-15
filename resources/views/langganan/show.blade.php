@extends('layouts.app')

@section('title', 'Pesanan ' . $pesanan->kode_pesanan)

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('langganan.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Kembali ke Langganan</a>
        <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
            <h4 class="fw-bold mb-0">Pesanan {{ $pesanan->kode_pesanan }}</h4>
            <span class="badge bg-{{ $pesanan->warnaStatus() }} fs-6">{{ $pesanan->labelStatus() }}</span>
        </div>
    </div>

    @include('partials.alert')

    {{-- LANGKAH --}}
    @php
        $urutan = ['menunggu_pembayaran' => 1, 'ditolak' => 1, 'menunggu_verifikasi' => 2, 'lunas' => 3, 'dibatalkan' => 0];
        $posisi = $urutan[$pesanan->status] ?? 0;
    @endphp
    @if($pesanan->status !== 'dibatalkan')
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row text-center g-2">
                    @foreach(['Pesanan dibuat', 'Bukti bayar diunggah', 'Diverifikasi tim', 'Akses aktif'] as $i => $label)
                        <div class="col-3">
                            <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center mb-1
                                        {{ $i <= $posisi ? 'bg-primary text-white' : 'bg-light text-muted border' }}"
                                 style="width:34px;height:34px;">
                                @if($i < $posisi || $posisi === 3) <i class="bi bi-check-lg"></i> @else {{ $i + 1 }} @endif
                            </div>
                            <div class="small {{ $i <= $posisi ? 'fw-semibold' : 'text-muted' }}">{{ $label }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">

            @if($pesanan->status === 'ditolak')
                <div class="alert alert-danger">
                    <div class="fw-semibold"><i class="bi bi-x-circle me-1"></i>Pembayaran belum dapat diterima</div>
                    <div class="small">Alasan: {{ $pesanan->catatan_admin }}</div>
                    <div class="small mt-1">Silakan unggah ulang bukti pembayaran yang benar.</div>
                </div>
            @endif

            @if(in_array($pesanan->status, ['menunggu_pembayaran', 'ditolak']))
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">1. Transfer pembayaran</h6></div>
                    <div class="card-body">
                        <p class="mb-2">Transfer tepat sebesar:</p>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="fs-3 fw-bold text-primary" id="nominal">Rp{{ number_format($pesanan->nominal, 0, ',', '.') }}</span>
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-salin="{{ $pesanan->nominal }}">
                                <i class="bi bi-clipboard"></i> Salin
                            </button>
                        </div>

                        @forelse($rekening as $r)
                            <div class="border rounded-3 p-3 mb-2 d-flex justify-content-between align-items-center
                                        {{ $r['metode'] === $pesanan->metode_bayar ? 'border-primary' : '' }}">
                                <div>
                                    <div class="fw-semibold">{{ $r['metode'] }}</div>
                                    <div class="small text-muted">a.n. {{ $r['atas_nama'] }}</div>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold">{{ $r['nomor'] }}</span>
                                    <button type="button" class="btn btn-sm btn-outline-secondary" data-salin="{{ preg_replace('/\D/', '', $r['nomor']) }}">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="alert alert-warning small mb-0">
                                Hubungi WhatsApp <b>{{ config('tobsis.whatsapp') }}</b> untuk nomor rekening pembayaran.
                            </div>
                        @endforelse
                        <p class="small text-muted mt-2 mb-0">Tulis kode <b>{{ $pesanan->kode_pesanan }}</b> pada berita transfer.</p>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">2. Unggah bukti pembayaran</h6></div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('langganan.bukti', $pesanan) }}" enctype="multipart/form-data">
                            @csrf
                            <input type="file" name="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf"
                                   class="form-control @error('bukti_bayar') is-invalid @enderror" required>
                            <div class="form-text">Screenshot / foto struk transfer. JPG, PNG, atau PDF, maks. 2 MB.</div>
                            <button type="submit" class="btn btn-primary mt-3">
                                <i class="bi bi-upload me-1"></i>Kirim bukti pembayaran
                            </button>
                        </form>
                    </div>
                </div>

                @if($pesanan->status === 'menunggu_pembayaran')
                    <form method="POST" action="{{ route('langganan.batal', $pesanan) }}"
                          onsubmit="return confirm('Batalkan pesanan ini?');">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger p-0 small">Batalkan pesanan</button>
                    </form>
                @endif
            @endif

            @if($pesanan->status === 'menunggu_verifikasi')
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body d-flex gap-3 align-items-start">
                        <i class="bi bi-hourglass-split fs-3 text-info"></i>
                        <div>
                            <div class="fw-semibold">Bukti pembayaran sudah kami terima</div>
                            <div class="small text-muted">
                                Dikirim {{ $pesanan->dibayar_at?->translatedFormat('j F Y, H:i') }}.
                                Tim TOBSIS memverifikasi paling lambat 1x24 jam kerja. Perlu cepat?
                                WhatsApp <b>{{ config('tobsis.whatsapp') }}</b> dengan menyebut kode pesanan.
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if($pesanan->status === 'lunas')
                <div class="card border-0 shadow-sm mb-4 border-start border-success border-4">
                    <div class="card-body">
                        <div class="fw-bold text-success mb-1"><i class="bi bi-patch-check-fill me-1"></i>Pembayaran lunas</div>
                        <div class="small mb-3">
                            Akses aktif {{ $pesanan->mulai_aktif->translatedFormat('j F Y') }}
                            s.d. <b>{{ $pesanan->berakhir->translatedFormat('j F Y') }}</b>.
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Buka Dashboard</a>
                            <a href="{{ route('langganan.kuitansi', $pesanan) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                <i class="bi bi-printer me-1"></i>Kuitansi
                            </a>
                            @if(!$pesanan->feedback && (int) $pesanan->user_id === (int) auth()->id())
                                <a href="{{ route('feedback.create', $pesanan) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-chat-heart me-1"></i>Beri feedback (1 menit)
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Detail pesanan</h6></div>
                <div class="card-body small">
                    <dl class="row mb-0">
                        <dt class="col-5 text-muted fw-normal">Paket</dt><dd class="col-7">{{ $pesanan->paket->nama }}</dd>
                        <dt class="col-5 text-muted fw-normal">Nominal</dt><dd class="col-7 fw-semibold">Rp{{ number_format($pesanan->nominal, 0, ',', '.') }}</dd>
                        <dt class="col-5 text-muted fw-normal">Metode</dt><dd class="col-7">{{ $pesanan->metode_bayar ?? '-' }}</dd>
                        <dt class="col-5 text-muted fw-normal">Tanggal pesan</dt><dd class="col-7">{{ $pesanan->tanggal_pesan->translatedFormat('j F Y, H:i') }}</dd>
                        <dt class="col-5 text-muted fw-normal">Pelanggan</dt><dd class="col-7">{{ $pesanan->user->kode_pelanggan }} - {{ $pesanan->user->nama }}</dd>
                        @if($pesanan->catatan_pelanggan)
                            <dt class="col-5 text-muted fw-normal">Catatan</dt><dd class="col-7">{{ $pesanan->catatan_pelanggan }}</dd>
                        @endif
                        @if($pesanan->bukti_bayar)
                            <dt class="col-5 text-muted fw-normal">Bukti bayar</dt>
                            <dd class="col-7"><a href="{{ route('langganan.lihat-bukti', $pesanan) }}" target="_blank">Lihat file</a></dd>
                        @endif
                    </dl>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-salin]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            navigator.clipboard?.writeText(btn.dataset.salin).then(function () {
                var asal = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
                setTimeout(function () { btn.innerHTML = asal; }, 1500);
            });
        });
    });
</script>
@endpush
