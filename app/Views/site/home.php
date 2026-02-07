<?php
$content = __FILE__;
include __DIR__ . '/layout.php';
?>
<section>
  <h1 class="mb-3">Kadın Takı Vitrini</h1>
  <div class="row">
    <?php foreach ($categories as $category): ?>
      <div class="col-md-3 mb-3">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title"><?= Helpers::sanitize($category['name']) ?></h5>
            <a href="/<?= Helpers::sanitize($category['slug']) ?>" class="btn btn-outline-primary">Keşfet</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<section class="mt-4">
  <h2 class="mb-3">Öne Çıkan Ürünler</h2>
  <div class="row">
    <?php foreach ($featured as $product): ?>
      <div class="col-md-3 mb-3">
        <div class="card h-100">
          <div class="card-body">
            <h6 class="card-title"><?= Helpers::sanitize($product['name']) ?></h6>
            <p class="card-text"><?= Helpers::money((float) $product['price']) ?></p>
            <form method="post" action="/cart/add">
              <input type="hidden" name="_csrf" value="<?= Csrf::token() ?>">
              <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
              <button class="btn btn-primary" type="submit">Sepete Ekle</button>
            </form>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
