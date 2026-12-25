
<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/mood_repo.php';

// Mengambil seluruh data mood
$moods = mood_semua();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mood - Mindora</title>
</head>
<body>

    <h1>Data Mood Mindora</h1>

    <a href="mood_tambah.php">+ Tambah Mood</a>

    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Mood</th>
                <th>Emoji</th>
                <th>Deskripsi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php if (empty($moods)): ?>

                <tr>
                    <td colspan="5">Belum ada data mood.</td>
                </tr>

            <?php else: ?>

                <?php foreach ($moods as $mood): ?>

                    <tr>
                        <td><?= e((string) $mood['mood_id']) ?></td>
                        <td><?= e($mood['mood_name']) ?></td>
                        <td><?= e($mood['mood_emoji']) ?></td>
                        <td><?= e($mood['description'] ?? '') ?></td>

                        <td>
                            <a href="mood_edit.php?id=<?= e((string) $mood['mood_id']) ?>">
                                Edit
                            </a>

                            <form method="POST"
                                  action="mood_hapus.php"
                                  style="display:inline;">

                                <input type="hidden"
                                       name="csrf_token"
                                       value="<?= e(csrf_token()) ?>">

                                <input type="hidden"
                                       name="id"
                                       value="<?= e((string) $mood['mood_id']) ?>">

                                <button type="submit"
                                    onclick="return confirm('Yakin ingin menghapus mood ini?')">
                                    Hapus
                                </button>

                            </form>
                        </td>
                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>

    </table>

</body>
</html>
