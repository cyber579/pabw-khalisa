<?php

require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/mahasiswa_repo.php';

$mahasiswa = mhs_semua();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
</head>
<body>

    <h1>Daftar Mahasiswa</h1>

    <a href="tambah.php">+ Tambah Mahasiswa</a>

    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Email</th>
                <th>Tanggal Registrasi</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

            <?php if (empty($mahasiswa)): ?>

                <tr>
                    <td colspan="6">Belum ada data mahasiswa.</td>
                </tr>

            <?php else: ?>

                <?php foreach ($mahasiswa as $mhs): ?>

                    <tr>
                        <td><?= e((string) $mhs['id']) ?></td>
                        <td><?= e($mhs['nama']) ?></td>
                        <td><?= e($mhs['nim']) ?></td>
                        <td><?= e($mhs['email']) ?></td>
                        <td><?= e($mhs['reg_date']) ?></td>

                        <td>
                            <a href="edit.php?id=<?= e((string) $mhs['id']) ?>">
                                Edit
                            </a>

                            <form method="POST" action="hapus.php"
                                  style="display:inline;">

                                <input type="hidden" name="csrf_token"
                                       value="<?= e(csrf_token()) ?>">

                                <input type="hidden" name="id"
                                       value="<?= e((string) $mhs['id']) ?>">

                                <button type="submit"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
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
