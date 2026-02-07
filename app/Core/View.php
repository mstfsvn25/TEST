<?php

class View
{
    public static function render(string $path, array $data = []): void
    {
        extract($data);
        $base = dirname(__DIR__) . '/Views/';
        $file = $base . $path . '.php';
        if (!file_exists($file)) {
            http_response_code(404);
            echo 'View bulunamadı';
            return;
        }
        include $file;
    }
}
