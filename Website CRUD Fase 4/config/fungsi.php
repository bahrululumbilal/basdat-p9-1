<?php
// Fungsi kecil yang dipakai di banyak halaman.

// Supaya pesan bisa dibawa setelah halaman di-redirect.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Supaya tulisan dari database aman ditampilkan di HTML.
function e($nilai)
{
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

// Bikin ID baru: ambil ID terbesar, lalu ditambah 1.
// Contoh: M003 -> M004, PLG005 -> PLG006, PSN001 -> PSN002.
function buatId($conn, $tabel, $kolom, $prefix, $panjang)
{
    $daftar = [
        'menu'      => 'id_menu',
        'pelanggan' => 'id_pelanggan',
        'pegawai'   => 'id_pegawai',
        'pesanan'   => 'id_pesanan'
    ];

    if (!isset($daftar[$tabel]) || $daftar[$tabel] !== $kolom) {
        die('Tabel tidak dikenal!');
    }

    $result = pg_query($conn, "SELECT MAX($kolom) AS terbesar FROM $tabel");
    $row = pg_fetch_assoc($result);

    if ($row['terbesar'] === null) {
        $nomor = 1;
    } else {
        $nomor = (int) substr(trim($row['terbesar']), strlen($prefix)) + 1;
    }

    return $prefix . str_pad($nomor, $panjang - strlen($prefix), '0', STR_PAD_LEFT);
}

// Format angka jadi Rupiah, contoh: 5000 -> Rp5.000.
function rupiah($nilai)
{
    return 'Rp' . number_format((float)$nilai, 0, ',', '.');
}

// Simpan pesan singkat, nanti ditampilkan di halaman tujuan.
function pesan($teks, $jenis = 'success')
{
    $_SESSION['messages'][] = [$jenis, $teks];
}

// Tampilkan semua pesan yang tertunda, lalu kosongkan.
function tampilkanPesan()
{
    if (!empty($_SESSION['messages'])) {
        foreach ($_SESSION['messages'] as $m) {
            echo '<div class="message ' . e($m[0]) . '">' . e($m[1]) . '</div>';
        }
        $_SESSION['messages'] = [];
    }
}
