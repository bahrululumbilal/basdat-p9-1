# Panduan Website CRUD Kadai Amak Paris

## 1. Proses bisnis utama

Pencatatan pesanan dan pembayaran penjualan. Alurnya: kasir membuat pesanan
dengan menulis nama pelanggan langsung → memilih menu dan jumlah → sistem
menyimpan detail pesanan dan pembayaran → data bisa dilihat, diubah,
dilunasi, atau dibatalkan → laporan menampilkan hasil query Fase 3.

## 2. Fitur per halaman

| Halaman | Create | Read | Update | Delete |
|---|---|---|---|---|
| Menu | Tambah Menu | Daftar Menu | Ubah Menu | Hapus Menu |
| Pelanggan | - | Daftar Pelanggan | - | - |
| Pegawai | Tambah Pegawai | Daftar Pegawai | Ubah Pegawai | Hapus Pegawai |
| Pesanan | Tambah Pesanan | Daftar & Detail | Ubah, Lunasi | Batalkan |
| Laporan | - | 3 query mission objectives | - | - |

Halaman pelanggan **hanya read**. Nama pelanggan tidak ditambah manual di
halaman itu, melainkan ditulis langsung di form Tambah Pesanan. Kalau nama
itu belum ada, sistem membuat data pelanggan otomatis sebagai catatan histori.
Kalau sudah ada, data yang lama dipakai lagi.

Pencocokan nama pelanggan tidak membedakan huruf besar/kecil, jadi `bilal`
dan `Bilal` dianggap pelanggan yang sama.

Pesanan tidak dihapus permanen. Pembatalan hanya mengubah status jadi `Batal`
supaya riwayat transaksi tetap tersimpan. Pesanan yang sudah **Lunas** atau
**Batal** tidak bisa diubah lagi — tombol Edit, Lunasi, dan Batalkan hanya
muncul untuk pesanan berstatus **Belum Lunas**.

Beranda menampilkan dashboard ringkas (jumlah menu, jumlah pesanan, omzet)
dan tabel Menu Terlaris.

## 3. Cara menjalankan

1. Di DBeaver/PSQL, buat database `kadai_amak_paris_fase4`.
2. Jalankan seluruh isi `database/kadai_amak_paris.sql`.
3. Salin `Website CRUD Fase 4/.env.example` menjadi `.env`, lalu isi
   `DB_PASSWORD` dengan password PostgreSQL kamu. Jangan commit file `.env`.
4. Letakkan folder di `htdocs`, lalu buka:
   `http://localhost/Website%20CRUD%20Fase%204/index.php`

Bisa juga dari dalam folder menjalankan `php -S localhost:8000`, lalu buka
`http://localhost:8000`.

Untuk deploy gratis ke internet, lihat `docs/DEPLOY.md`.

## 4. Struktur folder

```
config/db.php        koneksi database
config/fungsi.php    e(), buatId(), pesan(), tampilkanPesan()
layout/header.php    judul, menu navigasi, notifikasi
layout/footer.php    penutup halaman
assets/style.css     tampilan (sama seperti praktikum lab_simple_crud)
index.php            beranda: ringkasan + pesanan terakhir
menu/                CRUD menu
pelanggan/           hanya daftar pelanggan (read)
pegawai/             CRUD pegawai
pesanan/             tambah, daftar, detail, ubah, lunasi, batal
laporan/             3 query mission objectives Fase 3
database/            file .sql
docs/                panduan, catatan teknis, screenshot
```

## 5. Screenshot

Simpan screenshot di `docs/screenshot/`. Screenshot yang ada sekarang diambil
sebelum tampilan diperbarui, jadi sebaiknya diambil ulang.
