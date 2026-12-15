@extends('layouts.app')

@section('title', 'Hasil Prioritas')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Hasil Prioritas</h4>
        <p class="text-muted mb-0">Pilih sesi perhitungan untuk melihat urutan destinasi yang paling layak dikembangkan.</p>
    </div>

    @include('partials.alert')

    @if($sesiList->isEmpty())
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-trophy fs-1 text-muted"></i>
                <p class="mt-3 mb-1">Belum ada sesi yang memiliki hasil TOPSIS.</p>
                <p class="small text-muted">Buat sesi, isi perbandingan AHP, lalu jalankan TOPSIS.</p>
                <a href="{{ route('sesi-perhitungan.index') }}" class="btn btn-primary btn-sm">Ke Manajemen Sesi</a>
            </div>
        </div>
    @else
        <div class="row g-3">
            @foreach($sesiList as $s)
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100 {{ $s->dipublikasikan ? 'border border-success' : '' }}">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h6 class="fw-bold mb-0">{{ $s->nama }}</h6>
                                @if($s->dipublikasikan)
                                    <span class="badge bg-success">Resmi TOBSIS</span>
                                @endif
                            </div>
                            <div class="small text-muted mb-3">
                                {{ $s->created_at?->translatedFormat('j F Y') }}
                                &middot; {{ $s->hasil_topsis_count }} destinasi
                                @if($s->konsistensi) &middot; CR {{ number_format((float) $s->konsistensi->cr, 4, ',', '.') }} @endif
                                <br>Dibuat oleh {{ $s->pembuat?->nama ?? 'Tim TOBSIS' }}
                            </div>
                            <a href="{{ route('hasil-prioritas.show', $s) }}" class="btn btn-sm btn-primary mt-auto">Lihat hasil</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
