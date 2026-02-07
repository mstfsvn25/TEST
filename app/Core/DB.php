<?php

class DB
{
    private static ?PDO $instance = null;

    public static function init(array $config): void
    {
        if (self::$instance) {
            return;
        }
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $config['db_host'], $config['db_name']);
        self::$instance = new PDO($dsn, $config['db_user'], $config['db_pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    public static function pdo(): PDO
    {
        if (!self::$instance) {
            throw new RuntimeException('DB not initialized');
        }
        return self::$instance;
    }
}
