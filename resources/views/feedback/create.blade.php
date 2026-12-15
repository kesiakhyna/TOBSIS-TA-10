@extends('layouts.app')

@section('title', 'Beri Feedback')

@push('styles')
<style>
    .skor-grup .btn-check:checked + .btn { background: #0D6EFD; color: #fff; border-color: #0D6EFD; }
    .skor-grup .btn { min-width: 44px; }
</style>
@endpush

@section('content')
<div class="container-fluid" style="max-width: 860px;">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Bagaimana pengalaman Anda dengan TOBSIS?</h4>
        <p class="text-muted mb-0">
            Pesanan {{ $pesanan->kode_pesanan }} &middot; {{ $pesanan->paket->nama }}.
            Jawaban Anda kami pakai untuk memilih perbaikan berikutnya.
        </p>
    </div>

    @include('partials.alert')

    <form method="POST" action="{{ route('feedback.store', $pesanan) }}" class="card border-0 shadow-sm">
        @csrf
        <div class="card-body p-4">

            <p class="small text-muted">Skala 1 = sangat tidak puas, 5 = sangat puas.</p>

            @foreach($aspek as $kolom => $label)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 border-bottom">
                    <div class="fw-semibold">{{ $label }}</div>
                    <div class="btn-group skor-grup" role="group" aria-label="{{ $label }}">
                        @for($n = 1; $n <= 5; $n++)
                            <input type="radio" class="btn-check" name="{{ $kolom }}" id="{{ $kolom }}{{ $n }}"
                                   value="{{ $n }}" @checked((int) old($kolom) === $n) required>
                            <label class="btn btn-outline-secondary" for="{{ $kolom }}{{ $n }}">{{ $n }}</label>
                        @endfor
                    </div>
                </div>
            @endforeach

            <div class="py-3 border-bottom">
                <div class="fw-semibold mb-2">Apakah Anda akan merekomendasikan TOBSIS ke instansi lain?</div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="akan_merekomendasikan" id="rek1" value="1" @checked(old('akan_merekomendasikan') === '1') required>
                    <label class="form-check-label" for="rek1">Ya</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="akan_merekomendasikan" id="rek0" value="0" @checked(old('akan_merekomendasikan') === '0')>
                    <label class="form-check-label" for="rek0">Tidak</label>
                </div>
            </div>

            <div class="row g-3 pt-3">
                <div class="col-12">
                    <label class="form-label fw-semibold" for="paling_bernilai">Fitur apa yang paling bermanfaat?</label>
                    <textarea class="form-control" name="paling_bernilai" id="paling_bernilai" rows="2">{{ old('paling_bernilai') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold" for="kendala">Kendala yang Anda alami</label>
                    <textarea class="form-control" name="kendala" id="kendala" rows="2"
                              placeholder="Contoh: istilah di halaman AHP sulit dipahami">{{ old('kendala') }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold" for="saran">Saran perbaikan</label>
                    <textarea class="form-control" name="saran" id="saran" rows="2">{{ old('saran') }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-4">
                <i class="bi bi-send me-1"></i>Kirim feedback
            </button>
            <a href="{{ route('langganan.index') }}" class="btn btn-link mt-4">Nanti saja</a>
        </div>
    </form>
</div>
@endsection
