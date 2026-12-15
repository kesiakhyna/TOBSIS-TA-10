@extends('layouts.app')

@section('title', 'Langganan Saya')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Langganan Saya</h4>
            <p class="text-muted mb-0">Status akses, pilihan paket, dan riwayat pembayaran.</p>
        </div>
        <span class="badge bg-light text-dark border fs-6">
            Kode pelanggan: <b>{{ auth()->user()->kode_pelanggan ?? '-' }}</b>
        </span>
    </div>

    @include('partials.alert')

    {{-- STATUS --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            @if($langgananAktif)
                @php $sisaHari = (int) now()->startOfDay()->diffInDays($berakhirTerakhir, false) + 1; @endphp
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                         style="width:52px;height:52px;"><i class="bi bi-patch-check-fill fs-4"></i></div>
                    <div>
                        <div class="fw-bold">Langganan aktif</div>
                        <div class="text-muted small">
                            Berlaku sampai <b>{{ $berakhirTerakhir->translatedFormat('j F Y') }}</b>
                            ({{ $sisaHari }} hari lagi)
                        </div>
                    </div>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-primary">
                    <i class="bi bi-speedometer2 me-1"></i>Buka Dashboard
                </a>
            @elseif($pesananBerjalan)
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center"
                         style="width:52px;height:52px;"><i class="bi bi-hourglass-split fs-4"></i></div>
                    <div>
                        <div class="fw-bold">{{ $pesananBerjalan->labelStatus() }}</div>
                        <div class="text-muted small">
                            Pesanan {{ $pesananBerjalan->kode_pesanan }} &middot;
                            {{ $pesananBerjalan->paket->nama }} &middot;
                            Rp{{ number_format($pesananBerjalan->nominal, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
                <a href="{{ route('langganan.show', $pesananBerjalan) }}" class="btn btn-warning">
                    {{ $pesananBerjalan->status === 'menunggu_pembayaran' ? 'Unggah bukti pembayaran' : 'Lihat status' }}
                </a>
            @else
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-secondary bg-opacity-10 text-secondary d-flex align-items-center justify-content-center"
                         style="width:52px;height:52px;"><i class="bi bi-lock fs-4"></i></div>
                    <div>
                        <div class="fw-bold">{{ $pernahBerlangganan ? 'Langganan sudah berakhir' : 'Belum berlangganan' }}</div>
                        <div class="text-muted small">
                            {{ $pernahBerlangganan
                                ? 'Perpanjang sekarang dengan harga promo Rp40.000.'
                                : 'Pilih paket di bawah untuk membuka fitur analisis AHP-TOPSIS.' }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- PAKET --}}
    <h5 class="fw-bold mb-3">{{ $langgananAktif ? 'Perpanjang lebih awal' : 'Pilih paket' }}</h5>
    @if($langgananAktif)
        <p class="text-muted small mt-n2">Masa aktif baru otomatis disambung setelah tanggal berakhir, tidak ada hari yang hangus.</p>
    @endif

    <div class="row g-3 mb-4">
        @foreach($paket as $p)
            @php $boleh = !$p->khusus_perpanjangan || $pernahBerlangganan; @endphp
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 shadow-sm {{ $p->khusus_perpanjangan && $boleh ? 'border-success' : 'border-0' }}">
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start">
                            <h6 class="fw-bold mb-1">{{ $p->nama }}</h6>
                            @if($p->hemat() > 0)
                                <span class="badge bg-success">Hemat Rp{{ number_format($p->hemat(), 0, ',', '.') }}</span>
                            @endif
                        </div>
                        @if($p->harga_normal)
                            <div class="text-muted small"><s>Rp{{ number_format($p->harga_normal, 0, ',', '.') }}</s></div>
                        @endif
                        <div class="fs-3 fw-bold text-primary">Rp{{ number_format($p->harga, 0, ',', '.') }}</div>
                        <div class="text-muted small mb-2">{{ $p->durasi_bulan }} bulan akses</div>
                        <p class="small text-muted">{{ $p->keterangan }}</p>

                        <div class="mt-auto">
                            @if($boleh)
                                <a href="{{ route('langganan.checkout', ['paket' => $p->kode]) }}"
                                   class="btn {{ $p->khusus_perpanjangan ? 'btn-success' : 'btn-primary' }} w-100
                                          {{ $pesananBerjalan ? 'disabled' : '' }}">
                                    Pilih paket ini
                                </a>
                            @else
                                <button class="btn btn-outline-secondary w-100" disabled>
                                    Khusus pelanggan yang pernah berlangganan
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- RIWAYAT --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0"><i class="bi bi-receipt me-2 text-primary"></i>Riwayat pesanan</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Tanggal</th>
                            <th>Paket</th>
                            <th class="text-end">Nominal</th>
                            <th>Status</th>
                            <th>Masa aktif</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $r)
                            <tr>
                                <td class="fw-semibold">{{ $r->kode_pesanan }}</td>
                                <td>{{ $r->tanggal_pesan->translatedFormat('j M Y') }}</td>
                                <td>{{ $r->paket->nama }}</td>
                                <td class="text-end">Rp{{ number_format($r->nominal, 0, ',', '.') }}</td>
                                <td><span class="badge bg-{{ $r->warnaStatus() }}">{{ $r->labelStatus() }}</span></td>
                                <td class="small">
                                    @if($r->mulai_aktif)
                                        {{ $r->mulai_aktif->translatedFormat('j M') }} - {{ $r->berakhir->translatedFormat('j M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('langganan.show', $r) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    @if($r->status === 'lunas')
                                        <a href="{{ route('langganan.kuitansi', $r) }}" class="btn btn-sm btn-outline-secondary" target="_blank">Kuitansi</a>
                                        @if(!$r->feedback)
                                            <a href="{{ route('feedback.create', $r) }}" class="btn btn-sm btn-warning">Beri feedback</a>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
