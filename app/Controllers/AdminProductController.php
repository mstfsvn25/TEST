<?php

class AdminProductController extends Controller
{
    public function index(): void
    {
        AuthMiddleware::handle();
        $products = Product::all();
        $this->view('admin/products/index', compact('products'));
    }

    public function createForm(): void
    {
        AuthMiddleware::handle();
        $categories = Category::all();
        $this->view('admin/products/form', ['categories' => $categories, 'product' => null]);
    }

    public function create(): void
    {
        AuthMiddleware::handle();
        CsrfMiddleware::handle();
        $data = $this->payload();
        Product::create($data);
        $this->audit('product_create', 'products', null);
        Helpers::redirect('/admin/products');
    }

    public function editForm(array $params): void
    {
        AuthMiddleware::handle();
        $product = Product::find((int) $params['id']);
        $categories = Category::all();
        $this->view('admin/products/form', compact('product', 'categories'));
    }

    public function update(array $params): void
    {
        AuthMiddleware::handle();
        CsrfMiddleware::handle();
        $data = $this->payload();
        Product::update((int) $params['id'], $data);
        $this->audit('product_update', 'products', (int) $params['id']);
        Helpers::redirect('/admin/products');
    }

    private function payload(): array
    {
        return [
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'name' => $_POST['name'] ?? '',
            'slug' => Helpers::slug($_POST['name'] ?? ''),
            'description' => $_POST['description'] ?? '',
            'price' => (float) ($_POST['price'] ?? 0),
            'tax_rate' => (float) ($_POST['tax_rate'] ?? 20),
            'stock' => (int) ($_POST['stock'] ?? 0),
            'low_stock_threshold' => (int) ($_POST['low_stock_threshold'] ?? 5),
            'status' => $_POST['status'] ?? 'active',
        ];
    }

    private function audit(string $action, string $entity, ?int $entityId): void
    {
        $user = Auth::user();
        $stmt = DB::pdo()->prepare('INSERT INTO audit_logs (user_id, action, entity, entity_id, ip, created_at) VALUES (:user_id, :action, :entity, :entity_id, :ip, NOW())');
        $stmt->execute([
            'user_id' => $user['id'] ?? null,
            'action' => $action,
            'entity' => $entity,
            'entity_id' => $entityId,
            'ip' => $_SERVER['REMOTE_ADDR'] ?? 'cli',
        ]);
    }
}
