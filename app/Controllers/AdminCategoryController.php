<?php

class AdminCategoryController extends Controller
{
    public function index(): void
    {
        AuthMiddleware::handle();
        $categories = Category::all();
        $this->view('admin/categories/index', compact('categories'));
    }

    public function create(): void
    {
        AuthMiddleware::handle();
        CsrfMiddleware::handle();
        Category::create([
            'name' => $_POST['name'] ?? '',
            'slug' => Helpers::slug($_POST['name'] ?? ''),
            'parent_id' => $_POST['parent_id'] ?: null,
        ]);
        Helpers::redirect('/admin/categories');
    }
}
