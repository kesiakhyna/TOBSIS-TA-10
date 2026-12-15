@extends('layouts.app')

@section('title', 'Impor Data')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Impor Data dari Excel</h4>
        <p class="text-muted mb-0">
            Isi banyak destinasi dan penilaiannya sekaligus dari satu file Excel.
            Saat ini: <b>{{ $jumlahDestinasiAktif }}</b> destinasi aktif (dari {{ $jumlahDestinasi }}),
            data pendukung untuk <b>{{ $jumlahPendukung }}</b> kecamatan.
        </p>
    </div>

    @include('partials.alert')

    <div class="row g-4">
        <div class="col-xl-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-file-earmark-arrow-up me-2 text-primary"></i>Unggah file Excel</h6>
                </div>
                <div class="card-body">
                    <ol class="small ps-3 mb-4">
                        <li class="mb-1">Klik <b>Unduh data sistem (Excel)</b>. Isinya data yang sekarang ada di sistem, dengan kolom yang sama seperti form input.</li>
                        <li class="mb-1">Tambah atau ubah baris di Excel. Jangan ubah judul kolom dan nama sheet.</li>
                        <li>Simpan, lalu unggah di sini.</li>
                    </ol>

                    <a href="{{ route('admin.impor.template') }}" class="btn btn-outline-success w-100 mb-4">
                        <i class="bi bi-file-earmark-excel me-1"></i>Unduh data sistem (Excel)
                    </a>

                    <form method="POST" action="{{ route('admin.impor.store') }}" enctype="multipart/form-data">
                        @csrf
                        <label class="form-label small fw-semibold" for="file">File Excel (.xlsx)</label>
                        <input type="file" name="file" id="file" accept=".xlsx,.csv"
                               class="form-control @error('file') is-invalid @enderror" required>

                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="nonaktifkan_lainnya" value="1"
                                   id="nonaktifkan_lainnya" checked>
                            <label class="form-check-label small" for="nonaktifkan_lainnya">
                                Nonaktifkan destinasi yang <b>tidak ada</b> di file, sehingga yang dihitung hanya destinasi di file.
                                Data lama tidak dihapus.
                            </label>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mt-3">
                            <i class="bi bi-upload me-1"></i>Impor
                        </button>
                    </form>

                    <p class="small text-muted mt-3 mb-0">
                        Destinasi dengan <b>Nama Destinasi</b> dan <b>Nama Desa</b> yang sama akan diperbarui; yang belum ada akan ditambahkan.
                        Jika ada isian yang salah, tidak ada data yang disimpan dan barisnya ditampilkan di atas.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-xl-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Sheet "Destinasi Wisata"</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0 small">
                        <thead class="table-light"><tr><th>Kolom</th><th>Isi</th></tr></thead>
                        <tbody>
                            @php
                                $ketDestinasi = [
                                    'Nama Destinasi' => 'Wajib',
                                    'Nama Desa' => 'Wajib',
                                    'Kecamatan' => 'Wajib, sesuai data kecamatan',
                                    'Kategori Destinasi' => 'Alam / Budaya / Buatan',
                                    'Status Destinasi' => 'Aktif / Tidak Aktif (kosong = Aktif)',
                                    'Catatan' => 'Boleh kosong',
                                    'Rating (1-5)' => 'Wajib, contoh 4,6',
                                    'Jumlah Ulasan' => 'Wajib, contoh 644',
                                    'Sumber Rating' => 'Contoh: Google Maps',
                                    'Tanggal Akses Data' => 'Contoh: 01/10/2026',
                                    'Jarak Tempuh (km)' => 'Wajib, ke ibu kota kecamatan; 0 = di ibu kota kecamatan',
                                    'Tahun Data' => 'Tahun data jarak, contoh 2026',
                                    'Sumber Data Jarak' => 'Contoh: Google Maps',
                                ];
                            @endphp
                            @foreach($kolomDestinasi as $kolom)
                                <tr><td class="fw-semibold text-nowrap">{{ $kolom }}</td><td>{{ $ketDestinasi[$kolom] ?? '' }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Sheet "Data Pendukung Kecamatan"</h6>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm mb-0 small">
                        <thead class="table-light"><tr><th>Kolom</th><th>Isi</th></tr></thead>
                        <tbody>
                            <tr><td class="fw-semibold">Kecamatan</td><td>{{ $kecamatan->implode(', ') }}</td></tr>
                            <tr><td class="fw-semibold">Jumlah Kamar</td><td>Angka. Baris yang angkanya kosong dilewati.</td></tr>
                            <tr><td class="fw-semibold">Jumlah Rumah Makan/Restoran</td><td>Angka</td></tr>
                            <tr><td class="fw-semibold">Tahun Data</td><td>Contoh 2025</td></tr>
                            <tr><td class="fw-semibold">Sumber Data</td><td>Contoh: BPS Kabupaten Toba</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
