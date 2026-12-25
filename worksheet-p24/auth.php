<?php

require_once __DIR__ . "/helpers.php";

// Memulai session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Membuat CSRF Token
function csrf_token(): string {

    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

// Memeriksa CSRF Token
function csrf_valid(string $token): bool {

    return isset($_SESSION["csrf_token"])
        && hash_equals($_SESSION["csrf_token"], $token);
}

// Memastikan pengguna sudah login
function require_login(): void {

    if (empty($_SESSION["user"])) {
        header("Location: login.php");
        exit;
    }
}

?>
