<?php
$content = __FILE__;
include __DIR__ . '/layout.php';
?>
<h1>Sepet</h1>
<?php if (!$cart): ?>
  <p>Sepetiniz boş.</p>
<?php else: ?>
  <table class="table">
    <thead>
      <tr>
        <th>Ürün</th>
        <th>Adet</th>
        <th>Fiyat</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($cart as $item): ?>
        <tr>
          <td><?= Helpers::sanitize($item['name']) ?></td>
          <td><?= (int) $item['qty'] ?></td>
          <td><?= Helpers::money((float) $item['price']) ?></td>
          <td><a class="btn btn-sm btn-outline-danger" href="/cart/remove/<?= (int) $item['id'] ?>">Sil</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <a href="/checkout" class="btn btn-primary">Ödeme</a>
<?php endif; ?>
