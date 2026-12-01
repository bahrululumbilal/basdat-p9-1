<?php
// =============================================
// KONEKSI DATABASE
// =============================================

// Muat file .env lokal kalau ada. File ini tidak boleh masuk repository.
$envFile = __DIR__ . '/../.env';
if (file_exists($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $baris) {
        if (strpos(ltrim($baris), '#') === 0 || strpos($baris, '=') === false) {
            continue;
        }
        $bagian = explode('=', $baris, 2);
        putenv(trim($bagian[0]) . '=' . trim($bagian[1]));
    }
}

// Di hosting (Render + Neon), koneksi diambil dari DATABASE_URL.
// Di lokal (XAMPP/PostgreSQL), koneksi diambil dari file .env.
if (getenv('DATABASE_URL')) {

    $url      = parse_url(getenv('DATABASE_URL'));
    $host     = $url['host'];
    $port     = isset($url['port']) ? $url['port'] : 5432;
    $dbname   = ltrim($url['path'], '/');
    $user     = $url['user'];
    $password = isset($url['pass']) ? $url['pass'] : '';
    $ssl      = ' sslmode=require';

} else {

    $host     = getenv('DB_HOST') ?: 'localhost';
    $port     = getenv('DB_PORT') ?: '5432';
    $dbname   = getenv('DB_NAME') ?: 'kadai_amak_paris_fase4';
    $user     = getenv('DB_USER') ?: 'postgres';
    $password = getenv('DB_PASSWORD') ?: '';
    $ssl      = '';
}

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password$ssl");

if (!$conn) {
    die("Koneksi gagal: " . pg_last_error());
}

// Set search_path supaya tabel bisa dipanggil langsung.
pg_query($conn, "SET search_path TO public");
