<?php

class Database
{
    private static ?PDO $pdo = null;

    /**
     * Đóng kết nối hiện tại. Lần gọi conn() tiếp theo sẽ tạo PDO mới (đọc lại configs/database.php).
     */
    public static function disconnect(): void
    {
        self::$pdo = null;
    }

    /**
     * @param bool $reconnect true: bỏ kết nối cũ và kết nối lại (sau đổi config, lỗi "gone away", v.v.)
     */
    public static function conn(bool $reconnect = false): PDO
    {
        if ($reconnect) {
            self::disconnect();
        }
        if (self::$pdo !== null) {
            return self::$pdo;
        }
        self::$pdo = self::createPdo();
        return self::$pdo;
    }

    private static function createPdo(): PDO
    {
        $path = _DIR_ROOT . '/configs/database.php';
        if (!is_readable($path)) {
            throw new RuntimeException('Thiếu configs/database.php — hãy copy từ configs/database.example.php');
        }
        $c = require $path;
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8mb4',
            $c['host'],
            $c['dbname']
        );
        return new PDO($dsn, $c['user'], $c['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
}
