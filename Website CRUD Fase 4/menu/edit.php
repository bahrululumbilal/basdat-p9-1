<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';
$root = '..';

$id = $_GET['id'] ?? '';

$result = pg_query_params(
    $conn,
    "SELECT TRIM(id_menu) AS id_menu, nama_menu, harga, kategori
     FROM menu WHERE id_menu = $1",
    [$id]
);
$data = pg_fetch_assoc($result);

if (!$data) {
    die('Menu tidak ditemukan. <a href="index.php">Kembali</a>');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama     = trim($_POST['nama_menu'] ?? '');
    $harga    = $_POST['harga'] ?? '';
    $kategori = trim($_POST['kategori'] ?? '');

    if ($nama === '' || $kategori === '' || !is_numeric($harga) || (float)$harga <= 0) {
        pesan('Input menu tidak valid!', 'error');
    } else {
        $result = pg_query_params(
            $conn,
            "UPDATE menu SET nama_menu = $1, harga = $2, kategori = $3
             WHERE id_menu = $4",
            [$nama, $harga, $kategori, $id]
        );

        if ($result && pg_affected_rows($result) > 0) {
            pesan('Menu berhasil diperbarui!');
            header('Location: index.php');
            exit;
        } else {
            pesan('Menu gagal diperbarui: ' . pg_last_error($conn), 'error');
        }
    }
}

$judul = 'Ubah Menu';
include __DIR__ . '/../layout/header.php';
?>

<div class="section">

    <h2>🍜 Ubah Menu</h2>

    <form method="POST">
        <input type="text" value="<?= e($data['id_menu']) ?>" disabled>
        <input type="text" name="nama_menu" value="<?= e($nama ?? $data['nama_menu']) ?>" required>
        <input type="number" name="harga" min="1" value="<?= e($harga ?? $data['harga']) ?>" required>
        <input type="text" name="kategori" value="<?= e($kategori ?? $data['kategori']) ?>" required>
        <button type="submit">Simpan Perubahan</button>
    </form>

    <p><a href="index.php"><button type="button">Kembali</button></a></p>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
