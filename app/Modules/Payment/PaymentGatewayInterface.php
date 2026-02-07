<?php

interface PaymentGatewayInterface
{
    public function createPayment(array $order): array;
    public function handleCallback(array $request): void;
    public function verifySignature(array $data, string $hash): bool;
}
