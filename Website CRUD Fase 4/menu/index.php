<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';
$root = '..';

$result = pg_query(
    $conn,
    "SELECT TRIM(id_menu) AS id_menu, nama_menu, harga, kategori
     FROM menu ORDER BY id_menu"
);
$menu = pg_fetch_all($result);

$judul = 'Daftar Menu';
include __DIR__ . '/../layout/header.php';
?>

<div class="section">

    <h2>🍜 Daftar Menu</h2>

    <p><a href="create.php"><button type="button">➕ Tambah Menu</button></a></p>

    <table>
        <tr>
            <th>ID</th><th>Nama Menu</th><th>Harga</th>
            <th>Kategori</th><th>Aksi</th>
        </tr>
        <?php if ($menu): ?>
            <?php foreach ($menu as $m): ?>
            <tr>
                <td><?= e($m['id_menu']) ?></td>
                <td><?= e($m['nama_menu']) ?></td>
                <td><?= e(rupiah($m['harga'])) ?></td>
                <td><?= e($m['kategori']) ?></td>
                <td>
                    <a href="edit.php?id=<?= urlencode($m['id_menu']) ?>">
                        <button type="button" class="edit-btn">Edit</button>
                    </a>
                    <form method="POST" action="delete.php" style="display:inline;"
                          onsubmit="return confirm('Yakin ingin menghapus menu ini?');">
                        <input type="hidden" name="id" value="<?= e($m['id_menu']) ?>">
                        <button type="submit" class="delete-btn">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">Belum ada menu.</td></tr>
        <?php endif; ?>
    </table>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
