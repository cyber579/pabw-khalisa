<?php

require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/mahasiswa_repo.php';

// Hanya menerima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(403);
    die("403 - Metode tidak diizinkan.");
}

// Memeriksa CSRF Token
if (!csrf_valid($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    die("403 - CSRF Token tidak valid.");
}

// Mengambil ID mahasiswa
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(404);
    die("404 - Data tidak ditemukan.");
}

// Memastikan data tersedia
if (!mhs_cari($id)) {
    http_response_code(404);
    die("404 - Data tidak ditemukan.");
}

// Menghapus data
mhs_hapus($id);

header('Location: index.php');
exit;

?>
