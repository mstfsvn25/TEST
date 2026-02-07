<?php
require dirname(__DIR__, 2) . '/storage/config.php';
require dirname(__DIR__, 2) . '/app/Core/DB.php';
require dirname(__DIR__, 2) . '/app/Core/Helpers.php';
require dirname(__DIR__, 2) . '/app/Models/Category.php';
require dirname(__DIR__, 2) . '/app/Models/Product.php';

$config = require dirname(__DIR__, 2) . '/storage/config.php';
DB::init($config);

$categories = ['Kolye', 'Küpe', 'Şahmeran', 'Bileklik'];
foreach ($categories as $name) {
    $slug = Helpers::slug($name);
    $stmt = DB::pdo()->prepare('INSERT INTO categories (name, slug) VALUES (:name, :slug)');
    $stmt->execute(['name' => $name, 'slug' => $slug]);
}

$categoryMap = DB::pdo()->query('SELECT id, slug FROM categories')->fetchAll();
$categoryId = $categoryMap[0]['id'] ?? 1;

$products = [
    ['İnci Detaylı Kolye', 'Zarif inci detaylı kolye.', 499.90],
    ['Gümüş Halka Küpe', 'Günlük kullanım için minimal halka küpe.', 299.90],
    ['Zincir Şahmeran', 'Modern zincir şahmeran modeli.', 399.90],
    ['Charm Bileklik', 'Kişiselleştirilebilir charm bileklik.', 349.90],
    ['Taşlı Kolye', 'Parlak taşlı özel kolye.', 549.90],
];

$stmt = DB::pdo()->prepare('INSERT INTO products (category_id, name, slug, description, price, tax_rate, stock, low_stock_threshold, status) VALUES (:category_id, :name, :slug, :description, :price, 20, 10, 5, "active")');
foreach ($products as $product) {
    $stmt->execute([
        'category_id' => $categoryId,
        'name' => $product[0],
        'slug' => Helpers::slug($product[0]),
        'description' => $product[1],
        'price' => $product[2],
    ]);
}

echo "Seed tamamlandı.\n";
