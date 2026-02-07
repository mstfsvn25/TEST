<?php

class AdminOrderController extends Controller
{
    public function index(): void
    {
        AuthMiddleware::handle();
        $orders = DB::pdo()->query('SELECT * FROM orders ORDER BY id DESC')->fetchAll();
        $this->view('admin/orders/index', compact('orders'));
    }

    public function updateStatus(array $params): void
    {
        AuthMiddleware::handle();
        CsrfMiddleware::handle();
        $status = $_POST['status'] ?? 'Beklemede';
        Order::updateStatus((int) $params['id'], $status);
        $tracking = $_POST['tracking_no'] ?? null;
        if ($tracking) {
            $stmt = DB::pdo()->prepare('INSERT INTO shipments (order_id, carrier, tracking_no, shipping_method, shipping_price) VALUES (:order_id, :carrier, :tracking_no, :shipping_method, :shipping_price)');
            $stmt->execute([
                'order_id' => (int) $params['id'],
                'carrier' => 'aras',
                'tracking_no' => $tracking,
                'shipping_method' => 'Aras Kargo',
                'shipping_price' => 0,
            ]);
        }
        Helpers::redirect('/admin/orders');
    }
}
