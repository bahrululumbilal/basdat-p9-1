<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';

$id = $_POST['id'] ?? '';

$result = pg_query_params(
    $conn,
    "SELECT status_pembayaran FROM pesanan WHERE id_pesanan = $1",
    [$id]
);
$status = pg_fetch_result($result, 0, 0);

if ($status !== 'Belum Lunas') {
    pesan('Hanya pesanan belum lunas yang bisa dilunasi.', 'error');
    header('Location: index.php');
    exit;
}

// Transaksi: status pesanan dan status bayar diubah bersamaan.
pg_query($conn, 'BEGIN');

$r1 = pg_query_params(
    $conn,
    "UPDATE pesanan SET status_pembayaran = 'Lunas' WHERE id_pesanan = $1",
    [$id]
);
$r2 = pg_query_params(
    $conn,
    "UPDATE pembayaran SET status_bayar = 'Berhasil'
     WHERE id_pesanan = $1 AND status_bayar = 'Gagal'",
    [$id]
);

if ($r1 && $r2) {
    pg_query($conn, 'COMMIT');
    pesan('Pesanan berhasil dilunasi!');
} else {
    $pesanError = pg_last_error($conn);
    pg_query($conn, 'ROLLBACK');
    pesan('Pembayaran gagal: ' . $pesanError, 'error');
}

header('Location: index.php');
exit;
