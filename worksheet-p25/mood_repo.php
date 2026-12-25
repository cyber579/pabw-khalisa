<?php

require_once __DIR__ . '/db.php';

// Mengambil seluruh data mood
function mood_semua(): array {

    global $pdo;

    $sql = "SELECT * FROM mood ORDER BY mood_id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}

// Mencari mood berdasarkan ID
function mood_cari(int $id): ?array {

    global $pdo;

    $sql = "SELECT * FROM mood WHERE mood_id = :id";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':id' => $id
    ]);

    $data = $stmt->fetch();

    return $data ?: null;
}

// Menambahkan mood
function mood_tambah(array $data): string {

    global $pdo;

    $sql = "INSERT INTO mood (mood_name, mood_emoji, description)
            VALUES (:mood_name, :mood_emoji, :description)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':mood_name' => $data['mood_name'],
        ':mood_emoji' => $data['mood_emoji'],
        ':description' => $data['description']
    ]);

    return $pdo->lastInsertId();
}

// Mengubah mood
function mood_ubah(int $id, array $data): bool {

    global $pdo;

    $sql = "UPDATE mood
            SET mood_name = :mood_name,
                mood_emoji = :mood_emoji,
                description = :description
            WHERE mood_id = :id";

    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':mood_name' => $data['mood_name'],
        ':mood_emoji' => $data['mood_emoji'],
        ':description' => $data['description'],
        ':id' => $id
    ]);
}

// Menghapus mood
function mood_hapus(int $id): bool {

    global $pdo;

    $sql = "DELETE FROM mood WHERE mood_id = :id";
    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':id' => $id
    ]);
}

?>
