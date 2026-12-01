<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';
$root = '..';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nama     = trim($_POST['nama_menu'] ?? '');
    $harga    = $_POST['harga'] ?? '';
    $kategori = trim($_POST['kategori'] ?? '');

    if ($nama === '' || $kategori === '' || !is_numeric($harga) || (float)$harga <= 0) {
        pesan('Input menu tidak valid!', 'error');
    } else {
        $id = buatId($conn, 'menu', 'id_menu', 'M', 3);

        $result = pg_query_params(
            $conn,
            "INSERT INTO menu (id_menu, nama_menu, harga, kategori)
             VALUES ($1, $2, $3, $4)",
            [$id, $nama, $harga, $kategori]
        );

        if ($result) {
            pesan('Menu berhasil ditambahkan!');
            header('Location: index.php');
            exit;
        } else {
            pesan('Menu gagal ditambahkan: ' . pg_last_error($conn), 'error');
        }
    }
}

$judul = 'Tambah Menu';
include __DIR__ . '/../layout/header.php';
?>

<div class="section">

    <h2>🍜 Tambah Menu</h2>

    <form method="POST">
        <input type="text" name="nama_menu" placeholder="Nama Menu"
               value="<?= e($nama ?? '') ?>" required>
        <input type="number" name="harga" placeholder="Harga" min="1"
               value="<?= e($harga ?? '') ?>" required>
        <input type="text" name="kategori" placeholder="Kategori"
               value="<?= e($kategori ?? '') ?>" required>
        <button type="submit">Simpan</button>
    </form>

    <p><a href="index.php"><button type="button">Kembali</button></a></p>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
