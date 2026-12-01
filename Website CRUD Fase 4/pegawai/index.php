<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';
$root = '..';

$result = pg_query(
    $conn,
    "SELECT TRIM(id_pegawai) AS id_pegawai, nama_pegawai, peran
     FROM pegawai ORDER BY id_pegawai"
);
$pegawai = pg_fetch_all($result);

$judul = 'Daftar Pegawai';
include __DIR__ . '/../layout/header.php';
?>

<div class="section">

    <h2>🧑‍🍳 Daftar Pegawai</h2>

    <p><a href="create.php"><button type="button">➕ Tambah Pegawai</button></a></p>

    <table>
        <tr>
            <th>ID</th><th>Nama Pegawai</th><th>Peran</th><th>Aksi</th>
        </tr>
        <?php if ($pegawai): ?>
            <?php foreach ($pegawai as $pg): ?>
            <tr>
                <td><?= e($pg['id_pegawai']) ?></td>
                <td><?= e($pg['nama_pegawai']) ?></td>
                <td><?= e($pg['peran']) ?></td>
                <td>
                    <a href="edit.php?id=<?= urlencode($pg['id_pegawai']) ?>">
                        <button type="button" class="edit-btn">Edit</button>
                    </a>
                    <form method="POST" action="delete.php" style="display:inline;"
                          onsubmit="return confirm('Yakin ingin menghapus pegawai ini?');">
                        <input type="hidden" name="id" value="<?= e($pg['id_pegawai']) ?>">
                        <button type="submit" class="delete-btn">Hapus</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="4">Belum ada pegawai.</td></tr>
        <?php endif; ?>
    </table>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
