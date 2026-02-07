<?php

class Helpers
{
    public static function slug(string $text): string
    {
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^\pL\pN]+/u', '-', $text);
        return trim($text, '-');
    }

    public static function money(float $amount): string
    {
        return number_format($amount, 2, ',', '.') . ' TL';
    }

    public static function sanitize(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }

    public static function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    public static function setting(string $key, $default = null)
    {
        $stmt = DB::pdo()->prepare('SELECT value FROM settings WHERE `key` = :key LIMIT 1');
        $stmt->execute(['key' => $key]);
        $value = $stmt->fetchColumn();
        return $value !== false ? $value : $default;
    }
}
