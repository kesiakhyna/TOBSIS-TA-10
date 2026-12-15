<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KecamatanController;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\DataPendukungKecamatanController;
use App\Http\Controllers\SesiPerhitunganController;
use App\Http\Controllers\AHPController;
use App\Http\Controllers\TOPSISController;
use App\Http\Controllers\HasilPrioritasController;
use App\Http\Controllers\LanggananController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\Admin\PesananController as AdminPesananController;
use App\Http\Controllers\Admin\PelangganController as AdminPelangganController;
use App\Http\Controllers\Admin\PengeluaranController as AdminPengeluaranController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\FeedbackRekapController as AdminFeedbackController;
use App\Http\Controllers\Admin\ImporDataController as AdminImporController;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/
Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Semua pengguna yang sudah login (tanpa syarat langganan)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Langganan & pembayaran (pelanggan)
    Route::get('/langganan', [LanggananController::class, 'index'])->name('langganan.index');
    Route::get('/langganan/pesan', [LanggananController::class, 'checkout'])->name('langganan.checkout');
    Route::post('/langganan/pesan', [LanggananController::class, 'store'])->name('langganan.store');
    Route::get('/langganan/pesanan/{pesanan}', [LanggananController::class, 'show'])->name('langganan.show');
    Route::post('/langganan/pesanan/{pesanan}/bukti', [LanggananController::class, 'uploadBukti'])->name('langganan.bukti');
    Route::post('/langganan/pesanan/{pesanan}/batal', [LanggananController::class, 'batal'])->name('langganan.batal');
    Route::get('/langganan/pesanan/{pesanan}/kuitansi', [LanggananController::class, 'kuitansi'])->name('langganan.kuitansi');
    Route::get('/langganan/pesanan/{pesanan}/bukti-bayar', [LanggananController::class, 'lihatBukti'])->name('langganan.lihat-bukti');

    // Feedback pelanggan
    Route::get('/feedback/{pesanan}', [FeedbackController::class, 'create'])->name('feedback.create');
    Route::post('/feedback/{pesanan}', [FeedbackController::class, 'store'])->name('feedback.store');

    // Pengaturan akun
    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan/profil', [PengaturanController::class, 'updateProfil'])->name('pengaturan.profil');
    Route::put('/pengaturan/password', [PengaturanController::class, 'updatePassword'])->name('pengaturan.password');
});

