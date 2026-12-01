<?php
require __DIR__ . '/config/db.php';
require __DIR__ . '/config/fungsi.php';
$root = '.';

$result = pg_query($conn, 'SELECT COUNT(*) FROM menu');
$jumlahMenu = pg_fetch_result($result, 0, 0);

$result = pg_query($conn, 'SELECT COUNT(*) FROM pesanan');
$jumlahPesanan = pg_fetch_result($result, 0, 0);

$result = pg_query($conn, "SELECT COALESCE(SUM(total_harga), 0) FROM pesanan WHERE status_pembayaran = 'Lunas' AND tanggal = CURRENT_DATE");
$omzetHariIni = pg_fetch_result($result, 0, 0);

$result = pg_query($conn, "SELECT COALESCE(SUM(total_harga), 0) FROM pesanan WHERE status_pembayaran = 'Lunas'");
$totalOmzet = pg_fetch_result($result, 0, 0);

$result = pg_query(
    $conn,
    "SELECT m.nama_menu, m.kategori,
            SUM(d.kuantitas) AS total_porsi_terjual
     FROM detail_pesanan d
     JOIN menu m ON d.id_menu = m.id_menu
     GROUP BY m.nama_menu, m.kategori
     ORDER BY total_porsi_terjual DESC
     LIMIT 5"
);
$terlaris = pg_fetch_all($result);

$result = pg_query(
    $conn,
    "SELECT p.id_pesanan, p.tanggal, pl.nama_pelanggan,
            p.total_harga, p.status_pembayaran
     FROM pesanan p
     JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
     ORDER BY p.id_pesanan DESC
     LIMIT 5"
);
$pesanan = pg_fetch_all($result);

$judul = 'Beranda';
include __DIR__ . '/layout/header.php';
?>

<div class="section ringkasan">

    <h2>📊 Dashboard</h2>

    <div class="stat-row">

        <div class="stat">
            Jumlah menu
            <b><?= e($jumlahMenu) ?></b>
        </div>

        <div class="stat">
            Jumlah pesanan
            <b><?= e($jumlahPesanan) ?></b>
        </div>

        <div class="stat">
            Omzet hari ini
            <b><?= e(rupiah($omzetHariIni)) ?></b>
        </div>

        <div class="stat">
            Total omzet
            <b><?= e(rupiah($totalOmzet)) ?></b>
        </div>

    </div>

</div>

<div class="section">

    <h2>🍜 Menu Terlaris</h2>

    <table>
        <tr>
            <th>No</th><th>Nama Menu</th><th>Kategori</th><th>Total Porsi Terjual</th>
        </tr>
        <?php if ($terlaris): ?>
            <?php foreach ($terlaris as $i => $m): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($m['nama_menu']) ?></td>
                <td><?= e($m['kategori']) ?></td>
                <td><?= e($m['total_porsi_terjual']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Belum ada penjualan.</td></tr>
        <?php endif; ?>
    </table>

</div>

<div class="section">

    <h2>🧾 Pesanan terakhir</h2>

    <table>
        <tr>
            <th>ID Pesanan</th><th>Tanggal</th><th>Pelanggan</th>
            <th>Total Harga</th><th>Status</th>
        </tr>
        <?php if ($pesanan): ?>
            <?php foreach ($pesanan as $p): ?>
            <tr>
                <td><?= e(trim($p['id_pesanan'])) ?></td>
                <td><?= e($p['tanggal']) ?></td>
                <td><?= e($p['nama_pelanggan']) ?></td>
                <td><?= e(rupiah($p['total_harga'])) ?></td>
                <td><?= e($p['status_pembayaran']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">Belum ada pesanan.</td></tr>
        <?php endif; ?>
    </table>

    <p><a href="pesanan/index.php">Lihat semua pesanan</a></p>

</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
