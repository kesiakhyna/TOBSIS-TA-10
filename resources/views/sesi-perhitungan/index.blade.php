@extends('layouts.app')

@section('title', 'Manajemen Sesi Perhitungan')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Sesi Perhitungan</h4>
            <p class="text-muted mb-0">
                Kelola sesi perhitungan AHP-TOPSIS untuk menentukan prioritas pengembangan destinasi wisata.
            </p>
        </div>

        <a href="{{ route('sesi-perhitungan.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Buat Sesi Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon">
                        <i class="bi bi-folder2-open"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">{{ $sesi->total() }}</h4>
                        <small class="text-muted">Total Sesi</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">
                            {{ $sesi->getCollection()->where('dipublikasikan', true)->count() }}
                        </h4>
                        <small class="text-muted">Sesi Dipublikasikan di Halaman Ini</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card h-100">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon">
                        <i class="bi bi-table"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">
                            {{ $sesi->getCollection()->sum('matriks_count') }}
                        </h4>
                        <small class="text-muted">Jumlah Snapshot di Halaman Ini</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="mb-3">
                <h5 class="fw-bold mb-1">Daftar Sesi Perhitungan</h5>
                <p class="text-muted small mb-0">
                    Setiap sesi memiliki snapshot data penilaian tersendiri.
                </p>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Nama Sesi</th>
                            <th>Ambang Ulasan</th>
                            <th>Rata-rata Rating</th>
                            <th>Jumlah Nilai Matriks</th>
                            <th>Status Publikasi</th>
                            <th>Tanggal Dibuat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($sesi as $index => $item)
                            <tr>
                                <td>{{ $sesi->firstItem() + $index }}</td>

                                <td>
                                    <div class="fw-semibold">{{ $item->nama }}</div>
                                    <small class="text-muted">
                                        {{ $item->catatan ?: 'Tidak ada catatan' }}
                                    </small>
                                    {{-- [BARU - Minggu 14] pemilik sesi --}}
                                    <div class="small text-muted">
                                        <i class="bi bi-person me-1"></i>{{ $item->pembuat?->nama ?? 'Tim TOBSIS' }}
                                        @if((int) $item->dibuat_oleh !== (int) auth()->id() && !auth()->user()->isAdmin())
                                            <span class="badge bg-light text-dark border">hanya lihat</span>
                                        @endif
                                    </div>
                                </td>

                                <td>{{ $item->ambang_ulasan }}</td>

                                <td>
                                    {{ number_format((float) $item->rata_rata_rating, 3, ',', '.') }}
                                </td>

                                <td>{{ $item->matriks_count }}</td>

                                <td>
                                    @if($item->dipublikasikan)
                                        <span class="badge bg-success">Dipublikasikan</span>
                                    @else
                                        <span class="badge bg-secondary">Belum Dipublikasikan</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $item->created_at?->format('d/m/Y H:i') }}
                                </td>

                                <td class="text-nowrap">
                                    <a href="{{ route('sesi-perhitungan.show', $item->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    {{-- [BARU - Minggu 14] lanjut langsung ke langkah berikutnya --}}
                                    @if($item->hasil_topsis_count > 0)
                                        <a href="{{ route('hasil-prioritas.show', $item->id) }}"
                                           class="btn btn-sm btn-success" title="Lihat Hasil Prioritas">
                                            <i class="bi bi-trophy"></i>
                                        </a>
                                    @elseif($item->konsistensi)
                                        <a href="{{ route('sesi-perhitungan.topsis', $item->id) }}"
                                           class="btn btn-sm btn-outline-success" title="Lanjut ke TOPSIS">
                                            <i class="bi bi-bar-chart-line"></i>
                                        </a>
                                    @else
                                        <a href="{{ route('sesi-perhitungan.ahp', $item->id) }}"
                                           class="btn btn-sm btn-outline-secondary" title="Lanjut ke AHP">
                                            <i class="bi bi-calculator"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <i class="bi bi-folder-x fs-2 text-muted"></i>
                                    <p class="fw-semibold mt-2 mb-1">Belum Ada Sesi Perhitungan</p>
                                    <small class="text-muted">
                                        Silakan buat sesi perhitungan pertama.
                                    </small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $sesi->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

</div>
@endsection
