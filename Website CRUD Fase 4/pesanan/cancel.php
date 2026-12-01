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
    pesan('Pesanan yang sudah selesai tidak bisa dibatalkan.', 'error');
    header('Location: index.php');
    exit;
}

// Sesuai aturan Fase 1: transaksi yang dibatalkan tidak dihapus,
// hanya statusnya diubah jadi 'Batal' supaya riwayat tetap ada.
$result = pg_query_params(
    $conn,
    "UPDATE pesanan SET status_pembayaran = 'Batal' WHERE id_pesanan = $1",
    [$id]
);

if ($result && pg_affected_rows($result) > 0) {
    pesan('Pesanan dibatalkan. Data tetap tersimpan sebagai riwayat!');
} elseif ($result) {
    pesan('Pesanan tidak ditemukan.', 'error');
} else {
    pesan('Pesanan gagal dibatalkan: ' . pg_last_error($conn), 'error');
}

header('Location: index.php');
exit;
