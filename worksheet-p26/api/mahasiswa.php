<?php

// Memuat helper API dan repository
require_once __DIR__ . '/../api_helpers.php';
require_once __DIR__ . '/../mahasiswa_repo.php';

// Menentukan metode HTTP
$method = $_SERVER['REQUEST_METHOD'];

// Memeriksa token pengguna
$peran = peran_dari_token();

// Hanya admin yang boleh mengubah data
if ($method !== 'GET' && $peran !== 'admin') {
    kirim_json([
        'status' => 'error',
        'message' => 'Akses ditolak. Hanya admin yang diizinkan.'
    ], 403);
}

switch ($method) {

    // =========================
    // GET: Mengambil data
    // =========================
    case 'GET':

        if (isset($_GET['id'])) {

            $id = $_GET['id'];

            if (!is_string($id) || !ctype_digit($id)) {
                kirim_json([
                    'status' => 'error',
                    'message' => 'ID harus berupa angka.'
                ], 400);
            }

            $mahasiswa = mhs_cari((int) $id);

            if ($mahasiswa === null) {
                kirim_json([
                    'status' => 'error',
                    'message' => 'Data mahasiswa tidak ditemukan.'
                ], 404);
            }

            kirim_json([
                'status' => 'success',
                'data' => $mahasiswa
            ], 200);
        }

        kirim_json([
            'status' => 'success',
            'data' => mhs_semua()
        ], 200);

        break;

    // =========================
    // POST: Menambahkan data
    // =========================
    case 'POST':

        $data = isian_mhs();

        $id = mhs_tambah($data);

        kirim_json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil ditambahkan.',
            'id' => $id,
            'data' => mhs_cari((int) $id)
        ], 201);

        break;

    // =========================
    // PUT: Mengubah data
    // =========================
    case 'PUT':

        // ID wajib disertakan
        if (!isset($_GET['id'])) {
            kirim_json([
                'status' => 'error',
                'message' => 'ID wajib disertakan.'
            ], 400);
        }

        $id = $_GET['id'];

        if (!is_string($id) || !ctype_digit($id)) {
            kirim_json([
                'status' => 'error',
                'message' => 'ID harus berupa angka.'
            ], 400);
        }

        $id = (int) $id;

        // Periksa apakah data tersedia
        $mahasiswa = mhs_cari($id);

        if ($mahasiswa === null) {
            kirim_json([
                'status' => 'error',
                'message' => 'Data mahasiswa tidak ditemukan.'
            ], 404);
        }

        // Baca dan validasi data baru
        $data = isian_mhs();

        // Simpan perubahan
        mhs_ubah($id, $data);

        kirim_json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil diubah.',
            'data' => mhs_cari($id)
        ], 200);

        break;

    // =========================
    // DELETE: Menghapus data
    // =========================
    case 'DELETE':

        // ID wajib disertakan
        if (!isset($_GET['id'])) {
            kirim_json([
                'status' => 'error',
                'message' => 'ID wajib disertakan.'
            ], 400);
        }

        $id = $_GET['id'];

        if (!is_string($id) || !ctype_digit($id)) {
            kirim_json([
                'status' => 'error',
                'message' => 'ID harus berupa angka.'
            ], 400);
        }

        $id = (int) $id;

        // Periksa apakah data tersedia
        $mahasiswa = mhs_cari($id);

        if ($mahasiswa === null) {
            kirim_json([
                'status' => 'error',
                'message' => 'Data mahasiswa tidak ditemukan.'
            ], 404);
        }

        // Hapus data
        mhs_hapus($id);

        kirim_json([
            'status' => 'success',
            'message' => 'Data mahasiswa berhasil dihapus.',
            'data' => $mahasiswa
        ], 200);

        break;

    // =========================
    // Metode tidak didukung
    // =========================
    default:

        kirim_json([
            'status' => 'error',
            'message' => 'Metode tidak diizinkan.'
        ], 405);

        break;
}
