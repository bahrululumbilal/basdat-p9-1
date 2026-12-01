<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';
$root = '..';

$result = pg_query(
    $conn,
    "SELECT TRIM(id_pelanggan) AS id_pelanggan, nama_pelanggan, no_telepon
     FROM pelanggan ORDER BY id_pelanggan"
);
$pelanggan = pg_fetch_all($result);

$judul = 'Daftar Pelanggan';
include __DIR__ . '/../layout/header.php';
?>

<div class="section">

    <h2>👥 Daftar Pelanggan</h2>

    <p>Halaman ini hanya untuk melihat data. Nama pelanggan otomatis tercatat
       sebagai riwayat saat membuat pesanan.</p>

    <table>
        <tr>
            <th>ID</th><th>Nama Pelanggan</th><th>No. Telepon</th>
        </tr>
        <?php if ($pelanggan): ?>
            <?php foreach ($pelanggan as $pl): ?>
            <tr>
                <td><?= e($pl['id_pelanggan']) ?></td>
                <td><?= e($pl['nama_pelanggan']) ?></td>
                <td><?= e($pl['no_telepon'] ?? '-') ?></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="3">Belum ada pelanggan.</td></tr>
        <?php endif; ?>
    </table>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
