<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';
$root = '..';

$allowed_peran = ['Kasir', 'Koki', 'Pramusaji'];

$id = $_GET['id'] ?? '';

$result = pg_query_params(
    $conn,
    "SELECT TRIM(id_pegawai) AS id_pegawai, nama_pegawai, peran
     FROM pegawai WHERE id_pegawai = $1",
    [$id]
);
$data = pg_fetch_assoc($result);

if (!$data) {
    die('Pegawai tidak ditemukan. <a href="index.php">Kembali</a>');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama  = trim($_POST['nama_pegawai'] ?? '');
    $peran = $_POST['peran'] ?? '';

    if ($nama === '' || !in_array($peran, $allowed_peran, true)) {
        pesan('Input pegawai tidak valid!', 'error');
    } else {
        $result = pg_query_params(
            $conn,
            "UPDATE pegawai SET nama_pegawai = $1, peran = $2
             WHERE id_pegawai = $3",
            [$nama, $peran, $id]
        );

        if ($result && pg_affected_rows($result) > 0) {
            pesan('Pegawai berhasil diperbarui!');
            header('Location: index.php');
            exit;
        } else {
            pesan('Pegawai gagal diperbarui: ' . pg_last_error($conn), 'error');
        }
    }
}

$judul = 'Ubah Pegawai';
include __DIR__ . '/../layout/header.php';
?>

<div class="section">

    <h2>🧑‍🍳 Ubah Pegawai</h2>

    <form method="POST">
        <input type="text" value="<?= e($data['id_pegawai']) ?>" disabled>
        <input type="text" name="nama_pegawai" value="<?= e($nama ?? $data['nama_pegawai']) ?>" required>
        <select name="peran" required>
            <?php foreach ($allowed_peran as $pilihan): ?>
            <option value="<?= e($pilihan) ?>"
                <?= (($peran ?? $data['peran']) === $pilihan) ? 'selected' : '' ?>>
                <?= e($pilihan) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Simpan Perubahan</button>
    </form>

    <p><a href="index.php"><button type="button">Kembali</button></a></p>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
