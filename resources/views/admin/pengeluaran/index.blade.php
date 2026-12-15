@extends('layouts.app')

@section('title', 'Pengeluaran')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Pengeluaran Usaha</h4>
            <p class="text-muted mb-0">Catatan biaya per item beserta bukti, dikelompokkan sesuai kategori RAB.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.laporan.keuangan') }}" class="btn btn-outline-primary">
                <i class="bi bi-graph-up me-1"></i>Laporan Keuangan
            </a>
            <a href="{{ route('admin.pengeluaran.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Catat Pengeluaran
            </a>
        </div>
    </div>

    @include('partials.alert')

    <div class="row g-3 mb-4">
        @foreach(\App\Models\Pengeluaran::KATEGORI as $kode => $label)
            <div class="col-6 col-xl-3">
                <a href="{{ route('admin.pengeluaran.index', $kategori === $kode ? [] : ['kategori' => $kode]) }}"
                   class="card border-0 shadow-sm text-decoration-none text-reset h-100 {{ $kategori === $kode ? 'border border-primary' : '' }}">
                    <div class="card-body">
                        <div class="small text-muted">{{ $label }}</div>
                        <div class="fs-5 fw-bold">Rp{{ number_format((int) ($totalPerKategori[$kode] ?? 0), 0, ',', '.') }}</div>
                        <div class="small text-muted">
                            RAB Rp{{ number_format((int) config("tobsis.rab.$kode", 0), 0, ',', '.') }}
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Uraian</th>
                            <th class="text-end">Nominal</th>
                            <th>Bukti</th>
                            <th>Dicatat oleh</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pengeluaran as $k)
                            <tr>
                                <td class="text-nowrap small">{{ $k->tanggal->translatedFormat('j M Y') }}</td>
                                <td class="small">{{ $k->labelKategori() }}</td>
                                <td>{{ $k->uraian }}</td>
                                <td class="text-end">Rp{{ number_format($k->nominal, 0, ',', '.') }}</td>
                                <td>
                                    @if($k->bukti)
                                        <a href="{{ route('admin.pengeluaran.bukti', $k) }}" target="_blank" class="small">
                                            <i class="bi bi-paperclip"></i> Lihat
                                        </a>
                                    @else
                                        <span class="badge bg-warning text-dark">Belum ada</span>
                                    @endif
                                </td>
                                <td class="small text-muted">{{ $k->pencatat?->nama ?? '-' }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.pengeluaran.edit', $k) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.pengeluaran.destroy', $k) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus pengeluaran ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">Belum ada pengeluaran tercatat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($pengeluaran->hasPages())
            <div class="card-footer bg-white">{{ $pengeluaran->links('pagination::bootstrap-5') }}</div>
        @endif
    </div>
</div>
@endsection
