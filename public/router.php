<?php
// Dùng cho máy chủ PHP tích hợp (chỉ để phát triển):
//   php -S localhost:8000 -t public public/router.php
$p = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
if ($p !== '/' && is_file(__DIR__ . $p) && !str_ends_with($p, '.php')) {
    return false;
}
require __DIR__ . '/index.php';
