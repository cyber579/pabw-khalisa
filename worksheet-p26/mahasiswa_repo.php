<?php

require_once __DIR__ . '/db.php';

// Mengambil seluruh data mahasiswa
function mhs_semua(): array {

    global $pdo;

    $sql = "SELECT * FROM mahasiswa ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}

// Mencari mahasiswa berdasarkan ID
function mhs_cari(int $id): ?array {

    global $pdo;

    $sql = "SELECT * FROM mahasiswa WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);

    $data = $stmt->fetch();

    return $data ?: null;
}

// Menambahkan mahasiswa
function mhs_tambah(array $data): string {

    global $pdo;

    $sql = "INSERT INTO mahasiswa (nama, nim, email)
            VALUES (:nama, :nim, :email)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nama' => $data['nama'],
        ':nim' => $data['nim'],
        ':email' => $data['email']
    ]);

    return $pdo->lastInsertId();
}

// Mengubah data mahasiswa
function mhs_ubah(int $id, array $data): bool {

    global $pdo;

    $sql = "UPDATE mahasiswa
            SET nama = :nama,
                nim = :nim,
                email = :email
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':nama' => $data['nama'],
        ':nim' => $data['nim'],
        ':email' => $data['email'],
        ':id' => $id
    ]);
}

// Menghapus mahasiswa
function mhs_hapus(int $id): bool {

    global $pdo;

    $sql = "DELETE FROM mahasiswa WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':id' => $id
    ]);
}

?>
