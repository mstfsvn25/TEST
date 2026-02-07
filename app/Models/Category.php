<?php

class Category
{
    public static function all(): array
    {
        return DB::pdo()->query('SELECT * FROM categories ORDER BY name')->fetchAll();
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = DB::pdo()->prepare('SELECT * FROM categories WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $category = $stmt->fetch();
        return $category ?: null;
    }

    public static function create(array $data): int
    {
        $stmt = DB::pdo()->prepare('INSERT INTO categories (name, slug, parent_id) VALUES (:name, :slug, :parent_id)');
        $stmt->execute([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'parent_id' => $data['parent_id'] ?? null,
        ]);
        return (int) DB::pdo()->lastInsertId();
    }
}
