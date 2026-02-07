<?php
header('Content-Type: application/xml; charset=utf-8');
$base = ($_SERVER['REQUEST_SCHEME'] ?? 'http') . '://' . $_SERVER['HTTP_HOST'];
$categories = Category::all();
$products = DB::pdo()->query('SELECT slug, category_id FROM products')->fetchAll();
$catMap = [];
foreach ($categories as $cat) {
    $catMap[$cat['id']] = $cat['slug'];
}

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url><loc><?= $base ?>/</loc></url>
  <?php foreach ($categories as $category): ?>
    <url><loc><?= $base ?>/<?= Helpers::sanitize($category['slug']) ?></loc></url>
  <?php endforeach; ?>
  <?php foreach ($products as $product): ?>
    <?php if (!isset($catMap[$product['category_id']])) continue; ?>
    <url><loc><?= $base ?>/<?= Helpers::sanitize($catMap[$product['category_id']]) ?>/<?= Helpers::sanitize($product['slug']) ?></loc></url>
  <?php endforeach; ?>
</urlset>
