<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';
$root = '..';

$result = pg_query(
    $conn,
    "SELECT p.id_pesanan, p.tanggal, pl.nama_pelanggan,
            p.total_harga, p.status_pembayaran
     FROM pesanan p
     JOIN pelanggan pl ON p.id_pelanggan = pl.id_pelanggan
     ORDER BY p.id_pesanan DESC"
);
$pesanan = pg_fetch_all($result);

$judul = 'Daftar Pesanan';
include __DIR__ . '/../layout/header.php';
?>

<div class="section">

    <h2>🧾 Daftar Pesanan</h2>

    <p><a href="create.php"><button type="button">➕ Tambah Pesanan</button></a></p>

    <table>
        <tr>
            <th>ID</th><th>Tanggal</th><th>Pelanggan</th>
            <th>Total Harga</th><th>Status</th><th>Aksi</th>
        </tr>
        <?php if ($pesanan): ?>
            <?php foreach ($pesanan as $p): ?>
            <tr>
                <td><?= e(trim($p['id_pesanan'])) ?></td>
                <td><?= e($p['tanggal']) ?></td>
                <td><?= e($p['nama_pelanggan']) ?></td>
                <td><?= e(rupiah($p['total_harga'])) ?></td>
                <td><?= e($p['status_pembayaran']) ?></td>
                <td>
                    <a href="detail.php?id=<?= urlencode(trim($p['id_pesanan'])) ?>">
                        <button type="button">Detail</button>
                    </a>
                    <?php if ($p['status_pembayaran'] === 'Belum Lunas'): ?>
                    <a href="edit.php?id=<?= urlencode(trim($p['id_pesanan'])) ?>">
                        <button type="button" class="edit-btn">Edit</button>
                    </a>
                    <form method="POST" action="bayar.php" style="display:inline;"
                          onsubmit="return confirm('Yakin ingin melunasi pesanan ini?');">
                        <input type="hidden" name="id" value="<?= e(trim($p['id_pesanan'])) ?>">
                        <button type="submit">Lunasi</button>
                    </form>
                    <form method="POST" action="cancel.php" style="display:inline;"
                          onsubmit="return confirm('Batalkan pesanan ini? Data tetap tersimpan.');">
                        <input type="hidden" name="id" value="<?= e(trim($p['id_pesanan'])) ?>">
                        <button type="submit" class="delete-btn">Batalkan</button>
                    </form>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6">Belum ada pesanan.</td></tr>
        <?php endif; ?>
    </table>

    <p>Catatan: pesanan yang sudah <b>Lunas</b> atau <b>Batal</b> tidak bisa diubah
       lagi, hanya bisa dilihat lewat tombol Detail.</p>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
