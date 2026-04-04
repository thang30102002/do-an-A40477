<?php
/**
 * Router cho PHP built-in server:
 *   php -S localhost:8000 router.php
 * Cho phép URL dạng /Hotel/search thay vì /index.php/Hotel/search
 */
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$path = __DIR__ . $uri;
if ($uri !== '/' && is_file($path)) {
    return false;
}
$_SERVER['PATH_INFO'] = ($uri === '' || $uri === '/') ? '/' : $uri;
require __DIR__ . '/index.php';
