# Catatan Teknis

## Koneksi database

Pakai `pg_connect` di `config/db.php`, sama seperti praktikum
`lab_simple_crud`. Database yang dipakai `kadai_amak_paris_fase4`.

Password database tidak ditulis di source code. Nilainya diambil dari
file `.env` lokal (lihat `.env.example`) atau dari `DATABASE_URL` saat
di-deploy. File `.env` masuk `.gitignore` dan tidak dipublikasikan.

Semua query yang memakai input pakai `pg_query_params` dengan placeholder
`$1`, `$2`, dan seterusnya. Nilai dikirim terpisah dari perintah SQL,
jadi input tidak bisa mengubah arti query (SQL injection).

## ID otomatis

Fungsi `buatId()` di `config/fungsi.php` mengambil ID terbesar lalu
menambah 1. Contoh: `M003` jadi `M004`, `PLG005` jadi `PLG006`.

## Nama pelanggan

Nama pelanggan ditulis langsung di form Tambah Pesanan, tidak perlu
menambah data dulu di halaman Pelanggan.

Saat pesanan disimpan, sistem mencari nama itu di tabel `pelanggan`:

- kalau sudah ada, ID pelanggan yang lama dipakai;
- kalau belum ada, satu baris pelanggan baru dibuat otomatis.

Pencariannya memakai `LOWER(TRIM(nama_pelanggan)) = LOWER(TRIM($1))`,
jadi `bilal` dan `Bilal` dianggap pelanggan yang sama.

Tabel `pelanggan` jadi berisi catatan histori dan hanya bisa dilihat
(read only). `no_telepon` boleh kosong karena tidak diisi di form pesanan.

## Pesanan yang sudah selesai

Pesanan berstatus `Lunas` atau `Batal` dianggap selesai. Tombol Edit,
Lunasi, dan Batalkan hanya muncul untuk `Belum Lunas`. Penjagaan juga
dipasang di `edit.php`, `bayar.php`, dan `cancel.php` supaya tidak bisa
diubah lewat URL langsung.

## Pesan notifikasi

Fungsi `pesan()` menyimpan pesan di `$_SESSION`, lalu `tampilkanPesan()`
di `layout/header.php` yang menampilkannya setelah halaman di-redirect.

## Simpan pesanan

Pesanan, pelanggan baru (kalau ada), detail pesanan, dan pembayaran
disimpan dalam satu transaksi:

```php
pg_query($conn, 'BEGIN');
// ... INSERT ...
pg_query($conn, 'COMMIT');
```

Kalau ada yang gagal, `ROLLBACK` supaya tidak ada data setengah masuk.
Ini materi ACID.

## Harga menu

Harga diambil dari tabel `menu` pakai `SELECT harga`, bukan dari input form.
Jadi pengguna tidak bisa mengubah harga sendiri.

## Aturan hapus

- Menu dan pegawai dihapus permanen. Kalau masih dipakai transaksi,
  foreign key menolak penghapusan.
- Pelanggan tidak bisa dihapus dari website (halamannya read only).
- Pesanan tidak dihapus permanen. Statusnya diubah jadi `Batal` supaya
  riwayat transaksi tetap tersimpan (aturan Fase 1).

## Laporan

Halaman laporan hanya menjalankan query `SELECT`, sama seperti
mission objectives di Fase 3.
