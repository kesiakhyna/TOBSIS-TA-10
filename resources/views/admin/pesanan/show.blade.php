@extends('layouts.app')

@section('title', 'Pesanan ' . $pesanan->kode_pesanan)

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <a href="{{ route('admin.pesanan.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Daftar pesanan</a>
        <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
            <h4 class="fw-bold mb-0">{{ $pesanan->kode_pesanan }}</h4>
            <span class="badge bg-{{ $pesanan->warnaStatus() }} fs-6">{{ $pesanan->labelStatus() }}</span>
        </div>
    </div>

    @include('partials.alert')

    <div class="row g-4">
        <div class="col-lg-7">

            {{-- BUKTI BAYAR --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between">
                    <h6 class="fw-bold mb-0">Bukti pembayaran</h6>
                    @if($pesanan->bukti_bayar)
                        <a href="{{ route('langganan.lihat-bukti', $pesanan) }}" target="_blank" class="small">Buka di tab baru</a>
                    @endif
                </div>
                <div class="card-body text-center">
                    @if($pesanan->bukti_bayar && \Illuminate\Support\Str::endsWith(strtolower($pesanan->bukti_bayar), ['.jpg', '.jpeg', '.png']))
                        <img src="{{ route('langganan.lihat-bukti', $pesanan) }}" alt="Bukti pembayaran"
                             class="img-fluid rounded border" style="max-height: 460px;">
                    @elseif($pesanan->bukti_bayar)
                        <a href="{{ route('langganan.lihat-bukti', $pesanan) }}" target="_blank" class="btn btn-outline-primary">
                            <i class="bi bi-file-earmark-pdf me-1"></i>Buka bukti (PDF)
                        </a>
                    @else
                        <p class="text-muted mb-0">Belum ada bukti pembayaran.</p>
                    @endif
                </div>
            </div>

            {{-- AKSI VERIFIKASI --}}
            @if($pesanan->status === 'menunggu_verifikasi')
                <div class="card border-0 shadow-sm mb-4 border-start border-primary border-4">
                    <div class="card-body">
                        <h6 class="fw-bold">Cocokkan sebelum menyetujui</h6>
                        <ul class="small mb-3">
                            <li>Nominal di bukti = <b>Rp{{ number_format($pesanan->nominal, 0, ',', '.') }}</b></li>
                            <li>Dana sudah masuk ke rekening / e-wallet tim</li>
                        </ul>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <form method="POST" action="{{ route('admin.pesanan.verifikasi', $pesanan) }}">
                                    @csrf
                                    <input type="text" name="catatan_admin" class="form-control form-control-sm mb-2"
                                           placeholder="Catatan (opsional)">
                                    <button class="btn btn-success w-100" onclick="return confirm('Setujui pembayaran dan aktifkan akses?')">
                                        <i class="bi bi-check2-circle me-1"></i>Setujui & aktifkan
                                    </button>
                                </form>
                            </div>
                            <div class="col-md-6">
                                <form method="POST" action="{{ route('admin.pesanan.tolak', $pesanan) }}">
                                    @csrf
                                    <input type="text" name="catatan_admin" class="form-control form-control-sm mb-2"
                                           placeholder="Alasan penolakan (wajib)" required>
                                    <button class="btn btn-outline-danger w-100">
                                        <i class="bi bi-x-circle me-1"></i>Tolak
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            @if($pesanan->feedback)
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Feedback pelanggan</h6></div>
                    <div class="card-body small">
                        @foreach(\App\Models\Feedback::ASPEK as $kolom => $label)
                            <div class="d-flex justify-content-between border-bottom py-1">
                                <span>{{ $label }}</span>
                                <b class="{{ $pesanan->feedback->{$kolom} <= 3 ? 'text-danger' : '' }}">{{ $pesanan->feedback->{$kolom} }}/5</b>
                            </div>
                        @endforeach
                        @if($pesanan->feedback->kendala)<p class="mt-2 mb-1"><b>Kendala:</b> {{ $pesanan->feedback->kendala }}</p>@endif
                        @if($pesanan->feedback->saran)<p class="mb-0"><b>Saran:</b> {{ $pesanan->feedback->saran }}</p>@endif
                    </div>
                </div>
            @endif
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Detail</h6></div>
                <div class="card-body small">
                    <dl class="row mb-0">
                        <dt class="col-5 text-muted fw-normal">Pelanggan</dt>
                        <dd class="col-7"><b>{{ $pesanan->user->kode_pelanggan }}</b> - {{ $pesanan->user->nama }}</dd>
                        <dt class="col-5 text-muted fw-normal">Instansi</dt><dd class="col-7">{{ $pesanan->user->instansi ?? '-' }}</dd>
                        <dt class="col-5 text-muted fw-normal">WhatsApp</dt>
                        <dd class="col-7">
                            @if($pesanan->user->no_hp)
                                <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $pesanan->user->no_hp)) }}?text={{ urlencode('Halo ' . $pesanan->user->nama . ', pembayaran TOBSIS ' . $pesanan->kode_pesanan . ' ') }}"
                                   target="_blank">{{ $pesanan->user->no_hp }}</a>
                            @else - @endif
                        </dd>
                        <dt class="col-5 text-muted fw-normal">Paket</dt><dd class="col-7">{{ $pesanan->paket->nama }}</dd>
                        <dt class="col-5 text-muted fw-normal">Nominal</dt><dd class="col-7 fw-semibold">Rp{{ number_format($pesanan->nominal, 0, ',', '.') }}</dd>
                        <dt class="col-5 text-muted fw-normal">Channel</dt><dd class="col-7">{{ $pesanan->labelChannel() }}</dd>
                        <dt class="col-5 text-muted fw-normal">Metode</dt><dd class="col-7">{{ $pesanan->metode_bayar ?? '-' }}</dd>
                        <dt class="col-5 text-muted fw-normal">Dipesan</dt><dd class="col-7">{{ $pesanan->tanggal_pesan->translatedFormat('j M Y, H:i') }}</dd>
                        <dt class="col-5 text-muted fw-normal">Bukti dikirim</dt><dd class="col-7">{{ $pesanan->dibayar_at?->translatedFormat('j M Y, H:i') ?? '-' }}</dd>
                        @if($pesanan->diverifikasi_at)
                            <dt class="col-5 text-muted fw-normal">Diverifikasi</dt>
                            <dd class="col-7">{{ $pesanan->diverifikasi_at->translatedFormat('j M Y, H:i') }} oleh {{ $pesanan->verifikator?->nama ?? '-' }}</dd>
                        @endif
                        @if($pesanan->mulai_aktif)
                            <dt class="col-5 text-muted fw-normal">Masa aktif</dt>
                            <dd class="col-7">{{ $pesanan->mulai_aktif->translatedFormat('j M Y') }} - {{ $pesanan->berakhir->translatedFormat('j M Y') }}</dd>
                        @endif
                        @if($pesanan->catatan_pelanggan)
                            <dt class="col-5 text-muted fw-normal">Catatan pelanggan</dt><dd class="col-7">{{ $pesanan->catatan_pelanggan }}</dd>
                        @endif
                        @if($pesanan->catatan_admin)
                            <dt class="col-5 text-muted fw-normal">Catatan admin</dt><dd class="col-7">{{ $pesanan->catatan_admin }}</dd>
                        @endif
                    </dl>
                    @if($pesanan->status === 'lunas')
                        <a href="{{ route('langganan.kuitansi', $pesanan) }}" target="_blank" class="btn btn-sm btn-outline-secondary mt-3">
                            <i class="bi bi-printer me-1"></i>Kuitansi
                        </a>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Riwayat pelanggan ini</h6></div>
                <ul class="list-group list-group-flush small">
                    @forelse($riwayatPelanggan as $r)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $r->tanggal_pesan->translatedFormat('j M Y') }} &middot; {{ $r->paket->nama }}</span>
                            <span class="badge bg-{{ $r->warnaStatus() }}">{{ $r->labelStatus() }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Transaksi pertama pelanggan ini.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
