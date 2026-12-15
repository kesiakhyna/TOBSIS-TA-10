@extends('layouts.app')

@section('title', 'Data Pelanggan')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Pelanggan</h4>
            <p class="text-muted mb-0">Akun pelanggan, status langganan, dan riwayat pembelian.</p>
        </div>
        <a href="{{ route('admin.pelanggan.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i>Tambah Pelanggan
        </a>
    </div>

    @include('partials.alert')

    <div class="row g-3 mb-4">
        @foreach([
            ['Total pelanggan', $ringkasan['total'], 'bi-people', 'primary'],
            ['Langganan aktif', $ringkasan['aktif'], 'bi-patch-check', 'success'],
            ['Repeat buyer (≥ 2 transaksi)', $ringkasan['repeat'], 'bi-arrow-repeat', 'warning'],
        ] as [$label, $nilai, $ikon, $warna])
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-{{ $warna }} bg-opacity-10 text-{{ $warna }} d-flex align-items-center justify-content-center"
                             style="width:46px;height:46px;"><i class="bi {{ $ikon }} fs-5"></i></div>
                        <div>
                            <div class="fs-4 fw-bold">{{ $nilai }}</div>
                            <div class="small text-muted">{{ $label }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <form method="GET" class="d-flex gap-2" style="max-width: 420px;">
                <input type="text" name="cari" value="{{ $cari }}" class="form-control form-control-sm"
                       placeholder="Cari nama, kode, instansi, email">
                <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama / Instansi</th>
                            <th>Kontak</th>
                            <th class="text-center">Transaksi</th>
                            <th class="text-end">Total belanja</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggan as $u)
                            @php $aktif = $u->aktif_sampai && $u->aktif_sampai >= $hariIni; @endphp
                            <tr class="{{ session('pelanggan_baru') == $u->id ? 'table-success' : '' }}">
                                <td class="fw-semibold">{{ $u->kode_pelanggan ?? '-' }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $u->nama }}</div>
                                    <div class="small text-muted">{{ $u->instansi ?? '-' }}</div>
                                </td>
                                <td class="small">
                                    {{ $u->email }}<br>
                                    @if($u->no_hp)
                                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', $u->no_hp)) }}" target="_blank">
                                            <i class="bi bi-whatsapp"></i> {{ $u->no_hp }}
                                        </a>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{ $u->jumlah_transaksi }}
                                    @if($u->jumlah_transaksi >= 2)<span class="badge bg-warning text-dark ms-1">repeat</span>@endif
                                </td>
                                <td class="text-end">Rp{{ number_format((int) $u->total_belanja, 0, ',', '.') }}</td>
                                <td>
                                    @if($aktif)
                                        <span class="badge bg-success">Aktif s.d. {{ \Illuminate\Support\Carbon::parse($u->aktif_sampai)->translatedFormat('j M Y') }}</span>
                                    @elseif($u->aktif_sampai)
                                        <span class="badge bg-secondary">Berakhir {{ \Illuminate\Support\Carbon::parse($u->aktif_sampai)->translatedFormat('j M Y') }}</span>
                                    @else
                                        <span class="badge bg-light text-dark border">Belum berlangganan</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.pesanan.create', ['pelanggan' => $u->id]) }}" class="btn btn-sm btn-outline-primary">
                                        Catat transaksi
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pelanggan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($pelanggan->hasPages())
            <div class="card-footer bg-white">{{ $pelanggan->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</div>
@endsection
