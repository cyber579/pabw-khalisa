<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/mood_repo.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    die('400 - ID mood tidak valid.');
}

$mood = mood_cari($id);

if (!$mood) {
    http_response_code(404);
    die('404 - Data mood tidak ditemukan.');
}

$errors = [];
$mood_name = $mood['mood_name'];
$mood_emoji = $mood['mood_emoji'];
$description = $mood['description'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid($_POST['csrf_token'] ?? '')) {
        http_response_code(403);
        die('403 - CSRF Token tidak valid.');
    }

    $mood_name = trim($_POST['mood_name'] ?? '');
    $mood_emoji = trim($_POST['mood_emoji'] ?? '');
    $description = trim($_POST['description'] ?? '');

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

    if (empty($errors)) {
        mood_ubah($id, [
            'mood_name' => $mood_name,
            'mood_emoji' => $mood_emoji,
            'description' => $description
        ]);

        header('Location: mood_index.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mood</title>
</head>
<body>
    <h1>Edit Data Mood</h1>

    <form method="POST">
        <input type="hidden" name="csrf_token"
               value="<?= e(csrf_token()) ?>">

        <p>
            <label>Nama Mood:</label><br>
            <input type="text" name="mood_name"
                   value="<?= e($mood_name) ?>">
            <?php if (isset($errors['mood_name'])): ?>
                <br><?= e($errors['mood_name']) ?>
            <?php endif; ?>
        </p>

        <p>
            <label>Emoji:</label><br>
            <input type="text" name="mood_emoji"
                   value="<?= e($mood_emoji) ?>">
            <?php if (isset($errors['mood_emoji'])): ?>
                <br><?= e($errors['mood_emoji']) ?>
            <?php endif; ?>
        </p>

        <p>
            <label>Deskripsi:</label><br>
            <textarea name="description"><?= e($description) ?></textarea>
        </p>

        <button type="submit">Simpan Perubahan</button>
        <a href="mood_index.php">Kembali</a>
    </form>
</body>
</html>
