<?php
// Entry point untuk Vercel serverless.
// Semua request diarahkan ke sini, lalu diteruskan ke file aplikasi yang sesuai.

$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$base = realpath(__DIR__ . '/../Website CRUD Fase 4');

// CSS dilayani langsung supaya tidak perlu file duplikat di root.
if ($path === 'assets/style.css') {
    header('Content-Type: text/css');
    readfile($base . '/assets/style.css');
    exit;
}

if ($path === '' || $path === 'index.php') {
    $file = $base . '/index.php';
} else {
    $file = $base . '/' . $path;
}

// Cegah akses di luar folder aplikasi.
$real = realpath($file);
if (!$real || strpos($real, $base) !== 0 || !is_file($real)) {
    http_response_code(404);
    echo 'Halaman tidak ditemukan.';
    exit;
}

chdir(dirname($real));
include $real;
