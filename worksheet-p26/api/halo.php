<?php

header('Content-Type: application/json; charset=utf-8');

echo json_encode([
    'status' => 'success',
    'message' => 'Halo! REST API P26 berhasil dijalankan.'
], JSON_PRETTY_PRINT);
