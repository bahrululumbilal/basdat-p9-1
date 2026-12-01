-- ============================================================
-- BASIS DATA KADAI AMAK PARIS -- FASE 4
-- Lanjutan skrip Fase 3 (PostgreSQL)
--
-- Perubahan di Fase 4:
--   status_pembayaran pada tabel pesanan ditambah pilihan 'Batal'.
--   Ini untuk memenuhi aturan Fase 1: data transaksi yang dibatalkan
--   tidak dihapus permanen, hanya diubah statusnya.
--
-- Cara pakai:
--   1. Di DBeaver / psql, jalankan dulu: CREATE DATABASE kadai_amak_paris_fase4;
--   2. Connect ke database kadai_amak_paris_fase4.
--   3. Jalankan seluruh isi file ini.
-- ============================================================

-- Baris ini hanya dipakai kalau ingin mengulang dari awal.
DROP TABLE IF EXISTS pembayaran;
DROP TABLE IF EXISTS detail_pesanan;
DROP TABLE IF EXISTS pesanan;
DROP TABLE IF EXISTS menu;
DROP TABLE IF EXISTS pegawai;
DROP TABLE IF EXISTS pelanggan;

-- Tabel pelanggan diisi otomatis dari form Tambah Pesanan.
-- Website hanya menampilkan datanya (read only) sebagai catatan histori.
CREATE TABLE pelanggan (
    id_pelanggan   CHAR(6)       PRIMARY KEY,
    nama_pelanggan VARCHAR(100)  NOT NULL,
    no_telepon     VARCHAR(15)   UNIQUE
);

CREATE TABLE pegawai (
    id_pegawai   CHAR(5)       PRIMARY KEY,
    nama_pegawai VARCHAR(100)  NOT NULL,
    peran        VARCHAR(20)   NOT NULL
                 CHECK (peran IN ('Kasir', 'Koki', 'Pramusaji'))
);

CREATE TABLE menu (
    id_menu   CHAR(3)       PRIMARY KEY,
    nama_menu VARCHAR(100)  NOT NULL,
    harga     INT           NOT NULL CHECK (harga > 0),
    kategori  VARCHAR(20)   NOT NULL
);

CREATE TABLE pesanan (
    id_pesanan         CHAR(6)      PRIMARY KEY,
    tanggal            DATE         NOT NULL,
    total_harga        INT          NOT NULL,
    status_pembayaran  VARCHAR(15)  NOT NULL
                       CHECK (status_pembayaran IN ('Lunas', 'Belum Lunas', 'Batal')),
    id_pelanggan       CHAR(6)      NOT NULL,
    CONSTRAINT fk_pesanan_pelanggan
        FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan)
);

CREATE TABLE detail_pesanan (
    id_pesanan  CHAR(6)  NOT NULL,
    id_menu     CHAR(3)  NOT NULL,
    kuantitas   INT      NOT NULL CHECK (kuantitas > 0),
    subtotal    INT      NOT NULL,
    PRIMARY KEY (id_pesanan, id_menu),
    CONSTRAINT fk_detail_pesanan
        FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan),
    CONSTRAINT fk_detail_menu
        FOREIGN KEY (id_menu) REFERENCES menu(id_menu)
);

CREATE TABLE pembayaran (
    id_pesanan    CHAR(6)      NOT NULL,
    id_bayar      INT          NOT NULL,
    metode        VARCHAR(10)  NOT NULL
                  CHECK (metode IN ('Tunai', 'QRIS')),
    status_bayar  VARCHAR(10)  NOT NULL
                  CHECK (status_bayar IN ('Berhasil', 'Gagal')),
    id_pegawai    CHAR(5)      NOT NULL,
    PRIMARY KEY (id_pesanan, id_bayar),
    CONSTRAINT fk_bayar_pesanan
        FOREIGN KEY (id_pesanan) REFERENCES pesanan(id_pesanan),
    CONSTRAINT fk_bayar_pegawai
        FOREIGN KEY (id_pegawai) REFERENCES pegawai(id_pegawai)
);

