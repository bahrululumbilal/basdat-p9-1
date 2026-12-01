# Cara bikin link internet (gratis)

Aplikasi ini butuh PHP dan PostgreSQL. Kombinasi gratis yang dipakai:
**Neon** (PostgreSQL gratis) + **Render** (web server PHP gratis).

PC kamu tidak perlu menyala setelah deploy.

---

## 1. Buat database di Neon

1. Buka https://neon.com , daftar pakai akun GitHub (gratis).
2. Buat project baru, nama bebas, region pilih yang terdekat.
3. Di halaman project, buka **SQL Editor**.
4. Salin seluruh isi file `database/kadai_amak_paris.sql`, lalu jalankan.
5. Di menu **Connection String / Connect**, salin string koneksinya.
   Bentuknya seperti:
   `postgresql://user:password@ep-xxx.ap-southeast-1.aws.neon.tech/dbname?sslmode=require`
   Simpan dulu, nanti dipakai di Render.

---

## 2. Upload kode ke GitHub

1. Buat repository baru di https://github.com/new (nama bebas, misal `kedai-amak-paris`).
2. Di folder projek ini, jalankan:

   ```bash
   git init
   git add .
   git commit -m "Website CRUD Kedai Amak Paris"
   git remote add origin https://github.com/USERNAME/kedai-amak-paris.git
   git branch -M main
   git push -u origin main
   ```

   Ganti `USERNAME` dengan username GitHub kamu.

---

## 3. Deploy di Render

1. Buka https://render.com , daftar pakai GitHub juga (gratis).
2. Klik **New > Blueprint Instance**.
3. Pilih repository GitHub tadi, lalu **Apply**.
4. Saat diminta, isi environment variable:
   - `DATABASE_URL` = connection string dari Neon langkah 1.
5. Klik **Deploy**. Tunggu sampai statusnya *Live*.
6. Link kamu muncul di bagian URL, misalnya:
   `https://kedai-amak-paris.onrender.com`

Itu link yang bisa dikirim ke orang lain.

---

## Catatan penting

- Free Render **tidak bisa diaksi selama 15 menit** kalau tidak ada yang buka.
  Saat pertama dibuka setelah itu, butuh ~1 menit untuk bangun lagi. Ini normal.
- Free Neon: 1 GB storage dan 100 jam compute per bulan. Untuk tugas, cukup.
- Jangan pakai Render Postgres gratis, karena database-nya kedaluwarsa dalam 30 hari.
  Makanya pakai Neon.
- `config/db.php` sudah otomatis memakai `DATABASE_URL` kalau ada, dan tetap
  memakai pengaturan lokal kalau dijalankan di XAMPP. Jadi kode yang sama bisa
  dipakai dua tempat.

## Sebelum dibagikan ke umum

Sekarang siapa pun yang punya link bisa menambah, mengubah, dan menghapus data.
Kalau mau aman, tambahkan login/session dulu sebelum link dibagikan luas.
