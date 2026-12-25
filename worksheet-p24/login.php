<?php

require_once __DIR__ . "/auth.php";

$users = require __DIR__ . "/users.php";

$error = "";
$username = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $token = $_POST["csrf_token"] ?? "";

    // Memeriksa token CSRF
    if (!is_string($token) || !csrf_valid($token)) {
        http_response_code(403);
        exit("403 Forbidden: Token CSRF tidak valid.");
    }

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Memeriksa username dan password
    if (
        isset($users[$username]) &&
        password_verify($password, $users[$username])
    ) {

        // Memperbarui ID session
        session_regenerate_id(true);

        // Menyimpan identitas pengguna
        $_SESSION["user"] = $username;

        // Mengalihkan ke dashboard
        header("Location: dasbor.php");
        exit;

    } else {

        $error = "Username atau password salah.";

    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

    <h2>Login Pengguna</h2>

    <?php if ($error !== ""): ?>
        <p style="color: red;">
            <?= e($error); ?>
        </p>
    <?php endif; ?>

    <form method="post" action="">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(csrf_token()); ?>"
        >

        <label>Username:</label><br>
        <input
            type="text"
            name="username"
            value="<?= e($username); ?>"
            required
        >

        <br><br>

        <label>Password:</label><br>
        <input
            type="password"
            name="password"
            required
        >

        <br><br>

        <button type="submit">Login</button>

    </form>

</body>
</html>