CREATE INDEX idx_pesanan_pelanggan  ON pesanan(id_pelanggan);
CREATE INDEX idx_pesanan_tanggal    ON pesanan(tanggal);
CREATE INDEX idx_detail_menu        ON detail_pesanan(id_menu);
CREATE INDEX idx_pembayaran_pegawai ON pembayaran(id_pegawai);

-- ------------------------------------------------------------
-- DATA CONTOH (sama seperti Fase 3)
-- ------------------------------------------------------------

INSERT INTO pelanggan (id_pelanggan, nama_pelanggan, no_telepon) VALUES
('PLG001', 'Bilal',          '0895341016940'),
('PLG002', 'Rayhand',        '082173955857'),
('PLG003', 'Dina Putri',     '081234567801'),
('PLG004', 'Siti Rahmawati', '081234567802'),
('PLG005', 'Budi Santoso',   '081234567803');

INSERT INTO pegawai (id_pegawai, nama_pegawai, peran) VALUES
('PGW01', 'Uni',   'Kasir'),
('PGW02', 'Rani',  'Kasir'),
('PGW03', 'Rudi',  'Koki'),
('PGW04', 'Agus',  'Koki'),
('PGW05', 'Nadia', 'Pramusaji');

INSERT INTO menu (id_menu, nama_menu, harga, kategori) VALUES
('M01', 'Nasi Paru',    15000, 'Makanan'),
('M02', 'Sate Padang',  20000, 'Makanan'),
('M03', 'Es Teh Manis',  5000, 'Minuman'),
('M04', 'Nasi Rendang', 25000, 'Makanan'),
('M05', 'Teh Talua',    12000, 'Minuman'),
('M06', 'Es Jeruk',      8000, 'Minuman');

INSERT INTO pesanan (id_pesanan, tanggal, total_harga, status_pembayaran, id_pelanggan) VALUES
('PSN001', '2026-06-10', 40000, 'Lunas',       'PLG001'),
('PSN002', '2026-06-10', 35000, 'Lunas',       'PLG002'),
('PSN003', '2026-06-11', 42000, 'Lunas',       'PLG003'),
('PSN004', '2026-06-11', 56000, 'Lunas',       'PLG004'),
('PSN005', '2026-06-12', 60000, 'Belum Lunas', 'PLG005');

-- Detail pesanan diambil dari contoh tabel Fase 2.
-- Di laporan Fase 3 bagian INSERT tidak dicantumkan, jadi saya lengkapi di sini.
INSERT INTO detail_pesanan (id_pesanan, id_menu, kuantitas, subtotal) VALUES
('PSN001', 'M01', 2, 30000),
('PSN001', 'M03', 2, 10000),
('PSN002', 'M02', 1, 20000),
('PSN002', 'M01', 1, 15000),
('PSN003', 'M04', 1, 25000),
('PSN003', 'M05', 1, 12000),
('PSN003', 'M03', 1,  5000),
('PSN004', 'M04', 1, 25000),
('PSN004', 'M01', 1, 15000),
('PSN004', 'M06', 2, 16000),
('PSN005', 'M04', 1, 25000),
('PSN005', 'M02', 1, 20000),
('PSN005', 'M01', 1, 15000);

INSERT INTO pembayaran (id_pesanan, id_bayar, metode, status_bayar, id_pegawai) VALUES
('PSN001', 1, 'Tunai', 'Berhasil', 'PGW01'),
('PSN002', 1, 'QRIS',  'Berhasil', 'PGW01'),
('PSN003', 1, 'QRIS',  'Gagal',    'PGW02'),
('PSN003', 2, 'Tunai', 'Berhasil', 'PGW02'),
('PSN004', 1, 'QRIS',  'Berhasil', 'PGW02'),
('PSN005', 1, 'QRIS',  'Gagal',    'PGW01');
