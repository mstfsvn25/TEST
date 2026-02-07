<?php

class PaytrController extends Controller
{
    public function start(): void
    {
        $orderId = (int) ($_GET['order'] ?? 0);
        $order = Order::find($orderId);
        if (!$order) {
            http_response_code(404);
            echo 'Sipariş bulunamadı';
            return;
        }
        $gateway = new PayTRGateway();
        $payment = $gateway->createPayment($order);
        $this->view('site/paytr', ['payment' => $payment]);
    }

    public function callback(): void
    {
        $gateway = new PayTRGateway();
        $gateway->handleCallback($_POST);
        echo 'OK';
    }
}
