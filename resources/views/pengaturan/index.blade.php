@extends('layouts.app')

@section('title', 'Pengaturan Akun')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Pengaturan Akun</h4>
        <p class="text-muted mb-0">Perbarui data profil dan password Anda.</p>
    </div>

    @include('partials.alert')

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-person-vcard me-2 text-primary"></i>Profil</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pengaturan.profil') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            @if($user->kode_pelanggan)
                                <div class="col-md-4">
                                    <label class="form-label small">Kode pelanggan</label>
                                    <input type="text" class="form-control" value="{{ $user->kode_pelanggan }}" disabled>
                                </div>
                            @endif
                            <div class="{{ $user->kode_pelanggan ? 'col-md-8' : 'col-12' }}">
                                <label for="nama" class="form-label small">Nama lengkap</label>
                                <input type="text" name="nama" id="nama" value="{{ old('nama', $user->nama) }}"
                                       class="form-control @error('nama') is-invalid @enderror" required>
                            </div>
                            <div class="col-12">
                                <label for="instansi" class="form-label small">Instansi / lembaga</label>
                                <input type="text" name="instansi" id="instansi" value="{{ old('instansi', $user->instansi) }}"
                                       class="form-control @error('instansi') is-invalid @enderror">
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label small">Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                       class="form-control @error('email') is-invalid @enderror" required>
                            </div>
                            <div class="col-md-6">
                                <label for="no_hp" class="form-label small">Nomor WhatsApp</label>
                                <input type="tel" name="no_hp" id="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                                       class="form-control @error('no_hp') is-invalid @enderror">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mt-3">Simpan profil</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-shield-lock me-2 text-primary"></i>Ganti password</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('pengaturan.password') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="password_lama" class="form-label small">Password lama</label>
                            <input type="password" name="password_lama" id="password_lama"
                                   class="form-control @error('password_lama') is-invalid @enderror" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label small">Password baru</label>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror" required>
                            <div class="form-text">Minimal 8 karakter.</div>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label small">Ulangi password baru</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-outline-primary">Ganti password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