/*
|--------------------------------------------------------------------------
| Fitur SPK: wajib login + langganan aktif (admin selalu boleh)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'langganan'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Data master: pelanggan hanya melihat, perubahan oleh tim (admin).
    Route::get('/kecamatan', [KecamatanController::class, 'index'])->name('kecamatan.index');
    Route::get('/destinasi', [DestinasiController::class, 'index'])->name('destinasi.index');
    Route::get('/kriteria', [KriteriaController::class, 'index'])->name('kriteria.index');
    Route::get('/penilaian', [PenilaianController::class, 'index'])->name('penilaian.index');
    Route::get('/pendukung-kecamatan', [DataPendukungKecamatanController::class, 'index'])->name('pendukung-kecamatan.index');

    // Sesi, AHP, TOPSIS: setiap pelanggan mengelola sesi miliknya sendiri.
    Route::resource('sesi-perhitungan', SesiPerhitunganController::class)
        ->parameters(['sesi-perhitungan' => 'sesi_perhitungan'])
        ->only(['index', 'create', 'store', 'show']);

    Route::get('/sesi-perhitungan/{sesi_perhitungan}/ahp', [AHPController::class, 'index'])
        ->name('sesi-perhitungan.ahp');
    Route::post('/sesi-perhitungan/{sesi_perhitungan}/ahp', [AHPController::class, 'store'])
        ->name('sesi-perhitungan.ahp.store');

    Route::get('/sesi-perhitungan/{sesi_perhitungan}/topsis', [TOPSISController::class, 'index'])
        ->name('sesi-perhitungan.topsis');
    Route::post('/sesi-perhitungan/{sesi_perhitungan}/topsis', [TOPSISController::class, 'store'])
        ->name('sesi-perhitungan.topsis.store');

    // Pintasan menu: buka sesi terakhir milik pengguna.
    Route::get('/perhitungan-ahp', [SesiPerhitunganController::class, 'bukaTerakhir'])
        ->defaults('tujuan', 'ahp')
        ->name('perhitungan-ahp.index');
    Route::get('/perhitungan-topsis', [SesiPerhitunganController::class, 'bukaTerakhir'])
        ->defaults('tujuan', 'topsis')
        ->name('perhitungan-topsis.index');

    // Hasil prioritas
    Route::get('/hasil-prioritas', [HasilPrioritasController::class, 'index'])->name('hasil-prioritas.index');
    Route::get('/hasil-prioritas/{sesi_perhitungan}', [HasilPrioritasController::class, 'show'])->name('hasil-prioritas.show');
    Route::get('/hasil-prioritas/{sesi_perhitungan}/cetak', [HasilPrioritasController::class, 'cetak'])->name('hasil-prioritas.cetak');
});

/*
|--------------------------------------------------------------------------
| Khusus tim TOBSIS (admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {

    // Data master (tambah, ubah, hapus). Didaftarkan sebelum route {parameter}.
    Route::resource('kecamatan', KecamatanController::class)->except(['index', 'show']);
    Route::resource('destinasi', DestinasiController::class)->except(['index', 'show']);
    Route::resource('penilaian', PenilaianController::class)->except(['index', 'show', 'destroy']);
    // Parameter ditulis eksplisit: tanpa ini Laravel memakai {kriterium} dan halaman Edit Kriteria error.
    Route::resource('kriteria', KriteriaController::class)
        ->parameters(['kriteria' => 'kriteria'])
        ->except(['index', 'show', 'destroy']);
    Route::patch('/kriteria/{kriteria}/status', [KriteriaController::class, 'toggleStatus'])
        ->name('kriteria.toggle-status');
    Route::resource('pendukung-kecamatan', DataPendukungKecamatanController::class)
        ->parameters(['pendukung-kecamatan' => 'pendukung_kecamatan'])
        ->except(['index', 'show', 'destroy']);

    // Publikasi hasil untuk pelanggan
    Route::patch('/hasil-prioritas/{sesi_perhitungan}/publikasi', [HasilPrioritasController::class, 'publikasi'])
        ->name('hasil-prioritas.publikasi');

    Route::prefix('admin')->name('admin.')->group(function () {
        // Pesanan / transaksi
        Route::get('/pesanan', [AdminPesananController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/catat', [AdminPesananController::class, 'create'])->name('pesanan.create');
        Route::post('/pesanan/catat', [AdminPesananController::class, 'store'])->name('pesanan.store');
        Route::get('/pesanan/ekspor', [AdminPesananController::class, 'ekspor'])->name('pesanan.ekspor');
        Route::get('/pesanan/{pesanan}', [AdminPesananController::class, 'show'])->name('pesanan.show');
        Route::post('/pesanan/{pesanan}/verifikasi', [AdminPesananController::class, 'verifikasi'])->name('pesanan.verifikasi');
        Route::post('/pesanan/{pesanan}/tolak', [AdminPesananController::class, 'tolak'])->name('pesanan.tolak');

        // Pelanggan
        Route::get('/pelanggan', [AdminPelangganController::class, 'index'])->name('pelanggan.index');
        Route::get('/pelanggan/tambah', [AdminPelangganController::class, 'create'])->name('pelanggan.create');
        Route::post('/pelanggan', [AdminPelangganController::class, 'store'])->name('pelanggan.store');

        // Pengeluaran
        Route::resource('pengeluaran', AdminPengeluaranController::class)->except(['show']);
        Route::get('/pengeluaran/{pengeluaran}/bukti', [AdminPengeluaranController::class, 'bukti'])->name('pengeluaran.bukti');

        // Laporan
        Route::get('/laporan/penjualan', [AdminLaporanController::class, 'penjualan'])->name('laporan.penjualan');
        Route::get('/laporan/keuangan', [AdminLaporanController::class, 'keuangan'])->name('laporan.keuangan');

        // Rekap feedback
        Route::get('/feedback', [AdminFeedbackController::class, 'index'])->name('feedback.index');

        // Impor data destinasi & data pendukung dari Excel/CSV
        Route::get('/impor', [AdminImporController::class, 'index'])->name('impor.index');
        Route::post('/impor', [AdminImporController::class, 'store'])->name('impor.store');
        Route::get('/impor/unduh', [AdminImporController::class, 'template'])->name('impor.template');
    });
});
