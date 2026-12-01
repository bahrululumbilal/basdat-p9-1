# Basis Data P9 — Sistem Pencatatan Penjualan Kadai Amak Paris

## 1. Nama Project

**Basis Data P9 — Sistem Pencatatan Penjualan Kadai Amak Paris (Kelompok 1)**

## 2. Deskripsi Aplikasi

Aplikasi web untuk mencatat penjualan dan pembayaran pada Kadai Amak Paris.
Repository ini berfokus pada source code aplikasi yang ada di direktori
`Website CRUD Fase 4/`. Dokumen pendukung tugas tidak disertakan di sini.

## 3. Tujuan Pembuatan

Tugas akhir mata kuliah Basis Data (P9): merancang database dari model
konseptual (Fase 1), model logikal (Fase 2), implementasi fisik dan query
mission objectives (Fase 3), hingga membuat aplikasi CRUD berbasis web
(Fase 4) yang terhubung ke database PostgreSQL.

## 4. Fitur Utama

- **Dashboard beranda**: jumlah menu, jumlah pesanan, omzet hari ini, total omzet,
  tabel menu terlaris, dan pesanan terakhir.
- **Menu**: tambah, lihat, ubah, dan hapus data menu.
- **Pelanggan**: hanya bisa dilihat (*read only*). Nama pelanggan ditulis langsung
  saat membuat pesanan dan dibuat otomatis di tabel `pelanggan` jika belum ada.
  Pencocokan nama tidak membedakan huruf besar/kecil.
- **Pegawai**: tambah, lihat, ubah, dan hapus data pegawai.
- **Pesanan**: buat pesanan dengan jumlah item yang bisa ditambah/dihapus secara
  dinamis, lihat detail, ubah status, lunasi, dan batalkan. Pesanan yang sudah
  `Lunas` atau `Batal` hanya bisa dilihat.
- **Laporan**: total pemasukan per metode pembayaran, omzet harian, dan menu terlaris.
- Seluruh nilai uang ditampilkan dalam format Rupiah, misalnya `Rp5.000`.

## 5. Teknologi yang Digunakan

- PHP prosedural (tidak memakai framework), dengan ekstensi `pgsql`
- PostgreSQL sebagai sistem manajemen database
- Apache / XAMPP sebagai web server lokal

## 6. Struktur Direktori

```
.
└── Website CRUD Fase 4/
    ├── assets/style.css            Tampilan (CSS)
    ├── config/db.php               Koneksi PostgreSQL
    ├── config/fungsi.php           Fungsi bantu (e, buatId, rupiah, pesan)
    ├── layout/                     Header dan footer
    ├── menu/                       CRUD menu
    ├── pelanggan/                  Daftar pelanggan (read only)
    ├── pegawai/                    CRUD pegawai
    ├── pesanan/                    CRUD pesanan, detail, bayar, batal
    ├── laporan/                    Query laporan
    ├── database/*.sql              Skema dan data contoh
    ├── docs/                       Panduan, catatan teknis, screenshot
    ├── .env.example                Contoh konfigurasi environment
    ├── Dockerfile                  Container PHP + Apache
    ├── render.yaml                 Konfigurasi Render (opsional)
    └── index.php                   Entry point / beranda
```

