<?php

class CartController extends Controller
{
    public function index(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        $this->view('site/cart', compact('cart'));
    }

    public function add(array $params): void
    {
        CsrfMiddleware::handle();
        $productId = (int) ($_POST['product_id'] ?? 0);
        $qty = max(1, (int) ($_POST['qty'] ?? 1));
        $product = Product::find($productId);
        if (!$product) {
            $this->redirect('/cart');
        }
        $_SESSION['cart'][$productId] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => (float) $product['price'],
            'tax_rate' => (float) $product['tax_rate'],
            'qty' => $qty,
        ];
        $this->redirect('/cart');
    }

    public function remove(array $params): void
    {
        $id = (int) ($params['id'] ?? 0);
        unset($_SESSION['cart'][$id]);
        $this->redirect('/cart');
    }
}
