<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/mahasiswa_repo.php';

// Mengambil ID dari URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(404);
    die("404 - Data tidak ditemukan.");
}

// Mencari data mahasiswa
$mahasiswa = mhs_cari($id);

if (!$mahasiswa) {
    http_response_code(404);
    die("404 - Data tidak ditemukan.");
}

$errors = [];

$nama = $mahasiswa['nama'];
$nim = $mahasiswa['nim'];
$email = $mahasiswa['email'];

// Proses ketika form dikirim
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Validasi CSRF
    if (!csrf_valid($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        die("403 - CSRF Token tidak valid.");
    }

    $data = [
        'nama' => trim($_POST['nama'] ?? ''),
        'nim' => trim($_POST['nim'] ?? ''),
        'email' => trim($_POST['email'] ?? '')
    ];

    $nama = $data['nama'];
    $nim = $data['nim'];
    $email = $data['email'];

    $errors = validasi_mhs($data);

    if (empty($errors)) {

        mhs_ubah($id, $data);

        header('Location: index.php');
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
</head>
<body>

    <h1>Edit Mahasiswa</h1>

    <form method="POST" action="">

        <input type="hidden" name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <p>
            <label>Nama:</label><br>
            <input type="text" name="nama"
                   value="<?= e($nama) ?>">
            <br>
            <small><?= e($errors['nama'] ?? '') ?></small>
        </p>

        <p>
            <label>NIM:</label><br>
            <input type="text" name="nim"
                   value="<?= e($nim) ?>">
            <br>
            <small><?= e($errors['nim'] ?? '') ?></small>
        </p>

        <p>
            <label>Email:</label><br>
            <input type="email" name="email"
                   value="<?= e($email) ?>">
            <br>
            <small><?= e($errors['email'] ?? '') ?></small>
        </p>

        <button type="submit">Simpan Perubahan</button>

        <a href="index.php">Kembali</a>

    </form>

</body>
</html>
