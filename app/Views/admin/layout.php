<?php
?><!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GMStores Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
  <aside class="bg-dark text-white p-3" style="width: 220px; min-height: 100vh;">
    <h5>GMStores</h5>
    <ul class="nav flex-column">
      <li class="nav-item"><a class="nav-link text-white" href="/admin">Dashboard</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="/admin/products">Ürünler</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="/admin/categories">Kategoriler</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="/admin/orders">Siparişler</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="/admin/settings">Ayarlar</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="/admin/logout">Çıkış</a></li>
    </ul>
  </aside>
  <main class="flex-grow-1">
    <nav class="navbar navbar-light bg-light px-3">
      <span class="navbar-text">Yönetim Paneli</span>
    </nav>
    <div class="p-4">
      <?php include $content; ?>
    </div>
  </main>
</div>
</body>
</html>
