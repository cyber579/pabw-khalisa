<?php

require_once __DIR__ . "/auth.php";

// Logout hanya boleh melalui POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("405 Method Not Allowed");
}

// Memeriksa CSRF Token
$token = $_POST["csrf_token"] ?? "";

if (!is_string($token) || !csrf_valid($token)) {
    http_response_code(403);
    exit("403 Forbidden: Token CSRF tidak valid.");
}

// Menghapus seluruh data session
session_unset();
session_destroy();

// Kembali ke halaman login
header("Location: login.php");
exit;

?>
