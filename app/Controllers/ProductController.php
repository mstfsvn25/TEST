<?php

class ProductController extends Controller
{
    public function category(array $params): void
    {
        $category = Category::findBySlug($params['category']);
        if (!$category) {
            http_response_code(404);
            echo 'Kategori bulunamadı';
            return;
        }
        $products = Product::byCategory((int) $category['id']);
        $this->view('site/category', compact('category', 'products'));
    }

    public function detail(array $params): void
    {
        $category = Category::findBySlug($params['category']);
        $product = Product::findBySlug($params['product']);
        if (!$category || !$product) {
            http_response_code(404);
            echo 'Ürün bulunamadı';
            return;
        }
        $this->view('site/product', compact('category', 'product'));
    }
}
