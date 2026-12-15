@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
<div class="container auth-wrap py-4">
    <div class="row justify-content-center w-100 g-0">
        <div class="col-lg-9">
            <div class="card auth-card overflow-hidden">
                <div class="row g-0">
                    <div class="col-lg-5 auth-side p-4 p-lg-5 d-flex flex-column justify-content-center">
                        <h3 class="fw-bold mb-2">Selamat datang kembali</h3>
                        <p class="mb-4 opacity-75">
                            Masuk untuk melihat prioritas pengembangan destinasi wisata Kabupaten Toba
                            berbasis AHP-TOPSIS.
                        </p>
                        <ul class="list-unstyled small mb-0 opacity-75">
                            <li class="mb-2"><i class="bi bi-check2-circle me-2"></i>Hitung bobot kriteria sesuai prioritas instansi Anda</li>
                            <li class="mb-2"><i class="bi bi-check2-circle me-2"></i>Peringkat destinasi lengkap dengan nilai preferensi</li>
                            <li><i class="bi bi-check2-circle me-2"></i>Cetak hasil untuk bahan rapat perencanaan</li>
                        </ul>
                    </div>

                    <div class="col-lg-7 bg-white p-4 p-lg-5">
                        <h4 class="fw-bold mb-1">Masuk</h4>
                        <p class="text-muted small mb-4">
                            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>.
                        </p>

                        @include('partials.alert')

                        <form method="POST" action="{{ route('login.proses') }}" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="nama@instansi.go.id" autocomplete="email" autofocus required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <input type="password" id="password" name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           autocomplete="current-password" required>
                                    <button class="btn btn-outline-secondary" type="button" data-toggle-password="password"
                                            aria-label="Tampilkan password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="ingat" id="ingat" value="1">
                                <label class="form-check-label small" for="ingat">Ingat saya di perangkat ini</label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                            </button>
                        </form>

                        <p class="small text-muted mt-4 mb-0">
                            Lupa password? Hubungi tim TOBSIS di WhatsApp
                            <b>{{ config('tobsis.whatsapp') }}</b>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.togglePassword);
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            btn.querySelector('i').className = tampil ? 'bi bi-eye-slash' : 'bi bi-eye';
        });
    });
</script>
@endpush
