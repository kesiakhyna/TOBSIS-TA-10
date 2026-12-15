@extends('layouts.app')

@section('title', 'Rekap Feedback')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Rekap Feedback Pelanggan</h4>
        <p class="text-muted mb-0">
            Skor rata-rata per aspek, dibandingkan sebelum dan sesudah iterasi
            ({{ $tanggalIterasi->translatedFormat('j F Y') }}) untuk mengukur dampak perbaikan.
        </p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="small text-muted">Jumlah respons</div>
                <div class="fs-4 fw-bold">{{ $feedback->count() }}</div>
                <div class="small text-muted">{{ $jumlahSebelum }} sebelum &middot; {{ $jumlahSesudah }} sesudah iterasi</div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="small text-muted">Akan merekomendasikan</div>
                <div class="fs-4 fw-bold">{{ $persenRekomendasi === null ? '-' : $persenRekomendasi . '%' }}</div>
                <div class="small text-muted">dari responden yang menjawab</div>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm"><div class="card-body">
                <div class="small text-muted">Catatan</div>
                <div class="small">Feedback Minggu 12 yang dikumpulkan lewat Google Form tidak otomatis masuk; nilainya tetap dari laporan Minggu 13.</div>
            </div></div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Skor per aspek (1-5)</h6></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Aspek</th>
                            <th class="text-center">Sebelum iterasi</th>
                            <th class="text-center">Sesudah iterasi</th>
                            <th class="text-center">Perubahan</th>
                            <th class="text-center">Semua</th>
                            <th class="text-center">Skor ≤ 3</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($rekap as $r)
                            @php $delta = ($r['rata_sebelum'] !== null && $r['rata_sesudah'] !== null) ? $r['rata_sesudah'] - $r['rata_sebelum'] : null; @endphp
                            <tr>
                                <td>{{ $r['label'] }}</td>
                                <td class="text-center">{{ $r['rata_sebelum'] !== null ? number_format($r['rata_sebelum'], 2, ',', '.') : '-' }}</td>
                                <td class="text-center">{{ $r['rata_sesudah'] !== null ? number_format($r['rata_sesudah'], 2, ',', '.') : '-' }}</td>
                                <td class="text-center">
                                    @if($delta !== null)
                                        <span class="{{ $delta > 0 ? 'text-success' : ($delta < 0 ? 'text-danger' : '') }} fw-semibold">
                                            {{ $delta > 0 ? '+' : '' }}{{ number_format($delta, 2, ',', '.') }}
                                        </span>
                                    @else - @endif
                                </td>
                                <td class="text-center">{{ $r['rata_semua'] !== null ? number_format($r['rata_semua'], 2, ',', '.') : '-' }}</td>
                                <td class="text-center {{ $r['skor_rendah'] > 0 ? 'text-danger fw-semibold' : '' }}">{{ $r['skor_rendah'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3"><h6 class="fw-bold mb-0">Semua respons</h6></div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th><th>Pelanggan</th>
                            @foreach(\App\Models\Feedback::ASPEK as $label)
                                <th class="text-center small">{{ \Illuminate\Support\Str::limit($label, 14) }}</th>
                            @endforeach
                            <th class="text-center">Rekomendasi</th>
                            <th>Kendala / saran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feedback as $f)
                            <tr>
                                <td class="small text-nowrap">{{ $f->created_at->translatedFormat('j M Y') }}</td>
                                <td class="small">{{ $f->user?->kode_pelanggan }} - {{ $f->user?->nama }}</td>
                                @foreach(array_keys(\App\Models\Feedback::ASPEK) as $kolom)
                                    <td class="text-center {{ $f->{$kolom} <= 3 ? 'text-danger fw-semibold' : '' }}">{{ $f->{$kolom} }}</td>
                                @endforeach
                                <td class="text-center">{{ $f->akan_merekomendasikan === null ? '-' : ($f->akan_merekomendasikan ? 'Ya' : 'Tidak') }}</td>
                                <td class="small">
                                    @if($f->paling_bernilai)<div><b>Bernilai:</b> {{ $f->paling_bernilai }}</div>@endif
                                    @if($f->kendala)<div><b>Kendala:</b> {{ $f->kendala }}</div>@endif
                                    @if($f->saran)<div><b>Saran:</b> {{ $f->saran }}</div>@endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted py-4">Belum ada feedback dari aplikasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
