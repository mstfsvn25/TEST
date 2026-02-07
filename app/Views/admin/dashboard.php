<?php
$content = __FILE__;
include __DIR__ . '/layout.php';
?>
<h1>Dashboard</h1>
<div class="row">
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h6>Toplam Sipariş</h6>
        <p class="display-6"><?= (int) $orderCount ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h6>Toplam Ürün</h6>
        <p class="display-6"><?= (int) $productCount ?></p>
      </div>
    </div>
  </div>
</div>
