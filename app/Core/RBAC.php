<?php

class RBAC
{
    public static function hasPermission(int $roleId, string $permission): bool
    {
        $stmt = DB::pdo()->prepare('SELECT 1 FROM role_permissions WHERE role_id = :role_id AND permission = :permission');
        $stmt->execute(['role_id' => $roleId, 'permission' => $permission]);
        return (bool) $stmt->fetchColumn();
    }
}
