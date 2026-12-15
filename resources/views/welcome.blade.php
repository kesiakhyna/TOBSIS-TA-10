@extends('layouts.guest')

@section('title', 'Beranda')

@push('styles')
<style>
    .hero { background: linear-gradient(135deg, #04345A 0%, #07558A 55%, #1F9D6B 130%); color: #fff; }
    .hero h1 { font-weight: 800; letter-spacing: -.5px; }
    .fitur-ikon { width: 48px; height: 48px; border-radius: 12px; background: #E6F2FB; color: #07558A;
                  display: inline-flex; align-items: center; justify-content: center; font-size: 1.4rem; }
    .paket-card { border: 1px solid #E3EAF1; border-radius: 16px; transition: transform .15s ease, box-shadow .15s ease; }
    .paket-card:hover { transform: translateY(-3px); box-shadow: 0 12px 28px rgba(7,85,138,.10); }
    .paket-card.unggulan { border: 2px solid #0D6EFD; }
    .harga { font-size: 2rem; font-weight: 800; color: #07558A; }
    .langkah-no { width: 34px; height: 34px; border-radius: 50%; background: #0D6EFD; color: #fff;
                  display: inline-flex; align-items: center; justify-content: center; font-weight: 700; }
</style>
@endpush

@section('content')

{{-- HERO --}}
<section class="hero py-5">
    <div class="container py-lg-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-light text-primary mb-3">Sistem Pendukung Keputusan Pariwisata</span>
                <h1 class="display-5 mb-3">Tentukan destinasi wisata yang paling layak dikembangkan, berbasis data.</h1>
                <p class="lead opacity-75 mb-4">
                    TOBSIS mengolah rating, popularitas, aksesibilitas, akomodasi, dan sarana ekonomi
                    destinasi di Kabupaten Toba dengan metode AHP-TOPSIS, lalu menyajikan urutan prioritasnya.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg text-primary fw-semibold">
                        Daftar sekarang
                    </a>
                    <a href="#paket" class="btn btn-outline-light btn-lg">Lihat paket</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-3 text-center">
                    <div class="col-6">
                        <div class="bg-white bg-opacity-10 rounded-4 p-4">
                            <div class="display-6 fw-bold">{{ $jumlahKecamatan }}</div>
                            <div class="small opacity-75">Kecamatan</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white bg-opacity-10 rounded-4 p-4">
                            <div class="display-6 fw-bold">{{ $jumlahDestinasi }}</div>
                            <div class="small opacity-75">Destinasi dinilai</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white bg-opacity-10 rounded-4 p-4">
                            <div class="display-6 fw-bold">5</div>
                            <div class="small opacity-75">Kriteria penilaian</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-white bg-opacity-10 rounded-4 p-4">
                            <div class="display-6 fw-bold">CR&nbsp;≤&nbsp;0,1</div>
                            <div class="small opacity-75">Uji konsistensi AHP</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FITUR --}}
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="fw-bold text-center mb-2">Apa yang Anda dapat</h2>
        <p class="text-muted text-center mb-5">Fokus pada prioritas pengembangan wilayah, bukan rekomendasi wisata untuk turis.</p>
        <div class="row g-4">
            @foreach([
                ['bi-sliders', 'Bobot sesuai kebijakan Anda', 'Isi perbandingan berpasangan AHP sendiri; sistem mengecek konsistensi (CR) otomatis.'],
                ['bi-bar-chart-line', 'Peringkat TOPSIS transparan', 'Lihat nilai D+, D-, dan nilai preferensi setiap destinasi beserta matriks keputusannya.'],
                ['bi-geo-alt', 'Ringkasan per kecamatan', 'Ketahui kecamatan dengan rata-rata prioritas tertinggi untuk alokasi program.'],
                ['bi-printer', 'Siap untuk rapat', 'Cetak atau simpan hasil sebagai PDF langsung dari browser.'],
            ] as [$ikon, $judul, $teks])
                <div class="col-md-6 col-lg-3">
                    <div class="fitur-ikon mb-3"><i class="bi {{ $ikon }}"></i></div>
                    <h6 class="fw-semibold">{{ $judul }}</h6>
                    <p class="text-muted small mb-0">{{ $teks }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- PAKET --}}
<section class="py-5" id="paket">
    <div class="container">
        <h2 class="fw-bold text-center mb-2">Paket & harga</h2>
        <p class="text-muted text-center mb-5">Bayar lewat transfer, akses aktif setelah bukti pembayaran diverifikasi.</p>

        <div class="row g-4 justify-content-center">
            @foreach($paket as $p)
                <div class="col-md-6 col-lg-4">
                    <div class="paket-card bg-white p-4 h-100 d-flex flex-column {{ $p->kode === 'TRIBULAN' ? 'unggulan' : '' }}">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold mb-0">{{ $p->nama }}</h5>
                            @if($p->kode === 'TRIBULAN')
                                <span class="badge bg-primary">Paling hemat</span>
                            @elseif($p->khusus_perpanjangan)
                                <span class="badge bg-success">Promo pelanggan</span>
                            @endif
                        </div>

                        @if($p->harga_normal)
                            <div class="text-muted"><s>Rp{{ number_format($p->harga_normal, 0, ',', '.') }}</s></div>
                        @endif
                        <div class="harga">Rp{{ number_format($p->harga, 0, ',', '.') }}</div>
                        <div class="text-muted small mb-3">untuk {{ $p->durasi_bulan }} bulan</div>

                        <p class="small mb-4">{{ $p->keterangan }}</p>

                        <div class="mt-auto">
                            @if($p->khusus_perpanjangan)
                                <a href="{{ route('login') }}" class="btn btn-outline-success w-100">Masuk untuk perpanjang</a>
                            @else
                                <a href="{{ route('register', ['paket' => $p->kode]) }}" class="btn btn-primary w-100">Pilih paket</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- CARA BERLANGGANAN --}}
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="fw-bold text-center mb-5">Cara berlangganan</h2>
        <div class="row g-4 text-center">
            @foreach([
                'Daftar akun dengan email & nomor WhatsApp',
                'Pilih paket dan transfer sesuai nominal',
                'Unggah bukti pembayaran di aplikasi',
                'Tim memverifikasi, akses langsung aktif',
            ] as $i => $teks)
                <div class="col-6 col-lg-3">
                    <div class="langkah-no mb-2">{{ $i + 1 }}</div>
                    <p class="small mb-0">{{ $teks }}</p>
                </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/\D/', '', config('tobsis.whatsapp'))) }}"
               target="_blank" rel="noopener" class="btn btn-success">
                <i class="bi bi-whatsapp me-1"></i>Tanya tim TOBSIS
            </a>
        </div>
    </div>
</section>

@endsection
