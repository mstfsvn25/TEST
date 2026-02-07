<?php

class Product
{
    public static function featured(): array
    {
        $stmt = DB::pdo()->query('SELECT * FROM products WHERE status = "active" ORDER BY id DESC LIMIT 8');
        return $stmt->fetchAll();
    }

    public static function findBySlug(string $slug): ?array
    {
        $stmt = DB::pdo()->prepare('SELECT * FROM products WHERE slug = :slug LIMIT 1');
        $stmt->execute(['slug' => $slug]);
        $product = $stmt->fetch();
        return $product ?: null;
    }

    public static function byCategory(int $categoryId): array
    {
        $stmt = DB::pdo()->prepare('SELECT * FROM products WHERE category_id = :category_id AND status = "active"');
        $stmt->execute(['category_id' => $categoryId]);
        return $stmt->fetchAll();
    }

    public static function all(): array
    {
        return DB::pdo()->query('SELECT * FROM products ORDER BY id DESC')->fetchAll();
    }

    public static function create(array $data): int
    {
        $stmt = DB::pdo()->prepare('INSERT INTO products (category_id, name, slug, description, price, tax_rate, stock, low_stock_threshold, status) VALUES (:category_id, :name, :slug, :description, :price, :tax_rate, :stock, :low_stock_threshold, :status)');
        $stmt->execute([
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'price' => $data['price'],
            'tax_rate' => $data['tax_rate'],
            'stock' => $data['stock'],
            'low_stock_threshold' => $data['low_stock_threshold'],
            'status' => $data['status'],
        ]);
        return (int) DB::pdo()->lastInsertId();
    }

    public static function update(int $id, array $data): void
    {
        $stmt = DB::pdo()->prepare('UPDATE products SET category_id=:category_id, name=:name, slug=:slug, description=:description, price=:price, tax_rate=:tax_rate, stock=:stock, low_stock_threshold=:low_stock_threshold, status=:status WHERE id=:id');
        $stmt->execute([
            'id' => $id,
            'category_id' => $data['category_id'],
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'price' => $data['price'],
            'tax_rate' => $data['tax_rate'],
            'stock' => $data['stock'],
            'low_stock_threshold' => $data['low_stock_threshold'],
            'status' => $data['status'],
        ]);
    }

    public static function find(int $id): ?array
    {
        $stmt = DB::pdo()->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();
        return $product ?: null;
    }
}
