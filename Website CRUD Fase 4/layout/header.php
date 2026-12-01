<?php
if (!isset($judul)) $judul = 'Kedai Amak Paris';
if (!isset($root)) $root = '.';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($judul) ?></title>
    <link rel="stylesheet" href="<?= $root ?>/assets/style.css">
</head>

<body>

<h1>Kedai Amak Paris</h1>
<p class="subtitle">Sistem Pencatatan Penjualan</p>

<div class="menu">
    <a href="<?= $root ?>/index.php">Beranda</a>
    <a href="<?= $root ?>/menu/index.php">Menu</a>
    <a href="<?= $root ?>/pelanggan/index.php">Pelanggan</a>
    <a href="<?= $root ?>/pegawai/index.php">Pegawai</a>
    <a href="<?= $root ?>/pesanan/index.php">Pesanan</a>
    <a href="<?= $root ?>/laporan/index.php">Laporan</a>
</div>

<?php tampilkanPesan(); ?>
