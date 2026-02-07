<?php
$content = __FILE__;
include __DIR__ . '/layout.php';
?>
<h1>Ödeme</h1>
<form method="post" action="/checkout">
  <input type="hidden" name="_csrf" value="<?= Csrf::token() ?>">
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Ad</label>
      <input class="form-control" name="first_name" required>
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Soyad</label>
      <input class="form-control" name="last_name" required>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">E-posta</label>
    <input class="form-control" type="email" name="email" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Telefon</label>
    <input class="form-control" name="phone">
  </div>
  <div class="mb-3">
    <label class="form-label">Not</label>
    <textarea class="form-control" name="notes"></textarea>
  </div>
  <button class="btn btn-success" type="submit">Siparişi Oluştur</button>
</form>
