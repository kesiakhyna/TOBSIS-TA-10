-- =====================================================================
-- SCHEMA DATABASE TOBSIS (PostgreSQL)
-- File ini aman dijalankan berulang kali: tabel/data yang sudah ada
-- tidak dihapus dan tidak diduplikasi, yang belum ada akan dibuat.
-- =====================================================================

BEGIN;

-- 0. USERS (akun admin & pelanggan)
CREATE TABLE IF NOT EXISTS users (
    id SERIAL PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW()
);

-- Jika tabel users pernah dibuat oleh migration Laravel (kolom "name"),
-- kolom itu diganti menjadi "nama".
DO $$
BEGIN
    IF EXISTS (SELECT 1 FROM information_schema.columns
               WHERE table_name = 'users' AND column_name = 'name')
       AND NOT EXISTS (SELECT 1 FROM information_schema.columns
               WHERE table_name = 'users' AND column_name = 'nama') THEN
        ALTER TABLE users RENAME COLUMN name TO nama;
    END IF;
END $$;

ALTER TABLE users ADD COLUMN IF NOT EXISTS role VARCHAR(20) NOT NULL DEFAULT 'pelanggan';
ALTER TABLE users ADD COLUMN IF NOT EXISTS kode_pelanggan VARCHAR(10);
ALTER TABLE users ADD COLUMN IF NOT EXISTS no_hp VARCHAR(20);
ALTER TABLE users ADD COLUMN IF NOT EXISTS instansi VARCHAR(150);
ALTER TABLE users ADD COLUMN IF NOT EXISTS remember_token VARCHAR(100);

DO $$
BEGIN
    IF NOT EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'users_role_check') THEN
        ALTER TABLE users ADD CONSTRAINT users_role_check
            CHECK (role IN ('admin', 'pelanggan'));
    END IF;
    IF NOT EXISTS (SELECT 1 FROM pg_constraint WHERE conname = 'users_kode_pelanggan_unique') THEN
        ALTER TABLE users ADD CONSTRAINT users_kode_pelanggan_unique UNIQUE (kode_pelanggan);
    END IF;
END $$;


-- 1. KRITERIA
CREATE TABLE IF NOT EXISTS kriteria (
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
 'Data rumah makan dan restoran', 5)
ON CONFLICT (kode) DO NOTHING;


