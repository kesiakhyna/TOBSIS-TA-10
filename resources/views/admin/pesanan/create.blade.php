@extends('layouts.app')

@section('title', 'Catat Transaksi Manual')

@section('content')
<div class="container-fluid" style="max-width: 900px;">

    <div class="mb-4">
        <a href="{{ route('admin.pesanan.index') }}" class="text-decoration-none small"><i class="bi bi-arrow-left"></i> Daftar pesanan</a>
        <h4 class="fw-bold mt-2 mb-1">Catat Transaksi Manual</h4>
        <p class="text-muted mb-0">
            Untuk penjualan lewat DM Instagram, WhatsApp, atau tatap muka. Transaksi langsung tercatat
            <b>lunas</b> dan akses pelanggan aktif mulai tanggal transaksi.
        </p>
    </div>

    @include('partials.alert')

    @if($pelanggan->isEmpty())
        <div class="alert alert-warning">
            Belum ada akun pelanggan. <a href="{{ route('admin.pelanggan.create') }}">Buat akun pelanggan</a> terlebih dahulu.
        </div>
    @endif

    <form method="POST" action="{{ route('admin.pesanan.store') }}" enctype="multipart/form-data" class="card border-0 shadow-sm">
        @csrf
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold" for="user_id">Pelanggan</label>
                    <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                        <option value="">-- pilih pelanggan --</option>
                        @foreach($pelanggan as $u)
                            <option value="{{ $u->id }}" @selected((string) old('user_id', $pelangganDipilih) === (string) $u->id)>
                                {{ $u->kode_pelanggan }} - {{ $u->nama }} ({{ $u->instansi }})
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text">Belum ada? <a href="{{ route('admin.pelanggan.create') }}">Tambah pelanggan</a>.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold" for="tanggal">Tanggal transaksi</label>
                    <input type="date" name="tanggal" id="tanggal" value="{{ old('tanggal', now()->toDateString()) }}"
                           max="{{ now()->toDateString() }}" class="form-control @error('tanggal') is-invalid @enderror" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold" for="paket_id">Paket</label>
                    <select name="paket_id" id="paket_id" class="form-select @error('paket_id') is-invalid @enderror" required>
                        @foreach($paket as $p)
                            <option value="{{ $p->id }}" data-harga="{{ $p->harga }}" @selected((string) old('paket_id') === (string) $p->id)>
                                {{ $p->nama }} - Rp{{ number_format($p->harga, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold" for="nominal">Nominal diterima (Rp)</label>
                    <input type="number" name="nominal" id="nominal" min="0" step="1000" value="{{ old('nominal') }}"
                           class="form-control @error('nominal') is-invalid @enderror" required>
                </div>

                <div class="col-md-6">
                    <label class="form-label small fw-semibold" for="channel">Channel penjualan</label>
                    <select name="channel" id="channel" class="form-select" required>
                        @foreach(\App\Models\Pesanan::CHANNEL as $kode => $label)
                            @continue($kode === 'website')
                            <option value="{{ $kode }}" @selected(old('channel') === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold" for="metode_bayar">Metode pembayaran</label>
                    <input type="text" name="metode_bayar" id="metode_bayar" value="{{ old('metode_bayar', 'Transfer Bank') }}"
                           class="form-control" list="daftarMetode" required>
                    <datalist id="daftarMetode">
                        <option value="Transfer Bank"><option value="DANA"><option value="GoPay"><option value="OVO"><option value="Tunai">
                    </datalist>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold" for="bukti_bayar">Bukti pembayaran / screenshot chat</label>
                    <input type="file" name="bukti_bayar" id="bukti_bayar" accept=".jpg,.jpeg,.png,.pdf"
                           class="form-control @error('bukti_bayar') is-invalid @enderror">
                    <div class="form-text">Disarankan diunggah agar transaksi terdokumentasi (rubrik: bukti sah).</div>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-semibold" for="catatan_admin">Catatan</label>
                    <input type="text" name="catatan_admin" id="catatan_admin" value="{{ old('catatan_admin') }}" class="form-control"
                           placeholder="Contoh: order via DM Instagram @akun_pelanggan">
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-4"><i class="bi bi-save me-1"></i>Simpan transaksi</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        var paket = document.getElementById('paket_id');
        var nominal = document.getElementById('nominal');
        function isi() {
            if (!nominal.dataset.diubah) {
                nominal.value = paket.options[paket.selectedIndex].dataset.harga;
            }
        }
        nominal.addEventListener('input', function () { nominal.dataset.diubah = '1'; });
        paket.addEventListener('change', isi);
        if (!nominal.value) isi();
    })();
</script>
@endpush
