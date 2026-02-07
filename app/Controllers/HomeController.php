<?php

class HomeController extends Controller
{
    public function index(): void
    {
        $categories = Category::all();
        $featured = Product::featured();
        $this->view('site/home', compact('categories', 'featured'));
    }
}
