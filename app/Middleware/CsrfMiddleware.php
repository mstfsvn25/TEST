<?php

class CsrfMiddleware
{
    public static function handle(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = $_POST['_csrf'] ?? null;
            if (!Csrf::validate($token)) {
                http_response_code(403);
                echo 'Geçersiz CSRF token';
                exit;
            }
        }
    }
}
