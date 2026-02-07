<?php

class PayTRGateway implements PaymentGatewayInterface
{
    public function createPayment(array $order): array
    {
        $merchantId = Helpers::setting('paytr_merchant_id', '');
        $merchantKey = Helpers::setting('paytr_merchant_key', '');
        $merchantSalt = Helpers::setting('paytr_merchant_salt', '');
        $testMode = Helpers::setting('paytr_test_mode', '1');

        $userIp = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $merchantOid = $order['order_number'];
        $email = 'musteri@example.com';
        $paymentAmount = (int) round($order['grand_total'] * 100);
        $userBasket = base64_encode(json_encode([
            ['Sipariş ' . $merchantOid, $order['grand_total'], 1],
        ]));

        $hashStr = $merchantId . $userIp . $merchantOid . $email . $paymentAmount . $userBasket . '1' . '0' . 'TRY' . $testMode;
        $paytrToken = base64_encode(hash_hmac('sha256', $hashStr . $merchantSalt, $merchantKey, true));

        $stmt = DB::pdo()->prepare('INSERT INTO payment_transactions (order_id, gateway, token, status, raw_callback, created_at) VALUES (:order_id, :gateway, :token, :status, :raw_callback, NOW())');
        $stmt->execute([
            'order_id' => $order['id'],
            'gateway' => 'paytr',
            'token' => $paytrToken,
            'status' => 'initiated',
            'raw_callback' => null,
        ]);

        return [
            'token' => $paytrToken,
            'iframe_url' => 'https://www.paytr.com/odeme/guvenli/' . $paytrToken,
            'merchant_id' => $merchantId,
            'test_mode' => $testMode,
        ];
    }

    public function handleCallback(array $request): void
    {
        $hash = $request['hash'] ?? '';
        if (!$this->verifySignature($request, $hash)) {
            http_response_code(400);
            exit('PAYTR notification failed');
        }

        $merchantOid = $request['merchant_oid'] ?? '';
        $status = $request['status'] ?? 'failed';
        $order = $this->findOrderByNumber($merchantOid);
        if (!$order) {
            http_response_code(404);
            exit('order not found');
        }

        $stmt = DB::pdo()->prepare('UPDATE payment_transactions SET status=:status, raw_callback=:raw_callback WHERE order_id=:order_id AND gateway="paytr"');
        $stmt->execute([
            'status' => $status,
            'raw_callback' => json_encode($request),
            'order_id' => $order['id'],
        ]);

        if ($status === 'success') {
            Order::updateStatus((int) $order['id'], 'Ödeme Alındı');
            $this->decreaseStock((int) $order['id']);
        }
    }

    public function verifySignature(array $data, string $hash): bool
    {
        $merchantKey = Helpers::setting('paytr_merchant_key', '');
        $merchantSalt = Helpers::setting('paytr_merchant_salt', '');
        $hashStr = ($data['merchant_oid'] ?? '') . $merchantSalt . ($data['status'] ?? '') . ($data['total_amount'] ?? '');
        $calculated = base64_encode(hash_hmac('sha256', $hashStr, $merchantKey, true));
        return hash_equals($calculated, $hash);
    }

    private function findOrderByNumber(string $orderNumber): ?array
    {
        $stmt = DB::pdo()->prepare('SELECT * FROM orders WHERE order_number = :order_number LIMIT 1');
        $stmt->execute(['order_number' => $orderNumber]);
        $order = $stmt->fetch();
        return $order ?: null;
    }

    private function decreaseStock(int $orderId): void
    {
        $stmt = DB::pdo()->prepare('SELECT product_id, qty FROM order_items WHERE order_id = :order_id');
        $stmt->execute(['order_id' => $orderId]);
        $items = $stmt->fetchAll();
        $update = DB::pdo()->prepare('UPDATE products SET stock = GREATEST(stock - :qty, 0) WHERE id = :id');
        foreach ($items as $item) {
            $update->execute([
                'qty' => $item['qty'],
                'id' => $item['product_id'],
            ]);
        }
    }
}
