@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
<div class="container auth-wrap py-4">
    <div class="row justify-content-center w-100 g-0">
        <div class="col-lg-10">
            <div class="card auth-card overflow-hidden">
                <div class="row g-0">
                    <div class="col-lg-4 auth-side p-4 p-lg-5">
                        <h4 class="fw-bold mb-3">Mulai pakai TOBSIS</h4>
                        <ol class="small opacity-75 ps-3 mb-4">
                            <li class="mb-2">Buat akun (1 menit)</li>
                            <li class="mb-2">Pilih paket & transfer</li>
                            <li class="mb-2">Unggah bukti pembayaran</li>
                            <li>Akses aktif setelah diverifikasi tim (maks. 1x24 jam kerja)</li>
                        </ol>
                        <div class="small opacity-75">
                            <i class="bi bi-whatsapp me-1"></i>Butuh bantuan pendaftaran?<br>
                            WhatsApp <b>{{ config('tobsis.whatsapp') }}</b>
                        </div>
                    </div>

                    <div class="col-lg-8 bg-white p-4 p-lg-5">
                        <h4 class="fw-bold mb-1">Daftar akun</h4>
                        <p class="text-muted small mb-4">
                            Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>.
                        </p>

                        @include('partials.alert')

                        <form method="POST" action="{{ route('register.proses') }}" novalidate>
                            @csrf
                            @if($paketDipilih)
                                <input type="hidden" name="paket" value="{{ $paketDipilih }}">
                            @endif

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nama" class="form-label">Nama lengkap</label>
                                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                                           class="form-control @error('nama') is-invalid @enderror" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="no_hp" class="form-label">Nomor WhatsApp</label>
                                    <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}"
                                           class="form-control @error('no_hp') is-invalid @enderror"
                                           placeholder="081234567890" required>
                                    <div class="form-text">Dipakai tim untuk konfirmasi pembayaran.</div>
                                </div>

                                <div class="col-12">
                                    <label for="instansi" class="form-label">Instansi / lembaga</label>
                                    <input type="text" id="instansi" name="instansi" value="{{ old('instansi') }}"
                                           class="form-control @error('instansi') is-invalid @enderror"
                                           placeholder="Contoh: Dinas Pariwisata Kab. Toba / Pokdarwis Desa ..." required>
                                </div>

                                <div class="col-12">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                           class="form-control @error('email') is-invalid @enderror" required>
                                </div>

                                <div class="col-md-6">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" id="password" name="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           autocomplete="new-password" required>
                                    <div class="form-text">Minimal 8 karakter.</div>
                                </div>

                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label">Ulangi password</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                           class="form-control" autocomplete="new-password" required>
                                </div>

                                <div class="col-12">
                                    <div class="form-check">
                                        <input class="form-check-input @error('setuju') is-invalid @enderror"
                                               type="checkbox" name="setuju" id="setuju" value="1" @checked(old('setuju'))>
                                        <label class="form-check-label small" for="setuju">
                                            Data di atas benar dan saya bersedia dihubungi tim TOBSIS terkait pesanan.
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mt-4">
                                <i class="bi bi-person-plus me-1"></i>Buat akun
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
