<?php
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/mood_repo.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('405 - Method tidak diizinkan.');
}

if (!csrf_valid($_POST['csrf_token'] ?? '')) {
    http_response_code(403);
    die('403 - CSRF Token tidak valid.');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    die('400 - ID mood tidak valid.');
}

$mood = mood_cari($id);

if (!$mood) {
    http_response_code(404);
    die('404 - Data mood tidak ditemukan.');
}

mood_hapus($id);

header('Location: mood_index.php');
exit;
?>
