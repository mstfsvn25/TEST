<?php
$content = __FILE__;
include __DIR__ . '/layout.php';
?>
<h1>PayTR Ödeme</h1>
<p>Ödeme ekranına yönlendiriliyorsunuz.</p>
<div class="alert alert-info">
  <p>Token: <?= Helpers::sanitize($payment['token']) ?></p>
  <a class="btn btn-primary" href="<?= Helpers::sanitize($payment['iframe_url']) ?>">PayTR Ödeme</a>
</div>
