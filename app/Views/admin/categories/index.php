<?php
$content = __FILE__;
include __DIR__ . '/../layout.php';
?>
<h1>Kategoriler</h1>
<form method="post" action="/admin/categories" class="mb-3">
  <input type="hidden" name="_csrf" value="<?= Csrf::token() ?>">
  <div class="row">
    <div class="col-md-6">
      <input class="form-control" name="name" placeholder="Kategori adı" required>
    </div>
    <div class="col-md-4">
      <select class="form-select" name="parent_id">
        <option value="">Üst kategori</option>
        <?php foreach ($categories as $category): ?>
          <option value="<?= (int) $category['id'] ?>"><?= Helpers::sanitize($category['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2">
      <button class="btn btn-primary w-100">Ekle</button>
    </div>
  </div>
</form>
<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Ad</th>
      <th>Slug</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($categories as $category): ?>
      <tr>
        <td><?= (int) $category['id'] ?></td>
        <td><?= Helpers::sanitize($category['name']) ?></td>
        <td><?= Helpers::sanitize($category['slug']) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
