<?php

class Coupon
{
    public static function findByCode(string $code): ?array
    {
        $stmt = DB::pdo()->prepare('SELECT * FROM coupons WHERE code = :code AND active = 1 LIMIT 1');
        $stmt->execute(['code' => $code]);
        $coupon = $stmt->fetch();
        return $coupon ?: null;
    }
}
