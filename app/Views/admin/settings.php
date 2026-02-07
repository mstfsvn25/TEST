<?php
$content = __FILE__;
include __DIR__ . '/layout.php';
$map = [];
foreach ($settings as $setting) {
    $map[$setting['key']] = $setting['value'];
}
?>
<h1>Ayarlar</h1>
<form method="post" action="/admin/settings">
  <input type="hidden" name="_csrf" value="<?= Csrf::token() ?>">
  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">KDV Oranı</label>
      <input class="form-control" name="tax_rate" value="<?= Helpers::sanitize($map['tax_rate'] ?? '20') ?>">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Para Birimi</label>
      <input class="form-control" name="currency" value="<?= Helpers::sanitize($map['currency'] ?? 'TRY') ?>">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Fiyatlar KDV Dahil mi?</label>
      <select class="form-select" name="prices_include_tax">
        <option value="0" <?= ($map['prices_include_tax'] ?? '0') === '0' ? 'selected' : '' ?>>Hariç</option>
        <option value="1" <?= ($map['prices_include_tax'] ?? '0') === '1' ? 'selected' : '' ?>>Dahil</option>
      </select>
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Site Adı</label>
    <input class="form-control" name="site_name" value="<?= Helpers::sanitize($map['site_name'] ?? 'GMStores') ?>">
  </div>
  <h5>PayTR</h5>
  <div class="row">
    <div class="col-md-4 mb-3">
      <label class="form-label">Merchant ID</label>
      <input class="form-control" name="paytr_merchant_id" value="<?= Helpers::sanitize($map['paytr_merchant_id'] ?? '') ?>">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Merchant Key</label>
      <input class="form-control" name="paytr_merchant_key" value="<?= Helpers::sanitize($map['paytr_merchant_key'] ?? '') ?>">
    </div>
    <div class="col-md-4 mb-3">
      <label class="form-label">Merchant Salt</label>
      <input class="form-control" name="paytr_merchant_salt" value="<?= Helpers::sanitize($map['paytr_merchant_salt'] ?? '') ?>">
    </div>
  </div>
  <div class="mb-3">
    <label class="form-label">Test Modu</label>
    <select class="form-select" name="paytr_test_mode">
      <option value="1" <?= ($map['paytr_test_mode'] ?? '1') === '1' ? 'selected' : '' ?>>Açık</option>
      <option value="0" <?= ($map['paytr_test_mode'] ?? '1') === '0' ? 'selected' : '' ?>>Kapalı</option>
    </select>
  </div>
  <h5>Kargo</h5>
  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Sabit Ücret</label>
      <input class="form-control" name="shipping_flat" value="<?= Helpers::sanitize($map['shipping_flat'] ?? '0') ?>">
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Ücretsiz Kargo Limiti</label>
      <input class="form-control" name="shipping_free_over" value="<?= Helpers::sanitize($map['shipping_free_over'] ?? '0') ?>">
    </div>
  </div>
  <button class="btn btn-success">Kaydet</button>
</form>
