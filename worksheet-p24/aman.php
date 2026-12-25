<?php
require_once "helpers.php";

$q = $_GET["q"] ?? "";
$pw = $_GET["pw"] ?? "";

// Mengamankan output dari XSS
echo "<p>Hasil pencarian: " . e($q) . "</p>";

// Menggunakan password_hash
$hash = password_hash($pw, PASSWORD_DEFAULT);

echo "<p>Hash kata sandi: " . e($hash) . "</p>";

// Memeriksa password
echo "<p>Password Verify: ";

var_dump(password_verify($pw, $hash));

echo "</p>";
?>
