<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label small fw-semibold" for="tanggal">Tanggal</label>
        <input type="date" name="tanggal" id="tanggal" max="{{ now()->toDateString() }}"
               value="{{ old('tanggal', optional($pengeluaran->tanggal)->toDateString()) }}"
               class="form-control @error('tanggal') is-invalid @enderror" required>
    </div>
    <div class="col-md-8">
        <label class="form-label small fw-semibold" for="kategori">Kategori (sesuai RAB proposal)</label>
        <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
            <option value="">-- pilih kategori --</option>
            @foreach(\App\Models\Pengeluaran::KATEGORI as $kode => $label)
                <option value="{{ $kode }}" @selected(old('kategori', $pengeluaran->kategori) === $kode)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-8">
        <label class="form-label small fw-semibold" for="uraian">Uraian</label>
        <input type="text" name="uraian" id="uraian" value="{{ old('uraian', $pengeluaran->uraian) }}"
               class="form-control @error('uraian') is-invalid @enderror"
               placeholder="Contoh: Sewa hosting & domain 1 bulan" required>
    </div>
    <div class="col-md-4">
        <label class="form-label small fw-semibold" for="nominal">Nominal (Rp)</label>
        <input type="number" name="nominal" id="nominal" min="1" step="500" value="{{ old('nominal', $pengeluaran->nominal) }}"
               class="form-control @error('nominal') is-invalid @enderror" required>
    </div>
    <div class="col-12">
        <label class="form-label small fw-semibold" for="bukti">Bukti (nota / struk / screenshot)</label>
        <input type="file" name="bukti" id="bukti" accept=".jpg,.jpeg,.png,.pdf" class="form-control @error('bukti') is-invalid @enderror">
        <div class="form-text">
            JPG, PNG, atau PDF maks. 2 MB.
            @if($pengeluaran->bukti) Bukti sudah ada; pilih file baru hanya jika ingin mengganti. @endif
        </div>
    </div>
</div>
