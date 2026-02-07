<?php
$content = __FILE__;
include __DIR__ . '/layout.php';
?>
<h1><?= Helpers::sanitize($category['name']) ?></h1>
<div class="row">
  <?php foreach ($products as $product): ?>
    <div class="col-md-3 mb-3">
      <div class="card h-100">
        <div class="card-body">
          <h6 class="card-title"><?= Helpers::sanitize($product['name']) ?></h6>
          <p><?= Helpers::money((float) $product['price']) ?></p>
          <a href="/<?= Helpers::sanitize($category['slug']) ?>/<?= Helpers::sanitize($product['slug']) ?>" class="btn btn-outline-secondary">Detay</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
