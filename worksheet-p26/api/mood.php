<?php

require_once __DIR__ . '/../api_helpers.php';
require_once __DIR__ . '/../mood_repo.php';

$method = $_SERVER['REQUEST_METHOD'];

// Periksa token pengguna
$peran = peran_dari_token();

// Hanya admin yang boleh mengubah data
if ($method !== 'GET' && $peran !== 'admin') {
    kirim_json([
        'status' => 'error',
        'message' => 'Akses ditolak. Hanya admin yang diizinkan.'
    ], 403);
}

switch ($method) {

    case 'GET':

        // Ambil satu data mood berdasarkan ID
        if (isset($_GET['id'])) {
            $id = $_GET['id'];

            if (!ctype_digit($id)) {
                kirim_json([
                    'status' => 'error',
                    'message' => 'ID harus berupa angka.'
                ], 400);
            }

            $mood = mood_cari((int) $id);

            if ($mood === null) {
                kirim_json([
                    'status' => 'error',
                    'message' => 'Data mood tidak ditemukan.'
                ], 404);
            }

            kirim_json([
                'status' => 'success',
                'data' => $mood
            ]);
        }

        // Ambil seluruh data mood
        kirim_json([
            'status' => 'success',
            'data' => mood_semua()
        ]);

        break;

    case 'POST':

        // Validasi data yang dikirim
        $data = isian_mood();

        // Simpan data mood
        $id = mood_tambah($data);

        kirim_json([
            'status' => 'success',
            'message' => 'Data mood berhasil ditambahkan.',
            'id' => $id,
            'data' => mood_cari((int) $id)
        ], 201);

        break;

    default:

        kirim_json([
            'status' => 'error',
            'message' => 'Method tidak diizinkan.'
        ], 405);
}
