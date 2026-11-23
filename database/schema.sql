CREATE TABLE users (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW()
);

SELECT table_name
FROM information_schema.tables
WHERE table_schema = 'public'
  AND table_type = 'BASE TABLE'
ORDER BY table_name;

SELECT column_name, data_type, udt_name
FROM information_schema.columns
WHERE table_schema = 'public'
  AND table_name = 'users'
  AND column_name = 'id';



BEGIN;

-- 1. KRITERIA
CREATE TABLE kriteria (
    id SERIAL PRIMARY KEY,
    kode VARCHAR(10) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    indikator TEXT NOT NULL,
    satuan VARCHAR(30),
    jenis VARCHAR(10) NOT NULL
        CHECK (jenis IN ('benefit', 'cost')),
    transformasi VARCHAR(20) NOT NULL DEFAULT 'none'
        CHECK (transformasi IN ('none', 'log', 'rating_terbobot')),
    sumber_data VARCHAR(150),
    urutan SMALLINT NOT NULL,
    aktif BOOLEAN NOT NULL DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW()
);

INSERT INTO kriteria
(kode, nama, indikator, satuan, jenis, transformasi, sumber_data, urutan)
VALUES
('C1', 'Kualitas daya tarik', 'Rating terbobot',
 'skala 1-5', 'benefit', 'rating_terbobot',
 'Data penilaian pengunjung', 1),

('C2', 'Popularitas', 'Jumlah ulasan (logaritma)',
 'ulasan', 'benefit', 'log',
 'Data penilaian pengunjung', 2),

('C3', 'Aksesibilitas',
 'Jarak tempuh jalan raya ke pusat ibu kota kecamatan',
 'km', 'cost', 'none',
 'Pengukuran jarak melalui peta', 3),

('C4', 'Dukungan akomodasi',
 'Jumlah kamar hotel dan penginapan',
 'kamar', 'benefit', 'none',
 'Data hotel dan penginapan', 4),

('C5', 'Sarana ekonomi pendukung',
 'Jumlah rumah makan dan restoran',
 'unit', 'benefit', 'none',
 'Data rumah makan dan restoran', 5);


-- 2. KECAMATAN
CREATE TABLE kecamatan (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(60) NOT NULL UNIQUE
);

INSERT INTO kecamatan (nama) VALUES
('Balige'),
('Tampahan'),
('Ajibata'),
('Pintu Pohan Meranti'),
('Lumban Julu'),
('Porsea'),
('Laguboti'),
('Uluan'),
('Sigumpar'),
('Silaen'),
('Habinsaran'),
('Borbor'),
('Siantar Narumonda'),
('Nassau'),
('Bonatua Lunasi'),
('Parmaksian');


-- 3. DESTINASI WISATA (ALTERNATIF)
CREATE TABLE destinasi (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    desa VARCHAR(100) NOT NULL,
    kecamatan_id INT NOT NULL
        REFERENCES kecamatan(id),
    kategori VARCHAR(10) NOT NULL
        CHECK (kategori IN ('alam', 'budaya', 'buatan')),
    aktif BOOLEAN NOT NULL DEFAULT TRUE,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW(),
    UNIQUE (nama, desa)
);


-- 4. DATA MENTAH RATING DAN ULASAN
CREATE TABLE destinasi_data (
    id SERIAL PRIMARY KEY,
    destinasi_id INT NOT NULL UNIQUE
        REFERENCES destinasi(id) ON DELETE CASCADE,
    rating NUMERIC(2,1)
        CHECK (rating BETWEEN 1 AND 5),
    jumlah_ulasan INT
        CHECK (jumlah_ulasan >= 0),
    sumber_rating VARCHAR(150),
    tanggal_akses DATE,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW()
);


-- 5. NILAI KRITERIA INDUK (C3-C5)
CREATE TABLE nilai_kriteria (
    id SERIAL PRIMARY KEY,
    destinasi_id INT NOT NULL
        REFERENCES destinasi(id) ON DELETE CASCADE,
    kriteria_id INT NOT NULL
        REFERENCES kriteria(id),
    nilai_mentah NUMERIC(14,4) NOT NULL
        CHECK (nilai_mentah >= 0),
    tahun_data SMALLINT,
    sumber VARCHAR(150),
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW(),
    UNIQUE (destinasi_id, kriteria_id)
);


-- 6. SESI PERHITUNGAN
CREATE TABLE sesi_perhitungan (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    catatan TEXT,
    dibuat_oleh INT
        REFERENCES users(id) ON DELETE SET NULL,

    -- Default berdasarkan median jumlah ulasan data penelitian.
    -- Nilainya tetap dapat diubah pada setiap sesi.
    ambang_ulasan INT NOT NULL DEFAULT 76
        CHECK (ambang_ulasan > 0),

    -- Rata-rata rating yang digunakan dalam Weighted Rating.
    -- Disimpan agar parameter perhitungan dapat ditelusuri.
    rata_rata_rating NUMERIC(4,3)
        CHECK (rata_rata_rating BETWEEN 1 AND 5),

    dipublikasikan BOOLEAN NOT NULL DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW()
);

-- Hanya satu sesi boleh dipublikasikan.
CREATE UNIQUE INDEX uniq_sesi_dipublikasikan
ON sesi_perhitungan (dipublikasikan)
WHERE dipublikasikan = TRUE;