-- 2. KECAMATAN
CREATE TABLE IF NOT EXISTS kecamatan (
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
('Parmaksian')
ON CONFLICT (nama) DO NOTHING;


-- 3. DESTINASI WISATA (ALTERNATIF)
CREATE TABLE IF NOT EXISTS destinasi (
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
CREATE TABLE IF NOT EXISTS destinasi_data (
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
CREATE TABLE IF NOT EXISTS nilai_kriteria (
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
CREATE TABLE IF NOT EXISTS sesi_perhitungan (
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
CREATE UNIQUE INDEX IF NOT EXISTS uniq_sesi_dipublikasikan
ON sesi_perhitungan (dipublikasikan)
WHERE dipublikasikan = TRUE;


-- 7. SNAPSHOT MATRIKS KEPUTUSAN
CREATE TABLE IF NOT EXISTS sesi_matriks (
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
CREATE TABLE IF NOT EXISTS perbandingan_ahp (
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
CREATE TABLE IF NOT EXISTS bobot_kriteria (
    id SERIAL PRIMARY KEY,
    sesi_id INT NOT NULL
        REFERENCES sesi_perhitungan(id) ON DELETE CASCADE,
    kriteria_id INT NOT NULL REFERENCES kriteria(id),
    bobot NUMERIC(8,6) NOT NULL
        CHECK (bobot BETWEEN 0 AND 1),
    UNIQUE (sesi_id, kriteria_id)
);


-- 10. KONSISTENSI AHP
CREATE TABLE IF NOT EXISTS konsistensi_ahp (
    id SERIAL PRIMARY KEY,
    sesi_id INT NOT NULL UNIQUE
        REFERENCES sesi_perhitungan(id) ON DELETE CASCADE,
    lambda_max NUMERIC(10,6) NOT NULL,
    ci NUMERIC(10,6) NOT NULL,
    cr NUMERIC(10,6) NOT NULL,
    konsisten BOOLEAN NOT NULL
);


-- 11. HASIL TOPSIS
CREATE TABLE IF NOT EXISTS hasil_topsis (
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


-- 12. DATA PENDUKUNG KECAMATAN (C4 & C5)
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


-- 13. PAKET LANGGANAN (harga sesuai iterasi Minggu 13)
CREATE TABLE IF NOT EXISTS paket (
    id SERIAL PRIMARY KEY,
    kode VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    durasi_bulan SMALLINT NOT NULL CHECK (durasi_bulan > 0),
    harga INT NOT NULL CHECK (harga >= 0),
    -- Harga sebelum diskon, untuk menampilkan coretan harga / hemat.
    harga_normal INT CHECK (harga_normal >= 0),
    -- TRUE: hanya bisa dibeli pelanggan yang pernah punya transaksi lunas.
    khusus_perpanjangan BOOLEAN NOT NULL DEFAULT FALSE,
    keterangan TEXT,
    aktif BOOLEAN NOT NULL DEFAULT TRUE,
    urutan SMALLINT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW()
);

INSERT INTO paket (kode, nama, durasi_bulan, harga, harga_normal, khusus_perpanjangan, keterangan, urutan)
VALUES
    ('BULANAN', 'Paket TOBSIS 1 Bulan', 1, 50000, NULL, FALSE,
     'Akses penuh analisis AHP-TOPSIS selama 1 bulan.', 1),
    ('PERPANJANG', 'Perpanjangan 1 Bulan (Promo 20%)', 1, 40000, 50000, TRUE,
     'Khusus pelanggan yang sudah pernah berlangganan.', 2),
    ('TRIBULAN', 'Paket TOBSIS 3 Bulan', 3, 120000, 150000, FALSE,
     'Akses 3 bulan, hemat Rp30.000 dibanding paket bulanan.', 3)
ON CONFLICT (kode) DO NOTHING;


-- 14. PESANAN / TRANSAKSI
CREATE TABLE IF NOT EXISTS pesanan (
    id SERIAL PRIMARY KEY,
    kode_pesanan VARCHAR(30) NOT NULL UNIQUE,
    user_id INT NOT NULL REFERENCES users(id) ON DELETE RESTRICT,
    paket_id INT NOT NULL REFERENCES paket(id),
    nominal INT NOT NULL CHECK (nominal >= 0),
    channel VARCHAR(20) NOT NULL DEFAULT 'website'
        CHECK (channel IN ('website', 'instagram', 'whatsapp', 'tiktok', 'langsung', 'lainnya')),
    metode_bayar VARCHAR(30),
    bukti_bayar VARCHAR(255),
    status VARCHAR(25) NOT NULL DEFAULT 'menunggu_pembayaran'
        CHECK (status IN ('menunggu_pembayaran', 'menunggu_verifikasi', 'lunas', 'ditolak', 'dibatalkan')),
    catatan_pelanggan TEXT,
    catatan_admin TEXT,
    tanggal_pesan TIMESTAMP NOT NULL DEFAULT NOW(),
    dibayar_at TIMESTAMP,
    diverifikasi_at TIMESTAMP,
    diverifikasi_oleh INT REFERENCES users(id) ON DELETE SET NULL,
    mulai_aktif DATE,
    berakhir DATE,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW(),
    CHECK (berakhir IS NULL OR mulai_aktif IS NULL OR berakhir > mulai_aktif)
);


-- 15. PENGELUARAN USAHA (dibandingkan dengan RAB proposal)
CREATE TABLE IF NOT EXISTS pengeluaran (
    id SERIAL PRIMARY KEY,
    tanggal DATE NOT NULL,
    kategori VARCHAR(30) NOT NULL
        CHECK (kategori IN ('bahan_habis_pakai', 'sewa_jasa', 'transportasi', 'lain_lain')),
    uraian VARCHAR(150) NOT NULL,
    nominal INT NOT NULL CHECK (nominal > 0),
    bukti VARCHAR(255),
    dicatat_oleh INT REFERENCES users(id) ON DELETE SET NULL,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW()
);


-- 16. FEEDBACK PELANGGAN (aspek sama dengan form Minggu 12)
CREATE TABLE IF NOT EXISTS feedback (
    id SERIAL PRIMARY KEY,
    user_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    pesanan_id INT REFERENCES pesanan(id) ON DELETE SET NULL,
    skor_kriteria SMALLINT NOT NULL CHECK (skor_kriteria BETWEEN 1 AND 5),
    skor_kemudahan SMALLINT NOT NULL CHECK (skor_kemudahan BETWEEN 1 AND 5),
    skor_harga SMALLINT NOT NULL CHECK (skor_harga BETWEEN 1 AND 5),
    skor_akses SMALLINT NOT NULL CHECK (skor_akses BETWEEN 1 AND 5),
    skor_layanan SMALLINT NOT NULL CHECK (skor_layanan BETWEEN 1 AND 5),
    akan_merekomendasikan BOOLEAN,
    paling_bernilai TEXT,
    kendala TEXT,
    saran TEXT,
    created_at TIMESTAMP DEFAULT NOW(),
    updated_at TIMESTAMP DEFAULT NOW(),
    UNIQUE (pesanan_id)
);


-- 17. TABEL BAWAAN LARAVEL (session login & cache)
CREATE TABLE IF NOT EXISTS sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id BIGINT,
    ip_address VARCHAR(45),
    user_agent TEXT,
    payload TEXT NOT NULL,
    last_activity INT NOT NULL
);

CREATE TABLE IF NOT EXISTS cache (
    key VARCHAR(255) PRIMARY KEY,
    value TEXT NOT NULL,
    expiration INT NOT NULL
);

CREATE TABLE IF NOT EXISTS cache_locks (
    key VARCHAR(255) PRIMARY KEY,
    owner VARCHAR(255) NOT NULL,
    expiration INT NOT NULL
);


-- 18. INDEKS
CREATE INDEX IF NOT EXISTS idx_destinasi_kecamatan ON destinasi(kecamatan_id);
CREATE INDEX IF NOT EXISTS idx_nilai_kriteria_krit ON nilai_kriteria(kriteria_id);
CREATE INDEX IF NOT EXISTS idx_sesi_matriks_sesi ON sesi_matriks(sesi_id);
CREATE INDEX IF NOT EXISTS idx_hasil_sesi_peringkat ON hasil_topsis(sesi_id, peringkat);
CREATE INDEX IF NOT EXISTS idx_pesanan_user ON pesanan(user_id);
CREATE INDEX IF NOT EXISTS idx_pesanan_status ON pesanan(status);
CREATE INDEX IF NOT EXISTS idx_pesanan_tanggal ON pesanan(tanggal_pesan);
CREATE INDEX IF NOT EXISTS idx_pengeluaran_tanggal ON pengeluaran(tanggal);
CREATE INDEX IF NOT EXISTS idx_feedback_tanggal ON feedback(created_at);
CREATE INDEX IF NOT EXISTS sessions_user_id_index ON sessions(user_id);
CREATE INDEX IF NOT EXISTS sessions_last_activity_index ON sessions(last_activity);


-- 19. VIEW PERINGKAT PUBLIK
CREATE OR REPLACE VIEW v_peringkat_publik AS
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


-- =====================================================================
-- PEMERIKSAAN (opsional, hanya menampilkan data)
-- =====================================================================

-- Daftar tabel
SELECT table_name
FROM information_schema.tables
WHERE table_schema = 'public'
  AND table_type = 'BASE TABLE'
ORDER BY table_name;

-- Daftar kriteria
SELECT kode, nama, jenis, satuan, transformasi
FROM kriteria
ORDER BY urutan;

-- Daftar paket
SELECT kode, nama, harga, durasi_bulan
FROM paket
ORDER BY urutan;
