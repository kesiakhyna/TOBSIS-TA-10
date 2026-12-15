<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataPendukungKecamatan;
use App\Models\Destinasi;
use App\Models\DestinasiData;
use App\Models\Kecamatan;
use App\Models\Kriteria;
use App\Models\NilaiKriteria;
use App\Support\BacaSpreadsheet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Impor data dari satu file Excel dengan kolom yang sama seperti form di sistem:
 *  - Sheet "Destinasi Wisata"          : data destinasi + penilaian (C1-C3)
 *  - Sheet "Data Pendukung Kecamatan"  : jumlah kamar & rumah makan (C4-C5)
 */
class ImporDataController extends Controller
{
    public const KOLOM_DESTINASI = [
        'Nama Destinasi', 'Nama Desa', 'Kecamatan', 'Kategori Destinasi', 'Status Destinasi', 'Catatan',
        'Rating (1-5)', 'Jumlah Ulasan', 'Sumber Rating', 'Tanggal Akses Data',
        'Jarak Tempuh (km)', 'Tahun Data', 'Sumber Data Jarak',
    ];

    public const KOLOM_PENDUKUNG = [
        'Kecamatan', 'Jumlah Kamar', 'Jumlah Rumah Makan/Restoran', 'Tahun Data', 'Sumber Data',
    ];

