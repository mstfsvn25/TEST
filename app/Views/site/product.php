<?php
$content = __FILE__;
include __DIR__ . '/layout.php';
?>
<h1><?= Helpers::sanitize($product['name']) ?></h1>
<p><?= Helpers::sanitize($product['description']) ?></p>
<p class="fs-4"><?= Helpers::money((float) $product['price']) ?></p>
<form method="post" action="/cart/add">
  <input type="hidden" name="_csrf" value="<?= Csrf::token() ?>">
  <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
  <div class="mb-3">
    <label class="form-label">Adet</label>
    <input type="number" name="qty" value="1" class="form-control" min="1">
  </div>
  <button class="btn btn-primary" type="submit">Sepete Ekle</button>
</form>
