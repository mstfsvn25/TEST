<?php

class CheckoutController extends Controller
{
    public function index(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        $this->view('site/checkout', compact('cart'));
    }

    public function placeOrder(): void
    {
        CsrfMiddleware::handle();
        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) {
            $this->redirect('/cart');
        }

        $customerId = Customer::create([
            'first_name' => $_POST['first_name'] ?? '',
            'last_name' => $_POST['last_name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'phone' => $_POST['phone'] ?? '',
        ]);

        $taxRate = (float) Helpers::setting('tax_rate', 20);
        $taxIncluded = Helpers::setting('prices_include_tax', '0') === '1';
        $subtotal = 0.0;
        $taxTotal = 0.0;
        foreach ($cart as $item) {
            $line = $item['price'] * $item['qty'];
            if ($taxIncluded) {
                $lineTax = $line - ($line / (1 + $taxRate / 100));
                $lineNet = $line - $lineTax;
            } else {
                $lineNet = $line;
                $lineTax = $lineNet * ($taxRate / 100);
            }
            $subtotal += $lineNet;
            $taxTotal += $lineTax;
        }
        $shippingTotal = (float) Helpers::setting('shipping_flat', 0);
        if ($subtotal >= (float) Helpers::setting('shipping_free_over', 0) && Helpers::setting('shipping_free_over', 0) > 0) {
            $shippingTotal = 0.0;
        }
        $grandTotal = $subtotal + $taxTotal + $shippingTotal;

        $orderNumber = $this->generateOrderNumber();
        $orderId = Order::create([
            'order_number' => $orderNumber,
            'customer_id' => $customerId,
            'status' => 'Beklemede',
            'subtotal' => $subtotal,
            'tax_total' => $taxTotal,
            'shipping_total' => $shippingTotal,
            'grand_total' => $grandTotal,
            'currency' => Helpers::setting('currency', 'TRY'),
            'notes' => $_POST['notes'] ?? '',
        ]);

        $stmt = DB::pdo()->prepare('INSERT INTO order_items (order_id, product_id, variant_id, name_snapshot, sku_snapshot, qty, unit_price, tax_rate, line_total) VALUES (:order_id, :product_id, :variant_id, :name_snapshot, :sku_snapshot, :qty, :unit_price, :tax_rate, :line_total)');
        foreach ($cart as $item) {
            $lineTotal = $item['price'] * $item['qty'];
            $stmt->execute([
                'order_id' => $orderId,
                'product_id' => $item['id'],
                'variant_id' => null,
                'name_snapshot' => $item['name'],
                'sku_snapshot' => null,
                'qty' => $item['qty'],
                'unit_price' => $item['price'],
                'tax_rate' => $item['tax_rate'],
                'line_total' => $lineTotal,
            ]);
        }

        $_SESSION['cart'] = [];
        $this->redirect('/payment/paytr/start?order=' . $orderId);
    }

    private function generateOrderNumber(): string
    {
        $year = date('Y');
        $stmt = DB::pdo()->prepare('SELECT order_number FROM orders WHERE order_number LIKE :prefix ORDER BY id DESC LIMIT 1');
        $stmt->execute(['prefix' => 'GM-' . $year . '-%']);
        $last = $stmt->fetchColumn();
        $seq = 1;
        if ($last) {
            $parts = explode('-', $last);
            $seq = (int) end($parts) + 1;
        }
        return sprintf('GM-%s-%06d', $year, $seq);
    }
}
