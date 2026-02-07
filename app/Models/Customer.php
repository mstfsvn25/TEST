<?php

class Customer
{
    public static function create(array $data): int
    {
        $stmt = DB::pdo()->prepare('INSERT INTO customers (first_name, last_name, email, phone) VALUES (:first_name, :last_name, :email, :phone)');
        $stmt->execute($data);
        return (int) DB::pdo()->lastInsertId();
    }
}
