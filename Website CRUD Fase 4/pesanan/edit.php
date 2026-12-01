<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';
$root = '..';

$allowed_status = ['Lunas', 'Belum Lunas'];

$id = $_GET['id'] ?? '';

$result = pg_query_params(
    $conn,
    "SELECT p.id_pesanan, p.tanggal, p.status_pembayaran,
            TRIM(p.id_pelanggan) AS id_pelanggan
     FROM pesanan p WHERE p.id_pesanan = $1",
    [$id]
);
$data = pg_fetch_assoc($result);

if (!$data) {
    die('Pesanan tidak ditemukan. <a href="index.php">Kembali</a>');
}

// Pesanan yang sudah selesai tidak boleh diubah lewat URL langsung.
if ($data['status_pembayaran'] !== 'Belum Lunas') {
    die('Pesanan sudah selesai dan tidak bisa diubah. <a href="index.php">Kembali</a>');
}

$result = pg_query(
    $conn,
    "SELECT TRIM(id_pelanggan) AS id_pelanggan, nama_pelanggan
     FROM pelanggan ORDER BY id_pelanggan"
);
$pelangganList = pg_fetch_all($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tanggal = $_POST['tanggal'] ?? '';
    $idPlg   = $_POST['id_pelanggan'] ?? '';
    $status  = $_POST['status_pembayaran'] ?? '';

    if ($tanggal === '' || $idPlg === '' || !in_array($status, $allowed_status, true)) {
        pesan('Input update pesanan tidak valid!', 'error');
    } else {
        $result = pg_query_params(
            $conn,
            "UPDATE pesanan
             SET tanggal = $1, id_pelanggan = $2, status_pembayaran = $3
             WHERE id_pesanan = $4",
            [$tanggal, $idPlg, $status, $id]
        );

        if ($result && pg_affected_rows($result) > 0) {
            pesan('Pesanan berhasil diperbarui!');
            header('Location: index.php');
            exit;
        } else {
            pesan('Pesanan gagal diperbarui: ' . pg_last_error($conn), 'error');
        }
    }
}

$judul = 'Ubah Pesanan';
include __DIR__ . '/../layout/header.php';
?>

<div class="section">

    <h2>🧾 Ubah Pesanan</h2>

    <form method="POST">
        <input type="text" value="<?= e(trim($data['id_pesanan'])) ?>" disabled>
        <input type="date" name="tanggal" value="<?= e($tanggal ?? $data['tanggal']) ?>" required>

        <select name="id_pelanggan" required>
            <?php if ($pelangganList): ?>
                <?php foreach ($pelangganList as $pl): ?>
                <option value="<?= e($pl['id_pelanggan']) ?>"
                    <?= (($idPlg ?? $data['id_pelanggan']) === $pl['id_pelanggan']) ? 'selected' : '' ?>>
                    <?= e($pl['nama_pelanggan']) ?>
                </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>

        <select name="status_pembayaran" required>
            <?php foreach ($allowed_status as $s): ?>
            <option value="<?= e($s) ?>"
                <?= (($status ?? $data['status_pembayaran']) === $s) ? 'selected' : '' ?>>
                <?= e($s) ?>
            </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Simpan Perubahan</button>
    </form>

    <p>Catatan: item pesanan dan pembayaran tidak diubah di halaman ini. Lihat menu Detail.</p>
    <p><a href="index.php"><button type="button">Kembali</button></a></p>

</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
