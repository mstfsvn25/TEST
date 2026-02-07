<?php

class AdminDashboardController extends Controller
{
    public function index(): void
    {
        AuthMiddleware::handle();
        $orderCount = DB::pdo()->query('SELECT COUNT(*) FROM orders')->fetchColumn();
        $productCount = DB::pdo()->query('SELECT COUNT(*) FROM products')->fetchColumn();
        $this->view('admin/dashboard', compact('orderCount', 'productCount'));
    }
}
