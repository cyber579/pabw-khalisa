<?php

// Mengamankan output HTML
function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, "UTF-8");
}

// Validasi data mahasiswa
function validasi_mhs(array $data): array {

    $errors = [];

    // Validasi nama
    if (empty(trim($data['nama'] ?? ''))) {
        $errors['nama'] = "Nama wajib diisi.";
    }

    // Validasi NIM harus 8 digit
    $nim = trim($data['nim'] ?? '');

    if (!preg_match('/^[0-9]{8}$/', $nim)) {
        $errors['nim'] = "NIM harus 8 digit.";
    }

    // Validasi email
    $email = trim($data['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Format email tidak valid.";
    }

    return $errors;
}

?>
