<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use RuntimeException;

/**
 * Membaca dan menulis file Excel (.xlsx) sederhana tanpa paket tambahan
 * (cukup ekstensi zip PHP), serta membaca CSV.
 */
class BacaSpreadsheet
{
    /**
     * Baca semua sheet. Hasil: [nama sheet => [ ['nomor_baris' => 2, 'kolom' => [judul => nilai]], ... ]]
     * File CSV dianggap satu sheet bernama "csv".
     */
    public static function bacaSemua(UploadedFile $file): array
    {
        $ext = strtolower($file->getClientOriginalExtension());

        $mentah = match ($ext) {
            'xlsx' => self::bacaXlsx($file->getRealPath()),
            'csv', 'txt' => ['csv' => self::bacaCsv($file->getRealPath())],
            default => throw new RuntimeException('Format file harus .xlsx (Excel) atau .csv.'),
        };

        $hasil = [];
        foreach ($mentah as $nama => $baris) {
            $hasil[$nama] = self::jadikanKolom($baris);
        }

        return $hasil;
    }

    /**
     * Ambil nilai kolom berdasarkan beberapa kemungkinan judul (dicocokkan persis dulu, lalu sebagian).
     */
    public static function ambil(array $kolom, array $kemungkinan): string
    {
        foreach ($kemungkinan as $nama) {
            $nama = self::normalJudul($nama);
            if (array_key_exists($nama, $kolom)) {
                return $kolom[$nama];
            }
        }

        foreach ($kemungkinan as $nama) {
            $nama = self::normalJudul($nama);
            foreach ($kolom as $judul => $nilai) {
                if ($nama !== '' && str_starts_with($judul, $nama)) {
                    return $nilai;
                }
            }
        }

        return '';
    }

    /**
     * Teks angka ke float. Mendukung koma desimal (4,6) dan titik ribuan (1.290).
     */
    public static function angka(string $nilai, bool $bulat = false): ?float
    {
        $nilai = trim(str_ireplace([' ', 'km'], '', $nilai));

        if ($nilai === '') {
            return null;
        }

        if ($bulat) {
            $nilai = str_replace(['.', ','], '', $nilai);
        } elseif (str_contains($nilai, ',') && !str_contains($nilai, '.')) {
            $nilai = str_replace(',', '.', $nilai);
        } elseif (str_contains($nilai, ',') && str_contains($nilai, '.')) {
            $nilai = str_replace(['.', ','], ['', '.'], $nilai);
        }

        return is_numeric($nilai) ? (float) $nilai : null;
    }

    /**
     * Teks tanggal ke format Y-m-d. Mendukung tanggal Excel (angka seri),
     * 2026-10-01, 01/10/2026, dan 01-10-2026. Kosong = null, tidak valid = false.
     */
    public static function tanggal(string $nilai): string|null|false
    {
        $nilai = trim($nilai);

        if ($nilai === '') {
            return null;
        }

        if (is_numeric($nilai)) {
            return Carbon::create(1899, 12, 30)->addDays((int) $nilai)->toDateString();
        }

        foreach (['Y-m-d', 'd/m/Y', 'd-m-Y', 'Y/m/d', 'd/m/y'] as $format) {
            try {
                $t = Carbon::createFromFormat('!' . $format, $nilai);
                if ($t && $t->format($format) === $nilai) {
                    return $t->toDateString();
                }
            } catch (\Throwable) {
                // coba format berikutnya
            }
        }

        return false;
    }

    public static function normalJudul(string $judul): string
    {
        $judul = preg_replace('/^\xEF\xBB\xBF/', '', $judul);
        $judul = str_replace(['–', '—'], '-', $judul);

        return strtolower(trim(preg_replace('/\s+/', ' ', $judul)));
    }

