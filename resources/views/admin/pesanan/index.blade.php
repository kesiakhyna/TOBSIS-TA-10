@extends('layouts.app')

@section('title', 'Pesanan & Transaksi')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Pesanan & Transaksi</h4>
            <p class="text-muted mb-0">Verifikasi pembayaran pelanggan dan catat transaksi dari channel lain.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.pesanan.ekspor') }}" class="btn btn-outline-success">
                <i class="bi bi-file-earmark-spreadsheet me-1"></i>Unduh CSV
            </a>
            <a href="{{ route('admin.pesanan.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Catat Transaksi Manual
            </a>
        </div>
    </div>

    @include('partials.alert')

    {{-- FILTER STATUS --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.pesanan.index', ['cari' => $cari]) }}"
           class="btn btn-sm {{ !$status ? 'btn-dark' : 'btn-outline-secondary' }}">
            Semua <span class="badge bg-light text-dark ms-1">{{ $jumlahPerStatus->sum() }}</span>
        </a>
        @foreach(\App\Models\Pesanan::STATUS as $kode => $label)
            <a href="{{ route('admin.pesanan.index', ['status' => $kode, 'cari' => $cari]) }}"
               class="btn btn-sm {{ $status === $kode ? 'btn-dark' : 'btn-outline-secondary' }}">
                {{ $label }}
                <span class="badge {{ $kode === 'menunggu_verifikasi' && ($jumlahPerStatus[$kode] ?? 0) > 0 ? 'bg-danger' : 'bg-light text-dark' }} ms-1">
                    {{ $jumlahPerStatus[$kode] ?? 0 }}
                </span>
            </a>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <form method="GET" class="d-flex gap-2" style="max-width: 420px;">
                @if($status) <input type="hidden" name="status" value="{{ $status }}"> @endif
                <input type="text" name="cari" value="{{ $cari }}" class="form-control form-control-sm"
                       placeholder="Cari kode pesanan, nama, kode pelanggan, instansi">
                <button class="btn btn-sm btn-primary"><i class="bi bi-search"></i></button>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Kode Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Paket</th>
                            <th class="text-end">Nominal</th>
                            <th>Channel</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesanan as $p)
                            <tr class="{{ $p->status === 'menunggu_verifikasi' ? 'table-info' : '' }}">
                                <td class="small text-nowrap">{{ $p->tanggal_pesan->translatedFormat('j M Y') }}</td>
                                <td class="fw-semibold small">{{ $p->kode_pesanan }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $p->user->nama }}</div>
                                    <div class="small text-muted">{{ $p->user->kode_pelanggan }} &middot; {{ $p->user->instansi }}</div>
                                </td>
                                <td class="small">{{ $p->paket->nama }}</td>
                                <td class="text-end">Rp{{ number_format($p->nominal, 0, ',', '.') }}</td>
                                <td class="small">{{ $p->labelChannel() }}</td>
                                <td><span class="badge bg-{{ $p->warnaStatus() }}">{{ $p->labelStatus() }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('admin.pesanan.show', $p) }}"
                                       class="btn btn-sm {{ $p->status === 'menunggu_verifikasi' ? 'btn-primary' : 'btn-outline-primary' }}">
                                        {{ $p->status === 'menunggu_verifikasi' ? 'Verifikasi' : 'Detail' }}
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($pesanan->hasPages())
            <div class="card-footer bg-white">{{ $pesanan->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</div>
@endsection
