<?php

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

// Mengirim respons JSON
function kirim_json($data, int $status = 200): void {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode(
        $data,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );

    exit;
}

// Membaca JSON dari request body
function baca_json(): array {
    $input = file_get_contents('php://input');

    $data = json_decode($input, true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
        kirim_json([
            'status' => 'error',
            'message' => 'JSON tidak valid.'
        ], 400);
    }

    return $data;
}

// Menangani exception agar respons tetap berupa JSON
set_exception_handler(function (Throwable $e) {

    error_log($e->getMessage());

    kirim_json([
        'status' => 'error',
        'message' => 'Terjadi kesalahan pada server.'
    ], 500);

});

// Membaca dan memvalidasi input mahasiswa
function isian_mhs(): array {

    $data = baca_json();

    $errors = validasi_mhs($data);

    // Jika validasi gagal
    if (!empty($errors)) {
        kirim_json([
            'status' => 'error',
            'message' => 'Validasi gagal.',
            'rinci' => $errors
        ], 422);
    }

    return [
        'nama' => trim($data['nama']),
        'nim' => trim($data['nim']),
        'email' => trim($data['email'])
    ];
}

function isian_mood(): array {
    $data = baca_json();
    $errors = [];

    $mood_name = trim($data['mood_name'] ?? '');
    $mood_emoji = trim($data['mood_emoji'] ?? '');
    $description = trim($data['description'] ?? '');

    if ($mood_name === '') {
        $errors['mood_name'] = 'Nama mood wajib diisi.';
    } elseif (strlen($mood_name) > 50) {
        $errors['mood_name'] = 'Nama mood maksimal 50 karakter.';
    }

    if ($mood_emoji === '') {
        $errors['mood_emoji'] = 'Emoji wajib diisi.';
    } elseif (strlen($mood_emoji) > 20) {
        $errors['mood_emoji'] = 'Emoji maksimal 20 karakter.';
    }

    if (!empty($errors)) {
        kirim_json([
            'status' => 'error',
            'message' => 'Validasi gagal.',
            'rinci' => $errors
        ], 422);
    }

    return [
        'mood_name' => $mood_name,
        'mood_emoji' => $mood_emoji,
        'description' => $description
    ];
}


// Memeriksa token dan menentukan peran pengguna
function peran_dari_token(): string {

    global $config;

    // Mengambil Authorization header
    $authorization = $_SERVER['HTTP_AUTHORIZATION'] ?? '';

    // Alternatif mengambil header
    if ($authorization === '' && function_exists('getallheaders')) {
        foreach (getallheaders() as $key => $value) {
            if (strcasecmp($key, 'Authorization') === 0) {
                $authorization = $value;
                break;
            }
        }
    }

    // Token tidak ada
    if ($authorization === '') {
        kirim_json([
            'status' => 'error',
            'message' => 'Token tidak ada.'
        ], 401);
    }

    // Memeriksa format Bearer
    if (!preg_match('/^Bearer\s+(.+)$/i', trim($authorization), $match)) {
        kirim_json([
            'status' => 'error',
            'message' => 'Token tidak valid.'
        ], 401);
    }

    $token = trim($match[1]);

    // Token admin
    if (
        !empty($config['API_TOKEN_ADMIN']) &&
        hash_equals($config['API_TOKEN_ADMIN'], $token)
    ) {
        return 'admin';
    }

    // Token baca
    if (
        !empty($config['API_TOKEN_BACA']) &&
        hash_equals($config['API_TOKEN_BACA'], $token)
    ) {
        return 'baca';
    }

    // Token salah
    kirim_json([
        'status' => 'error',
        'message' => 'Token tidak valid.'
    ], 401);
}

?>
