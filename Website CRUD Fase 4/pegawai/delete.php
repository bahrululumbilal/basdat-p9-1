<?php
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/fungsi.php';
$root = '..';

$id = $_POST['id'] ?? '';

$result = pg_query_params($conn, "DELETE FROM pegawai WHERE id_pegawai = $1", [$id]);

// Foreign key menolak kalau pegawai masih tercatat di pembayaran.
if ($result && pg_affected_rows($result) > 0) {
    pesan('Pegawai berhasil dihapus!');
} elseif ($result) {
    pesan('Pegawai tidak ditemukan.', 'error');
} else {
    pesan('Pegawai tidak bisa dihapus karena masih tercatat dalam pembayaran.', 'error');
}

header('Location: index.php');
exit;
