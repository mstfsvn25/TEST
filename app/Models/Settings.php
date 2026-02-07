<?php

class Settings
{
    public static function set(string $key, string $value): void
    {
        $stmt = DB::pdo()->prepare('INSERT INTO settings (`key`, `value`) VALUES (:key, :value) ON DUPLICATE KEY UPDATE value = VALUES(value)');
        $stmt->execute(['key' => $key, 'value' => $value]);
    }
}