    public function index()
    {
        return view('impor.index', [
            'jumlahDestinasiAktif' => Destinasi::where('aktif', true)->count(),
            'jumlahDestinasi' => Destinasi::count(),
            'jumlahPendukung' => DataPendukungKecamatan::count(),
            'kecamatan' => Kecamatan::orderBy('nama')->pluck('nama'),
            'kolomDestinasi' => self::KOLOM_DESTINASI,
            'kolomPendukung' => self::KOLOM_PENDUKUNG,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => ['required', 'file', 'max:5120'],
        ], [
            'file.required' => 'Pilih file Excel (.xlsx) terlebih dahulu.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        try {
            $sheets = BacaSpreadsheet::bacaSemua($request->file('file'));
        } catch (RuntimeException $e) {
            return back()->withErrors(['file' => $e->getMessage()]);
        }

        [$barisDestinasi, $barisPendukung] = $this->pisahkanSheet($sheets);

        $kriteriaC3 = Kriteria::where('kode', 'C3')->first();
        if (!$kriteriaC3) {
            return back()->withErrors(['file' => 'Kriteria C3 (Aksesibilitas) belum ada di tabel kriteria.']);
        }

        $petaKecamatan = Kecamatan::all()->keyBy(fn ($k) => $this->kunci($k->nama));
        $galat = [];

        $destinasi = $this->periksaDestinasi($barisDestinasi, $petaKecamatan, $galat);
        $pendukung = $this->periksaPendukung($barisPendukung, $petaKecamatan, $galat);

        if ($galat) {
            return back()
                ->withErrors(array_slice($galat, 0, 40))
                ->with('error', count($galat) . ' isian bermasalah. Belum ada data yang disimpan; perbaiki file Excel lalu unggah ulang.');
        }

        if (!$destinasi && !$pendukung) {
            return back()->withErrors(['file' => 'Tidak ada data yang terbaca. Pastikan judul kolom pada baris pertama sama dengan format sistem.']);
        }

        $hasil = DB::transaction(function () use ($destinasi, $pendukung, $kriteriaC3, $request) {
            $semua = Destinasi::all()->keyBy(fn ($d) => $this->kunci($d->nama) . '|' . $this->kunci($d->desa));
            $idDipakai = [];
            $baru = 0;
            $ubah = 0;

            foreach ($destinasi as $d) {
                $model = $semua->get($this->kunci($d['nama']) . '|' . $this->kunci($d['desa']));

                $isian = [
                    'nama' => $d['nama'],
                    'desa' => $d['desa'],
                    'kecamatan_id' => $d['kecamatan_id'],
                    'kategori' => $d['kategori'],
                    'aktif' => $d['aktif'],
                    'catatan' => $d['catatan'] !== '' ? $d['catatan'] : ($model->catatan ?? null),
                ];

                if ($model) {
                    $model->update($isian);
                    $ubah++;
                } else {
                    $model = Destinasi::create($isian);
                    $baru++;
                }

                $idDipakai[] = $model->id;

                DestinasiData::updateOrCreate(
                    ['destinasi_id' => $model->id],
                    [
                        'rating' => round($d['rating'], 1),
                        'jumlah_ulasan' => (int) $d['ulasan'],
                        'sumber_rating' => $d['sumber_rating'],
                        'tanggal_akses' => $d['tanggal_akses'],
                    ]
                );

                NilaiKriteria::updateOrCreate(
                    ['destinasi_id' => $model->id, 'kriteria_id' => $kriteriaC3->id],
                    [
                        'nilai_mentah' => $d['jarak'],
                        'tahun_data' => $d['tahun_data'],
                        'sumber' => $d['sumber_jarak'],
                    ]
                );
            }

            $nonaktif = 0;
            if ($destinasi && $request->boolean('nonaktifkan_lainnya')) {
                $nonaktif = Destinasi::whereNotIn('id', $idDipakai)->where('aktif', true)->update(['aktif' => false]);
            }

            foreach ($pendukung as $kecamatanId => $p) {
                DataPendukungKecamatan::updateOrCreate(['kecamatan_id' => $kecamatanId], $p);
            }

            return compact('baru', 'ubah', 'nonaktif');
        });

        $pesan = [];
        if ($destinasi) {
            $teks = count($destinasi) . " destinasi diimpor ({$hasil['baru']} baru, {$hasil['ubah']} diperbarui)";
            if ($hasil['nonaktif'] > 0) {
                $teks .= ", {$hasil['nonaktif']} destinasi lain dinonaktifkan";
            }
            $pesan[] = $teks;
        }
        if ($pendukung) {
            $pesan[] = 'data pendukung ' . count($pendukung) . ' kecamatan disimpan';
        }

        return redirect()->route('admin.impor.index')->with('success', ucfirst(implode('; ', $pesan)) . '.');
    }

    /**
     * Unduh data yang ada di sistem dalam format Excel yang sama dengan format impor.
     */
    public function template()
    {
        $c3 = Kriteria::where('kode', 'C3')->value('id');

        $destinasi = [self::KOLOM_DESTINASI];
        foreach (Destinasi::with(['kecamatan', 'data', 'nilaiKriteria'])->orderBy('nama')->get() as $d) {
            $nilai = $d->nilaiKriteria->firstWhere('kriteria_id', $c3);
            $destinasi[] = [
                $d->nama,
                $d->desa,
                $d->kecamatan?->nama,
                ucfirst($d->kategori),
                $d->aktif ? 'Aktif' : 'Tidak Aktif',
                $d->catatan,
                $d->data?->rating !== null ? (float) $d->data->rating : null,
                $d->data?->jumlah_ulasan,
                $d->data?->sumber_rating,
                $d->data?->tanggal_akses?->format('d/m/Y'),
                $nilai ? (float) $nilai->nilai_mentah : null,
                $nilai?->tahun_data,
                $nilai?->sumber,
            ];
        }

        $pendukung = [self::KOLOM_PENDUKUNG];
        foreach (Kecamatan::with('dataPendukung')->orderBy('nama')->get() as $k) {
            $pendukung[] = [
                $k->nama,
                $k->dataPendukung?->jumlah_kamar,
                $k->dataPendukung?->jumlah_rumah_makan,
                $k->dataPendukung?->tahun_data,
                $k->dataPendukung?->sumber,
            ];
        }

        $path = tempnam(sys_get_temp_dir(), 'tobsis') . '.xlsx';
        BacaSpreadsheet::tulisXlsx($path, [
            'Destinasi Wisata' => $destinasi,
            'Data Pendukung Kecamatan' => $pendukung,
        ]);

        return response()
            ->download($path, 'Data TOBSIS ' . now()->format('Y-m-d') . '.xlsx')
            ->deleteFileAfterSend(true);
    }

    /**
     * Kenali sheet berdasarkan nama atau judul kolomnya.
     */
    private function pisahkanSheet(array $sheets): array
    {
        $destinasi = [];
        $pendukung = [];

        foreach ($sheets as $nama => $baris) {
            if (!$baris) {
                continue;
            }

            $judul = array_keys($baris[0]['kolom']);
            $namaKecil = strtolower($nama);

            $adalahPendukung = str_contains($namaKecil, 'pendukung')
                || (in_array('jumlah kamar', $judul) && !in_array('nama destinasi', $judul));

            if ($adalahPendukung) {
                $pendukung = $baris;
            } elseif (!$destinasi && (in_array('nama destinasi', $judul) || str_contains($namaKecil, 'destinasi') || $namaKecil === 'csv')) {
                $destinasi = $baris;
            }
        }

        return [$destinasi, $pendukung];
    }

    private function periksaDestinasi(array $baris, $petaKecamatan, array &$galat): array
    {
        $data = [];
        $sudah = [];

        foreach ($baris as $b) {
            $k = $b['kolom'];
            $no = $b['nomor_baris'];

            $nama = BacaSpreadsheet::ambil($k, ['nama destinasi']);
            if ($nama === '') {
                continue;
            }

            $desa = BacaSpreadsheet::ambil($k, ['nama desa', 'desa']);
            $kecNama = BacaSpreadsheet::ambil($k, ['kecamatan']);
            $kategori = strtolower(BacaSpreadsheet::ambil($k, ['kategori destinasi', 'kategori']));
            $status = strtolower(BacaSpreadsheet::ambil($k, ['status destinasi', 'status']));
            $catatan = BacaSpreadsheet::ambil($k, ['catatan']);
            $rating = BacaSpreadsheet::angka(BacaSpreadsheet::ambil($k, ['rating (1-5)', 'rating']));
            $ulasan = BacaSpreadsheet::angka(BacaSpreadsheet::ambil($k, ['jumlah ulasan', 'banyak ulasan']), true);
            $sumberRating = BacaSpreadsheet::ambil($k, ['sumber rating']);
            $tanggal = BacaSpreadsheet::tanggal(BacaSpreadsheet::ambil($k, ['tanggal akses data', 'tanggal akses']));
            $jarak = BacaSpreadsheet::angka(BacaSpreadsheet::ambil($k, ['jarak tempuh (km)', 'jarak']));
            $tahunTeks = BacaSpreadsheet::ambil($k, ['tahun data']);
            $tahun = BacaSpreadsheet::angka($tahunTeks, true);
            $sumberJarak = BacaSpreadsheet::ambil($k, ['sumber data jarak']);

            $salah = [];
            if ($desa === '') $salah[] = 'Nama Desa kosong';
            $kecamatan = $petaKecamatan->get($this->kunci($kecNama));
            if (!$kecamatan) $salah[] = "Kecamatan \"{$kecNama}\" tidak ada di data kecamatan";
            if (!in_array($kategori, ['alam', 'budaya', 'buatan'])) $salah[] = 'Kategori Destinasi harus Alam, Budaya, atau Buatan';
            if ($status !== '' && !in_array($status, ['aktif', 'tidak aktif', 'nonaktif'])) $salah[] = 'Status Destinasi harus Aktif atau Tidak Aktif';
            if ($rating === null || $rating < 1 || $rating > 5) $salah[] = 'Rating harus angka 1 sampai 5';
            if ($ulasan === null || $ulasan < 0) $salah[] = 'Jumlah Ulasan harus angka 0 atau lebih';
            if ($tanggal === false) $salah[] = 'Tanggal Akses Data tidak valid (contoh: 01/10/2026)';
            if ($jarak === null || $jarak < 0) $salah[] = 'Jarak Tempuh harus angka 0 atau lebih';
            if ($tahunTeks !== '' && ($tahun === null || $tahun < 2000 || $tahun > 2100)) $salah[] = 'Tahun Data harus 2000 sampai 2100';

            $kunci = $this->kunci($nama) . '|' . $this->kunci($desa);
            if (isset($sudah[$kunci])) $salah[] = 'sama dengan baris ' . $sudah[$kunci];
            $sudah[$kunci] = $no;

            if ($salah) {
                $galat[] = "Destinasi Wisata baris {$no} ({$nama}): " . implode('; ', $salah) . '.';
                continue;
            }

            $data[] = [
                'nama' => $nama,
                'desa' => $desa,
                'kecamatan_id' => $kecamatan->id,
                'kategori' => $kategori,
                'aktif' => !in_array($status, ['tidak aktif', 'nonaktif']),
                'catatan' => $catatan,
                'rating' => $rating,
                'ulasan' => $ulasan,
                'sumber_rating' => $sumberRating !== '' ? $sumberRating : null,
                'tanggal_akses' => $tanggal,
                'jarak' => $jarak,
                'tahun_data' => $tahun !== null ? (int) $tahun : null,
                'sumber_jarak' => $sumberJarak !== '' ? $sumberJarak : null,
            ];
        }

        return $data;
    }

    private function periksaPendukung(array $baris, $petaKecamatan, array &$galat): array
    {
        $data = [];

        foreach ($baris as $b) {
            $k = $b['kolom'];
            $no = $b['nomor_baris'];

            $kecNama = BacaSpreadsheet::ambil($k, ['kecamatan']);
            $kamarTeks = BacaSpreadsheet::ambil($k, ['jumlah kamar']);
            $rmTeks = BacaSpreadsheet::ambil($k, ['jumlah rumah makan/restoran', 'jumlah rumah makan']);

            // Kecamatan yang angkanya belum diisi dilewati.
            if ($kecNama === '' || ($kamarTeks === '' && $rmTeks === '')) {
                continue;
            }

            $kamar = BacaSpreadsheet::angka($kamarTeks, true);
            $rm = BacaSpreadsheet::angka($rmTeks, true);
            $tahunTeks = BacaSpreadsheet::ambil($k, ['tahun data']);
            $tahun = BacaSpreadsheet::angka($tahunTeks, true);
            $sumber = BacaSpreadsheet::ambil($k, ['sumber data', 'sumber']);
            $kecamatan = $petaKecamatan->get($this->kunci($kecNama));

            $salah = [];
            if (!$kecamatan) $salah[] = "Kecamatan \"{$kecNama}\" tidak ada di data kecamatan";
            if ($kamar === null || $kamar < 0) $salah[] = 'Jumlah Kamar harus angka 0 atau lebih';
            if ($rm === null || $rm < 0) $salah[] = 'Jumlah Rumah Makan/Restoran harus angka 0 atau lebih';
            if ($tahunTeks !== '' && ($tahun === null || $tahun < 2000 || $tahun > 2100)) $salah[] = 'Tahun Data harus 2000 sampai 2100';

            if ($salah) {
                $galat[] = "Data Pendukung baris {$no} ({$kecNama}): " . implode('; ', $salah) . '.';
                continue;
            }

            $data[$kecamatan->id] = [
                'jumlah_kamar' => (int) $kamar,
                'jumlah_rumah_makan' => (int) $rm,
                'tahun_data' => $tahun !== null ? (int) $tahun : null,
                'sumber' => $sumber !== '' ? $sumber : null,
            ];
        }

        return $data;
    }

    private function kunci(?string $teks): string
    {
        return preg_replace('/[^a-z0-9]/', '', strtolower((string) $teks));
    }
}
