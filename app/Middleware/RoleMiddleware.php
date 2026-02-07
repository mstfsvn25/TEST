<?php

class RoleMiddleware
{
    public static function handle(string $permission): void
    {
        $user = Auth::user();
        if (!$user || !RBAC::hasPermission((int) $user['role_id'], $permission)) {
            http_response_code(403);
            echo 'Yetkisiz işlem';
            exit;
        }
    }
}
