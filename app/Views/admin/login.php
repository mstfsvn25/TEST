<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Giriş</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-4">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title mb-3">Admin Giriş</h5>
          <?php if (!empty($error)): ?>
            <div class="alert alert-danger"><?= Helpers::sanitize($error) ?></div>
          <?php endif; ?>
          <form method="post" action="/admin/login">
            <input type="hidden" name="_csrf" value="<?= Csrf::token() ?>">
            <div class="mb-3">
              <label class="form-label">E-posta</label>
              <input class="form-control" type="email" name="email" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Şifre</label>
              <input class="form-control" type="password" name="password" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Giriş Yap</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
