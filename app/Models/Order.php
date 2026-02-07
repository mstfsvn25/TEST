<?php

class Order
{
    public static function create(array $data): int
    {
        $stmt = DB::pdo()->prepare('INSERT INTO orders (order_number, customer_id, status, subtotal, tax_total, shipping_total, grand_total, currency, notes) VALUES (:order_number, :customer_id, :status, :subtotal, :tax_total, :shipping_total, :grand_total, :currency, :notes)');
        $stmt->execute($data);
        return (int) DB::pdo()->lastInsertId();
    }

    public static function find(int $id): ?array
    {
        $stmt = DB::pdo()->prepare('SELECT * FROM orders WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $order = $stmt->fetch();
        return $order ?: null;
    }

    public static function updateStatus(int $id, string $status): void
    {
        $stmt = DB::pdo()->prepare('UPDATE orders SET status = :status WHERE id = :id');
        $stmt->execute(['status' => $status, 'id' => $id]);
    }
}
