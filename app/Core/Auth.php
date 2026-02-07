<?php

class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['admin_user'] ?? null;
    }

    public static function check(): bool
    {
        return isset($_SESSION['admin_user']);
    }

    public static function attempt(string $email, string $password): bool
    {
        $stmt = DB::pdo()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }
        $_SESSION['admin_user'] = $user;
        return true;
    }

    public static function logout(): void
    {
        unset($_SESSION['admin_user']);
    }
}
