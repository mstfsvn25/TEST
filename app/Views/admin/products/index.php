<?php
$content = __FILE__;
include __DIR__ . '/../layout.php';
?>
<h1>Ürünler</h1>
<a class="btn btn-primary mb-3" href="/admin/products/create">Yeni Ürün</a>
<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Ad</th>
      <th>Fiyat</th>
      <th>Stok</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($products as $product): ?>
      <tr>
        <td><?= (int) $product['id'] ?></td>
        <td><?= Helpers::sanitize($product['name']) ?></td>
        <td><?= Helpers::money((float) $product['price']) ?></td>
        <td><?= (int) $product['stock'] ?></td>
        <td><a class="btn btn-sm btn-outline-secondary" href="/admin/products/edit/<?= (int) $product['id'] ?>">Düzenle</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
