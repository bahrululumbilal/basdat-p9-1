# Basis Data P9 — Sistem Pencatatan Penjualan Kadai Amak Paris

## 1. Nama Project

**Basis Data P9 — Sistem Pencatatan Penjualan Kadai Amak Paris (Kelompok 1)**

## 2. Deskripsi Aplikasi

Aplikasi web untuk mencatat penjualan dan pembayaran pada Kadai Amak Paris.
Source code aplikasi ada di direktori `Website CRUD Fase 4/`. Repository ini
juga menyimpan dokumen tugas Fase 1 sampai Fase 4 yang dikerjakan kelompok.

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
- Tidak ada dependency manager (tanpa Composer, npm, atau package manager lain)
- Opsi deployment: `Dockerfile` (PHP 8.3 + Apache) dan `render.yaml`

## 6. Struktur Direktori

```
.
├── Instruksi tugas dari dosen/     PDF tugas Fase 1–4
├── Pengerjaan kelompokku/          PDF laporan kelompok Fase 1–3
├── Website CRUD Fase 4/
│   ├── assets/style.css            Tampilan (CSS)
│   ├── config/db.php               Koneksi PostgreSQL
│   ├── config/fungsi.php           Fungsi bantu (e, buatId, rupiah, pesan)
│   ├── layout/                     Header dan footer
│   ├── menu/                       CRUD menu
│   ├── pelanggan/                  Daftar pelanggan (read only)
│   ├── pegawai/                    CRUD pegawai
│   ├── pesanan/                    CRUD pesanan, detail, bayar, batal
│   ├── laporan/                    Query laporan
│   ├── database/*.sql              Skema dan data contoh
│   ├── docs/                       Panduan, catatan teknis, screenshot
│   ├── .env.example                Contoh konfigurasi environment
│   ├── Dockerfile                  Container PHP + Apache
│   ├── render.yaml                 Konfigurasi Render (opsional)
│   └── index.php                   Entry point / beranda
├── Dokumentasi Percakapan dan Rencana Proyek.docx
└── Sistem Basis Data Transaksi UMKM Kadai Amak Paris.pdf
```

## 7. Persyaratan Instalasi

- PHP 8.x dengan ekstensi `pgsql` aktif
- PostgreSQL (local atau cloud)
- Web server Apache / XAMPP, atau PHP built-in server
- Git (untuk mengambil repository ini)
- Opsional: Docker jika ingin menjalankan lewat container

## 8. Konfigurasi Environment

1. Di dalam `Website CRUD Fase 4/`, salin `.env.example` menjadi `.env`.
2. Isi variabel berikut sesuai database lokal kamu:

```
DB_HOST=localhost
DB_PORT=5432
DB_NAME=kadai_amak_paris_fase4
DB_USER=postgres
DB_PASSWORD=<password PostgreSQL kamu>
```

File `.env` masuk `.gitignore` dan **tidak boleh di-commit**. Untuk deployment,
`config/db.php` juga menerima satu variabel `DATABASE_URL` sebagai pengganti
semua variabel di atas.

## 9. Instalasi Dependency

Tidak ada dependency yang perlu dipasang karena aplikasi memakai PHP murni.
Jika memakai Docker, image sudah didefinisikan di `Dockerfile`:

```bash
docker build -t basdat-p9 .
docker run -p 8080:80 --env-file "Website CRUD Fase 4/.env" basdat-p9
```

## 10. Menjalankan Aplikasi Secara Lokal

Dari dalam direktori `Website CRUD Fase 4`:

```bash
php -S localhost:8000
```

Lalu buka `http://localhost:8000/index.php`.

Jika memakai XAMPP, letakkan isi folder `Website CRUD Fase 4` di `htdocs`,
lalu buka `http://localhost/<nama-folder>/index.php`.

## 11. Inisialisasi Database

1. Buat database PostgreSQL:

```sql
CREATE DATABASE kadai_amak_paris_fase4;
```

2. Hubungkan ke database tersebut, lalu jalankan seluruh isi
   `Website CRUD Fase 4/database/kadai_amak_paris.sql`.
   File ini membuat 6 tabel, index, dan data contoh.

3. Pastikan variabel di `.env` sesuai dengan database yang dibuat.

## 12. Anggota Kelompok

TODO — isi daftar anggota kelompok 1 di sini.
(Nama anggota tidak tersedia dalam source code; dokumen PDF kelompok ada di
folder `Pengerjaan kelompokku/`.)

## Catatan Tambahan

- File `.sql` berisi data contoh berupa nama dan nomor telepon. Tidak ada
  password atau credential di dalamnya.
- Seluruh konfigurasi rahasia dibaca dari environment, bukan dari source code.
- Detail prosedur deployment daring ada di `Website CRUD Fase 4/docs/DEPLOY.md`.
