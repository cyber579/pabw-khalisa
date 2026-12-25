<?php
require_once "helpers.php";

$nama = "";
$email = "";
$pesan = "";

$error_nama = "";
$error_email = "";
$sukses = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $pesan = $_POST["pesan"] ?? "";

    // Validasi nama
    if ($nama === "") {
        $error_nama = "Nama tidak boleh kosong.";
    }

    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_email = "Format email tidak valid.";
    }

    // Jika tidak ada kesalahan
    if ($error_nama === "" && $error_email === "") {
        $sukses = "Data berhasil dikirim!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Kontak</title>
</head>
<body>

    <h2>Form Kontak</h2>

    <?php if ($sukses !== ""): ?>
        <p style="color: green;">
            <?= e($sukses); ?>
        </p>
    <?php endif; ?>

    <form method="post" action="">

        <label>Nama:</label><br>
        <input type="text" name="nama"
               value="<?= e($nama); ?>">

        <span style="color: red;">
            <?= e($error_nama); ?>
        </span>

        <br><br>

        <label>Email:</label><br>
        <input type="text" name="email"
               value="<?= e($email); ?>">

        <span style="color: red;">
            <?= e($error_email); ?>
        </span>

        <br><br>

        <label>Pesan:</label><br>
        <textarea name="pesan"><?= e($pesan); ?></textarea>

        <br><br>

        <button type="submit">Kirim</button>

    </form>

    <?php if ($sukses !== ""): ?>
        <h3>Data yang dikirim:</h3>
        <p>Nama: <?= e($nama); ?></p>
        <p>Email: <?= e($email); ?></p>
        <p>Pesan: <?= e($pesan); ?></p>
    <?php endif; ?>

</body>
</html>
