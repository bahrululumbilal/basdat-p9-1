<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';
$root = '..';

$id = $_POST['id'] ?? '';

$result = pg_query_params($conn, "DELETE FROM menu WHERE id_menu = $1", [$id]);

// Foreign key menolak kalau menu sudah dipakai di detail pesanan.
if ($result && pg_affected_rows($result) > 0) {
    pesan('Menu berhasil dihapus!');
} elseif ($result) {
    pesan('Menu tidak ditemukan.', 'error');
} else {
    pesan('Menu tidak bisa dihapus karena sudah tercatat dalam pesanan.', 'error');
}

header('Location: index.php');
exit;
