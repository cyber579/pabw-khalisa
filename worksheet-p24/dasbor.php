<?php

require_once __DIR__ . "/auth.php";

// Memastikan pengguna sudah login
require_login();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

    <h2>Dashboard</h2>

    <p>
        Selamat datang,
        <strong><?= e($_SESSION["user"]); ?></strong>!
    </p>

    <p>Anda berhasil login ke sistem.</p>

    <form method="post" action="logout.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()); ?>"
        >

        <button type="submit">Logout</button>

    </form>

</body>
</html>
