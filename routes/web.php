<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KecamatanController;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\DataPendukungKecamatanController;
use App\Http\Controllers\SesiPerhitunganController;
use App\Http\Controllers\AHPController;
use App\Http\Controllers\TOPSISController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// CRUD
Route::resource('kecamatan', KecamatanController::class);
Route::resource('destinasi', DestinasiController::class);

Route::resource('penilaian', PenilaianController::class)
    ->except(['show', 'destroy']);

Route::resource('kriteria', KriteriaController::class)
    ->except(['show', 'destroy']);

Route::patch('/kriteria/{kriteria}/status', [KriteriaController::class, 'toggleStatus'])
    ->name('kriteria.toggle-status');

Route::resource('pendukung-kecamatan', DataPendukungKecamatanController::class)
    ->parameters([
        'pendukung-kecamatan' => 'pendukung_kecamatan',
    ])
    ->except(['show', 'destroy']);

Route::resource('sesi-perhitungan', SesiPerhitunganController::class)
    ->parameters([
        'sesi-perhitungan' => 'sesi_perhitungan',
    ])
    ->only(['index', 'create', 'store', 'show']);

Route::get(
    '/sesi-perhitungan/{sesi_perhitungan}/ahp',
    [AHPController::class, 'index']
)->name('sesi-perhitungan.ahp');

Route::post(
    '/sesi-perhitungan/{sesi_perhitungan}/ahp',
    [AHPController::class, 'store']
)->name('sesi-perhitungan.ahp.store');

Route::get('/perhitungan-ahp', function () {
    $sesi = \App\Models\SesiPerhitungan::latest('id')->first();

    if (!$sesi) {
        return redirect()
            ->route('sesi-perhitungan.index')
            ->with('error', 'Buat sesi perhitungan terlebih dahulu.');
    }

    return redirect()->route('sesi-perhitungan.ahp', $sesi->id);

})->name('perhitungan-ahp.index');

// Perhitungan TOPSIS
Route::get(
    '/sesi-perhitungan/{sesi_perhitungan}/topsis',
    [TOPSISController::class, 'index']
)->name('sesi-perhitungan.topsis');

Route::post(
    '/sesi-perhitungan/{sesi_perhitungan}/topsis',
    [TOPSISController::class, 'store']
)->name('sesi-perhitungan.topsis.store');

// Menu utama Perhitungan TOPSIS
Route::get('/perhitungan-topsis', function () {
    $sesi = \App\Models\SesiPerhitungan::latest('id')->first();

    if (!$sesi) {
        return redirect()
            ->route('sesi-perhitungan.index')
            ->with('error', 'Buat sesi perhitungan terlebih dahulu.');
    }

    return redirect()->route('sesi-perhitungan.topsis', $sesi->id);

})->name('perhitungan-topsis.index');