<?php
$content = __FILE__;
include __DIR__ . '/../layout.php';
?>
<h1>Siparişler</h1>
<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Sipariş No</th>
      <th>Durum</th>
      <th>Tutar</th>
      <th>İşlem</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($orders as $order): ?>
      <tr>
        <td><?= (int) $order['id'] ?></td>
        <td><?= Helpers::sanitize($order['order_number']) ?></td>
        <td><?= Helpers::sanitize($order['status']) ?></td>
        <td><?= Helpers::money((float) $order['grand_total']) ?></td>
        <td>
          <form method="post" action="/admin/orders/<?= (int) $order['id'] ?>" class="d-flex gap-2">
            <input type="hidden" name="_csrf" value="<?= Csrf::token() ?>">
            <select class="form-select" name="status">
              <?php foreach (['Beklemede','Ödeme Alındı','Hazırlanıyor','Kargoda','Tamamlandı','İptal','İade'] as $status): ?>
                <option value="<?= $status ?>" <?= $order['status'] === $status ? 'selected' : '' ?>><?= $status ?></option>
              <?php endforeach; ?>
            </select>
            <input class="form-control" name="tracking_no" placeholder="Takip No">
            <button class="btn btn-sm btn-outline-primary">Güncelle</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
