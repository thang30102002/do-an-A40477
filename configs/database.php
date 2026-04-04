<?php

/**
 * Ưu tiên biến môi trường (Docker Compose / Apache PassEnv).
 * Mặc định host = 127.0.0.1 (TCP) thay vì localhost để tránh lỗi socket trên Linux/macOS.
 */
function db_env(string $key, string $default): string
{
    $v = getenv($key);
    if ($v !== false) {
        return (string) $v;
    }
    if (array_key_exists($key, $_SERVER) && $_SERVER[$key] !== null && $_SERVER[$key] !== '') {
        return (string) $_SERVER[$key];
    }
    return $default;
}

return [
    'host' => db_env('DB_HOST', '127.0.0.1'),
    'dbname' => db_env('DB_NAME', 'hotel_booking'),
    'user' => db_env('DB_USER', 'root'),
    'pass' => db_env('DB_PASSWORD', ''),
];
