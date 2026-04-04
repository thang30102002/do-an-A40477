<?php
/**
 * Copy thành database.php hoặc dùng biến môi trường (Docker: xem DOCKER.md).
 *
 * Biến môi trường: DB_HOST, DB_NAME, DB_USER, DB_PASSWORD
 * Mặc định không Docker: host 127.0.0.1 (tránh lỗi socket với "localhost" trên Linux).
 */
return [
    'host' => '127.0.0.1',
    'dbname' => 'hotel_booking',
    'user' => 'root',
    'pass' => '',
];
