<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';
$root = '..';

// Query di bawah ini sama seperti SQL Mission Objectives di laporan Fase 3.

$result = pg_query(
    $conn,
    "SELECT b.metode,
            COUNT(*) AS jumlah_transaksi,
            SUM(p.total_harga) AS total_pemasukan
     FROM pembayaran b
     JOIN pesanan p ON b.id_pesanan = p.id_pesanan
     WHERE b.status_bayar = 'Berhasil'
     GROUP BY b.metode
     ORDER BY total_pemasukan DESC"
);
$metode = pg_fetch_all($result);

$result = pg_query(
    $conn,
    "SELECT tanggal,
            COUNT(*) AS jumlah_pesanan,
            SUM(total_harga) AS omzet
     FROM pesanan
     WHERE status_pembayaran = 'Lunas'
     GROUP BY tanggal
     ORDER BY tanggal"
);
$omzet = pg_fetch_all($result);

$result = pg_query(
    $conn,
    "SELECT m.nama_menu, m.kategori,
            SUM(d.kuantitas) AS total_porsi_terjual
     FROM detail_pesanan d
     JOIN menu m ON d.id_menu = m.id_menu
     GROUP BY m.nama_menu, m.kategori
     ORDER BY total_porsi_terjual DESC"
);
$terlaris = pg_fetch_all($result);

$judul = 'Laporan';
include __DIR__ . '/../layout/header.php';
?>

<div class="section">

    <h2>📊 Laporan</h2>

    <p>Halaman ini menampilkan hasil query mission objectives dari Fase 3.</p>

    <h3>1. Total pemasukan per metode pembayaran</h3>
    <table>
        <tr><th>Metode</th><th>Jumlah Transaksi</th><th>Total Pemasukan</th></tr>
        <?php if ($metode): ?>
            <?php foreach ($metode as $r): ?>
            <tr>
                <td><?= e($r['metode']) ?></td>
                <td><?= e($r['jumlah_transaksi']) ?></td>
                <td><?= e(rupiah($r['total_pemasukan'])) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <h3>2. Omzet harian</h3>
    <table>
        <tr><th>Tanggal</th><th>Jumlah Pesanan</th><th>Omzet</th></tr>
        <?php if ($omzet): ?>
            <?php foreach ($omzet as $r): ?>
            <tr>
                <td><?= e($r['tanggal']) ?></td>
                <td><?= e($r['jumlah_pesanan']) ?></td>
                <td><?= e(rupiah($r['omzet'])) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <h3>3. Menu terlaris</h3>
    <table>
        <tr><th>Nama Menu</th><th>Kategori</th><th>Total Porsi Terjual</th></tr>
        <?php if ($terlaris): ?>
            <?php foreach ($terlaris as $r): ?>
            <tr>
                <td><?= e($r['nama_menu']) ?></td>
                <td><?= e($r['kategori']) ?></td>
                <td><?= e($r['total_porsi_terjual']) ?></td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
