<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';
$root = '..';

$allowed_peran = ['Kasir', 'Koki', 'Pramusaji'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama  = trim($_POST['nama_pegawai'] ?? '');
    $peran = $_POST['peran'] ?? '';

    if ($nama === '' || !in_array($peran, $allowed_peran, true)) {
        pesan('Input pegawai tidak valid!', 'error');
    } else {
        $id = buatId($conn, 'pegawai', 'id_pegawai', 'PGW', 5);

        $result = pg_query_params(
            $conn,
            "INSERT INTO pegawai (id_pegawai, nama_pegawai, peran)
             VALUES ($1, $2, $3)",
            [$id, $nama, $peran]
        );

        if ($result) {
            pesan('Pegawai berhasil ditambahkan!');
            header('Location: index.php');
            exit;
        } else {
            pesan('Pegawai gagal ditambahkan: ' . pg_last_error($conn), 'error');
        }
    }
}

$judul = 'Tambah Pegawai';
include __DIR__ . '/../layout/header.php';
?>

<div class="section">

    <h2>🧑‍🍳 Tambah Pegawai</h2>

    <form method="POST">
        <input type="text" name="nama_pegawai" placeholder="Nama Pegawai"
               value="<?= e($nama ?? '') ?>" required>
        <select name="peran" required>
            <?php foreach ($allowed_peran as $pilihan): ?>
            <option value="<?= e($pilihan) ?>"
                <?= (($peran ?? '') === $pilihan) ? 'selected' : '' ?>>
                <?= e($pilihan) ?>
            </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Simpan</button>
    </form>

    <p><a href="index.php"><button type="button">Kembali</button></a></p>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