    /**
     * Tulis file .xlsx sederhana. $sheets = [nama sheet => [[judul...], [nilai...], ...]]
     */
    public static function tulisXlsx(string $path, array $sheets): void
    {
        if (!class_exists(\ZipArchive::class)) {
            throw new RuntimeException('Ekstensi zip PHP belum aktif.');
        }

        $zip = new \ZipArchive();
        $zip->open($path, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        $daftar = array_keys($sheets);
        $e = fn ($t) => htmlspecialchars((string) $t, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $zip->addFromString('[Content_Types].xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . implode('', array_map(fn ($i) => '<Override PartName="/xl/worksheets/sheet' . ($i + 1) . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>', array_keys($daftar)))
            . '</Types>');

        $zip->addFromString('_rels/.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');

        $zip->addFromString('xl/workbook.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets>'
            . implode('', array_map(fn ($i, $n) => '<sheet name="' . $e(mb_substr($n, 0, 31)) . '" sheetId="' . ($i + 1) . '" r:id="rId' . ($i + 1) . '"/>', array_keys($daftar), $daftar))
            . '</sheets></workbook>');

        $zip->addFromString('xl/_rels/workbook.xml.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . implode('', array_map(fn ($i) => '<Relationship Id="rId' . ($i + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . ($i + 1) . '.xml"/>', array_keys($daftar)))
            . '<Relationship Id="rId' . (count($daftar) + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>');

        // Gaya: 0 = biasa, 1 = judul tebal berlatar abu.
        $zip->addFromString('xl/styles.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts>'
            . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFD9E2F3"/></patternFill></fill></fills>'
            . '<borders count="1"><border/></borders>'
            . '<cellStyleXfs count="1"><xf/></cellStyleXfs>'
            . '<cellXfs count="2"><xf fontId="0" fillId="0" borderId="0" xfId="0"/><xf fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/></cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '</styleSheet>');

        foreach (array_values($sheets) as $i => $rows) {
            $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';

            $lebar = [];
            foreach ($rows as $row) {
                foreach (array_values($row) as $c => $v) {
                    $lebar[$c] = max($lebar[$c] ?? 8, min(45, mb_strlen((string) $v) + 2));
                }
            }
            $xml .= '<cols>';
            foreach ($lebar as $c => $w) {
                $xml .= '<col min="' . ($c + 1) . '" max="' . ($c + 1) . '" width="' . $w . '" customWidth="1"/>';
            }
            $xml .= '</cols><sheetData>';

            foreach (array_values($rows) as $r => $row) {
                $xml .= '<row r="' . ($r + 1) . '">';
                foreach (array_values($row) as $c => $v) {
                    $ref = self::hurufKolom($c) . ($r + 1);
                    $gaya = $r === 0 ? ' s="1"' : '';
                    if ($v === null || $v === '') {
                        $xml .= '<c r="' . $ref . '"' . $gaya . '/>';
                    } elseif (is_int($v) || is_float($v)) {
                        $xml .= '<c r="' . $ref . '"' . $gaya . '><v>' . $v . '</v></c>';
                    } else {
                        $xml .= '<c r="' . $ref . '"' . $gaya . ' t="inlineStr"><is><t xml:space="preserve">' . $e($v) . '</t></is></c>';
                    }
                }
                $xml .= '</row>';
            }

            $xml .= '</sheetData></worksheet>';
            $zip->addFromString('xl/worksheets/sheet' . ($i + 1) . '.xml', $xml);
        }

        $zip->close();
    }

    private static function jadikanKolom(array $baris): array
    {
        if (count($baris) < 1) {
            return [];
        }

        // array_shift akan mengubah nomor baris, jadi judul diambil manual.
        $kunciJudul = array_key_first($baris);
        $judul = array_map(fn ($j) => self::normalJudul((string) $j), $baris[$kunciJudul]);
        unset($baris[$kunciJudul]);

        $hasil = [];
        foreach ($baris as $nomor => $isi) {
            $kolom = [];
            foreach ($judul as $k => $nama) {
                if ($nama === '') {
                    continue;
                }
                $kolom[$nama] = isset($isi[$k]) ? trim((string) $isi[$k]) : '';
            }

            if (implode('', $kolom) === '') {
                continue;
            }

            $hasil[] = ['nomor_baris' => $nomor, 'kolom' => $kolom];
        }

        return $hasil;
    }

    private static function bacaCsv(string $path): array
    {
        $isi = preg_replace('/^\xEF\xBB\xBF/', '', file_get_contents($path));

        // Excel Indonesia biasanya memakai titik koma sebagai pemisah.
        $barisPertama = strtok($isi, "\n");
        $pemisah = substr_count($barisPertama, ';') > substr_count($barisPertama, ',') ? ';' : ',';

        $handle = fopen('php://temp', 'r+');
        fwrite($handle, $isi);
        rewind($handle);

        $baris = [];
        $nomor = 1;
        while (($data = fgetcsv($handle, 0, $pemisah, '"', '\\')) !== false) {
            $baris[$nomor++] = $data;
        }
        fclose($handle);

        return self::urutkanNomor($baris);
    }

    /**
     * @return array<string, array<int, array>> nama sheet => baris (kunci = nomor baris Excel)
     */
    private static function bacaXlsx(string $path): array
    {
        if (!class_exists(\ZipArchive::class)) {
            throw new RuntimeException('Ekstensi zip PHP belum aktif. Simpan file sebagai CSV lalu unggah ulang.');
        }

        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('File Excel tidak dapat dibuka.');
        }

        $teks = [];
        $xmlTeks = $zip->getFromName('xl/sharedStrings.xml');
        if ($xmlTeks !== false) {
            $sx = simplexml_load_string($xmlTeks);
            foreach ($sx->si as $si) {
                if (isset($si->t)) {
                    $teks[] = (string) $si->t;
                } else {
                    $gabung = '';
                    foreach ($si->r as $r) {
                        $gabung .= (string) $r->t;
                    }
                    $teks[] = $gabung;
                }
            }
        }

        $wb = $zip->getFromName('xl/workbook.xml');
        $rels = $zip->getFromName('xl/_rels/workbook.xml.rels');

        if ($wb === false || $rels === false) {
            $zip->close();
            throw new RuntimeException('Struktur file Excel tidak dikenali.');
        }

        $target = [];
        $rx = simplexml_load_string($rels);
        foreach ($rx->Relationship as $rel) {
            $t = ltrim((string) $rel['Target'], '/');
            $target[(string) $rel['Id']] = str_starts_with($t, 'xl/') ? $t : 'xl/' . $t;
        }

        $wbx = simplexml_load_string($wb);
        $wbx->registerXPathNamespace('m', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');

        $hasil = [];
        foreach ($wbx->xpath('//m:sheets/m:sheet') ?: [] as $sheet) {
            $rid = (string) $sheet->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
            $xml = isset($target[$rid]) ? $zip->getFromName($target[$rid]) : false;
            if ($xml === false) {
                continue;
            }
            $hasil[(string) $sheet['name']] = self::bacaSheetXml($xml, $teks);
        }

        $zip->close();

        if (!$hasil) {
            throw new RuntimeException('Tidak ada sheet yang dapat dibaca pada file Excel.');
        }

        return $hasil;
    }

    private static function bacaSheetXml(string $xml, array $teks): array
    {
        $sheet = simplexml_load_string($xml);
        $baris = [];

        foreach ($sheet->sheetData->row as $row) {
            $isi = [];
            foreach ($row->c as $c) {
                $kolom = self::indeksKolom(preg_replace('/\d+/', '', (string) $c['r']));
                $tipe = (string) $c['t'];

                if ($tipe === 's') {
                    $nilai = $teks[(int) $c->v] ?? '';
                } elseif ($tipe === 'inlineStr') {
                    $nilai = (string) $c->is->t;
                } else {
                    $nilai = (string) $c->v;
                    if (is_numeric($nilai) && str_contains($nilai, '.')) {
                        $nilai = (string) round((float) $nilai, 6);
                    }
                }

                $isi[$kolom] = $nilai;
            }

            if ($isi) {
                $lengkap = [];
                for ($k = 0; $k <= max(array_keys($isi)); $k++) {
                    $lengkap[$k] = $isi[$k] ?? '';
                }
                $baris[(int) $row['r']] = $lengkap;
            }
        }

        return self::urutkanNomor($baris);
    }

    private static function urutkanNomor(array $baris): array
    {
        ksort($baris);

        return $baris;
    }

    private static function indeksKolom(string $huruf): int
    {
        $n = 0;
        foreach (str_split(strtoupper($huruf)) as $h) {
            $n = $n * 26 + (ord($h) - 64);
        }

        return $n - 1;
    }

    private static function hurufKolom(int $i): string
    {
        $s = '';
        $i++;
        while ($i > 0) {
            $m = ($i - 1) % 26;
            $s = chr(65 + $m) . $s;
            $i = intdiv($i - 1, 26);
        }

        return $s;
    }
}
