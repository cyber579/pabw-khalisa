<?php

require_once __DIR__ . '/config.php';

$dsn = "mysql:host={$config['DB_HOST']};"
     . "port={$config['DB_PORT']};"
     . "dbname={$config['DB_NAME']};"
     . "charset=utf8mb4";

$pdo = new PDO(
    $dsn,
    $config['DB_USER'],
    $config['DB_PASS'],
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);
