<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';
$root = '..';

$id = $_GET['id'] ?? '';

$result = pg_query_params(
    $conn,
    "SELECT p.id_pesanan, p.tanggal, p.total_harga, p.status_pembayaran,
            pl.nama_pelanggan, pl.no_telepon
     FROM pesanan p
     JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
     WHERE p.id_pesanan = $1",
    [$id]
);
$p = pg_fetch_assoc($result);

if (!$p) {
    die('Pesanan tidak ditemukan. <a href="index.php">Kembali</a>');
}

$result = pg_query_params(
    $conn,
    "SELECT TRIM(d.id_menu) AS id_menu, m.nama_menu, d.kuantitas, d.subtotal
     FROM detail_pesanan d
     JOIN menu m ON d.id_menu = m.id_menu
     WHERE d.id_pesanan = $1
     ORDER BY d.id_menu",
    [$id]
);
$detail = pg_fetch_all($result);

$result = pg_query_params(
    $conn,
    "SELECT b.id_bayar, b.metode, b.status_bayar, pg.nama_pegawai
     FROM pembayaran b
     JOIN pegawai pg ON b.id_pegawai = pg.id_pegawai
     WHERE b.id_pesanan = $1
     ORDER BY b.id_bayar",
    [$id]
);
$pembayaran = pg_fetch_all($result);

$judul = 'Detail Pesanan';
include __DIR__ . '/../layout/header.php';
?>

<div class="section">

    <h2>🧾 Detail Pesanan <?= e(trim($p['id_pesanan'])) ?></h2>

    <p>Tanggal : <?= e($p['tanggal']) ?></p>
    <p>Pelanggan : <?= e($p['nama_pelanggan']) ?> (<?= e($p['no_telepon'] ?? '-') ?>)</p>
    <p>Status : <span class="status"><?= e($p['status_pembayaran']) ?></span></p>

    <h3>Item Pesanan</h3>

    <table>
        <tr><th>ID Menu</th><th>Nama Menu</th><th>Qty</th><th>Subtotal</th></tr>
        <?php if ($detail): ?>
            <?php foreach ($detail as $d): ?>
            <tr>
                <td><?= e($d['id_menu']) ?></td>
                <td><?= e($d['nama_menu']) ?></td>
                <td><?= e($d['kuantitas']) ?></td>
                <td><?= e(rupiah($d['subtotal'])) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        <tr>
            <td colspan="3"><b>Total</b></td>
            <td><b><?= e(rupiah($p['total_harga'])) ?></b></td>
        </tr>
    </table>

    <h3>Pembayaran</h3>

    <table>
        <tr><th>ID Bayar</th><th>Metode</th><th>Status</th><th>Kasir</th></tr>
        <?php if ($pembayaran): ?>
            <?php foreach ($pembayaran as $b): ?>
            <tr>
                <td><?= e($b['id_bayar']) ?></td>
                <td><?= e($b['metode']) ?></td>
                <td><?= e($b['status_bayar']) ?></td>
                <td><?= e($b['nama_pegawai']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <p><a href="index.php"><button type="button">Kembali</button></a></p>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
