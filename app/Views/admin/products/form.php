<?php
$content = __FILE__;
include __DIR__ . '/../layout.php';
?>
<h1><?= $product ? 'Ürün Düzenle' : 'Yeni Ürün' ?></h1>
<form method="post" action="<?= $product ? '/admin/products/edit/' . (int) $product['id'] : '/admin/products/create' ?>">
  <input type="hidden" name="_csrf" value="<?= Csrf::token() ?>">
  <div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="category_id" class="form-select" required>
      <?php foreach ($categories as $category): ?>
        <option value="<?= (int) $category['id'] ?>" <?= $product && $product['category_id'] == $category['id'] ? 'selected' : '' ?>>
          <?= Helpers::sanitize($category['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Ürün Adı</label>
    <input class="form-control" name="name" value="<?= Helpers::sanitize($product['name'] ?? '') ?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Açıklama</label>
    <textarea class="form-control" name="description"><?= Helpers::sanitize($product['description'] ?? '') ?></textarea>
  </div>
  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">Fiyat</label>
      <input class="form-control" name="price" value="<?= Helpers::sanitize($product['price'] ?? '0') ?>" required>
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">KDV Oranı</label>
      <input class="form-control" name="tax_rate" value="<?= Helpers::sanitize($product['tax_rate'] ?? '20') ?>">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Stok</label>
      <input class="form-control" name="stock" value="<?= Helpers::sanitize($product['stock'] ?? '0') ?>">
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Düşük Stok Eşiği</label>
    <input class="form-control" name="low_stock_threshold" value="<?= Helpers::sanitize($product['low_stock_threshold'] ?? '5') ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Durum</label>
    <select class="form-select" name="status">
      <option value="active" <?= ($product['status'] ?? '') === 'active' ? 'selected' : '' ?>>Aktif</option>
      <option value="inactive" <?= ($product['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Pasif</option>
    </select>
  </div>
  <button class="btn btn-success" type="submit">Kaydet</button>
</form>