-- 7. SNAPSHOT MATRIKS KEPUTUSAN
CREATE TABLE sesi_matriks (
    id SERIAL PRIMARY KEY,
    sesi_id INT NOT NULL
        REFERENCES sesi_perhitungan(id) ON DELETE CASCADE,
    destinasi_id INT NOT NULL
        REFERENCES destinasi(id),
    kriteria_id INT NOT NULL
        REFERENCES kriteria(id),
    jenis VARCHAR(10) NOT NULL
        CHECK (jenis IN ('benefit', 'cost')),
    nilai_mentah NUMERIC(14,4) NOT NULL
        CHECK (nilai_mentah >= 0),
    nilai_olah NUMERIC(14,6) NOT NULL
        CHECK (nilai_olah >= 0),
    tahun_data SMALLINT,
    sumber VARCHAR(150),
    UNIQUE (sesi_id, destinasi_id, kriteria_id)
);


-- 8. PERBANDINGAN BERPASANGAN AHP
CREATE TABLE perbandingan_ahp (
    id SERIAL PRIMARY KEY,
    sesi_id INT NOT NULL
        REFERENCES sesi_perhitungan(id) ON DELETE CASCADE,
    penilai VARCHAR(100) NOT NULL DEFAULT 'Pakar 1',
    kriteria_i INT NOT NULL REFERENCES kriteria(id),
    kriteria_j INT NOT NULL REFERENCES kriteria(id),
    nilai NUMERIC(8,6) NOT NULL
        CHECK (nilai > 0 AND nilai <= 9),
    CHECK (kriteria_i < kriteria_j),
    UNIQUE (sesi_id, penilai, kriteria_i, kriteria_j)
);


-- 9. BOBOT KRITERIA
CREATE TABLE bobot_kriteria (
    id SERIAL PRIMARY KEY,
    sesi_id INT NOT NULL
        REFERENCES sesi_perhitungan(id) ON DELETE CASCADE,
    kriteria_id INT NOT NULL REFERENCES kriteria(id),
    bobot NUMERIC(8,6) NOT NULL
        CHECK (bobot BETWEEN 0 AND 1),
    UNIQUE (sesi_id, kriteria_id)
);


-- 10. KONSISTENSI AHP
CREATE TABLE konsistensi_ahp (
    id SERIAL PRIMARY KEY,
    sesi_id INT NOT NULL UNIQUE
        REFERENCES sesi_perhitungan(id) ON DELETE CASCADE,
    lambda_max NUMERIC(10,6) NOT NULL,
    ci NUMERIC(10,6) NOT NULL,
    cr NUMERIC(10,6) NOT NULL,
    konsisten BOOLEAN NOT NULL
);


-- 11. HASIL TOPSIS
CREATE TABLE hasil_topsis (
    id SERIAL PRIMARY KEY,
    sesi_id INT NOT NULL
        REFERENCES sesi_perhitungan(id) ON DELETE CASCADE,
    destinasi_id INT NOT NULL
        REFERENCES destinasi(id),
    d_plus NUMERIC(14,6) NOT NULL,
    d_minus NUMERIC(14,6) NOT NULL,
    nilai_preferensi NUMERIC(10,6) NOT NULL
        CHECK (nilai_preferensi BETWEEN 0 AND 1),
    peringkat INT NOT NULL CHECK (peringkat > 0),
    UNIQUE (sesi_id, destinasi_id)
);


-- 12. INDEKS
CREATE INDEX idx_destinasi_kecamatan
ON destinasi(kecamatan_id);

CREATE INDEX idx_nilai_kriteria_krit
ON nilai_kriteria(kriteria_id);

CREATE INDEX idx_sesi_matriks_sesi
ON sesi_matriks(sesi_id);

CREATE INDEX idx_hasil_sesi_peringkat
ON hasil_topsis(sesi_id, peringkat);


-- 13. VIEW PERINGKAT PUBLIK
CREATE VIEW v_peringkat_publik AS
SELECT
    h.peringkat,
    d.id AS destinasi_id,
    d.nama AS destinasi,
    d.desa,
    k.nama AS kecamatan,
    d.kategori,
    h.nilai_preferensi,
    h.d_plus,
    h.d_minus,
    s.id AS sesi_id
FROM hasil_topsis h
JOIN sesi_perhitungan s
    ON s.id = h.sesi_id
    AND s.dipublikasikan = TRUE
JOIN destinasi d
    ON d.id = h.destinasi_id
JOIN kecamatan k
    ON k.id = d.kecamatan_id;

COMMIT;


BEGIN;

CREATE TABLE IF NOT EXISTS data_pendukung_kecamatan (
    id SERIAL PRIMARY KEY,

    kecamatan_id INT NOT NULL UNIQUE
        REFERENCES kecamatan(id) ON DELETE CASCADE,

    jumlah_kamar INT NOT NULL DEFAULT 0
        CHECK (jumlah_kamar >= 0),

    jumlah_rumah_makan INT NOT NULL DEFAULT 0
        CHECK (jumlah_rumah_makan >= 0),

    tahun_data SMALLINT,
    sumber VARCHAR(150),

    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW()
);

COMMIT;

SELECT
    k.kode,
    COUNT(*) AS jumlah_data
FROM nilai_kriteria nk
JOIN kriteria k ON k.id = nk.kriteria_id
GROUP BY k.kode
ORDER BY k.kode;

-- Daftar tabel
SELECT table_name
FROM information_schema.tables
WHERE table_schema = 'public'
  AND table_type = 'BASE TABLE'
ORDER BY table_name;

-- Jumlah kecamatan
SELECT COUNT(*) AS total_kecamatan
FROM kecamatan;

-- Daftar kriteria
SELECT kode, nama, jenis, satuan, transformasi
FROM kriteria
ORDER BY urutan;

-- Periksa nilai default ambang ulasan
SELECT column_name, column_default
FROM information_schema.columns
WHERE table_schema = 'public'
  AND table_name = 'sesi_perhitungan'
  AND column_name = 'ambang_ulasan';