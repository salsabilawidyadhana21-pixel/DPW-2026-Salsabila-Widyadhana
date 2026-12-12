<?php
require_once __DIR__ . '/includes/koneksi.php';

try {
    $stmt = $pdo->query("SELECT 1");
    http_response_code(200);
    echo "DB OK";
} catch (Throwable $e) {
    http_response_code(500);
    echo "DB ERROR";
}