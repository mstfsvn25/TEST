<?php
session_start();

$lockFile = __DIR__ . '/LOCK';
if (file_exists($lockFile)) {
    echo 'Kurulum zaten tamamlandı.';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dbHost = $_POST['db_host'] ?? 'localhost';
    $dbName = $_POST['db_name'] ?? '';
    $dbUser = $_POST['db_user'] ?? '';
    $dbPass = $_POST['db_pass'] ?? '';
    $adminEmail = $_POST['admin_email'] ?? '';
    $adminPass = $_POST['admin_password'] ?? '';

    $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $dbHost, $dbName);
    $pdo = new PDO($dsn, $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $migration = file_get_contents(dirname(__DIR__) . '/app/Migrations/001_init.sql');
    $pdo->exec($migration);

    $pdo->prepare('INSERT INTO roles (name) VALUES ("admin")')->execute();
    $roleId = (int) $pdo->lastInsertId();
    $pdo->prepare('INSERT INTO users (role_id, email, password_hash) VALUES (:role_id, :email, :password_hash)')->execute([
        'role_id' => $roleId,
        'email' => $adminEmail,
        'password_hash' => password_hash($adminPass, PASSWORD_BCRYPT),
    ]);

    $settings = [
        'tax_rate' => '20',
        'currency' => 'TRY',
        'prices_include_tax' => '0',
        'site_name' => 'GMStores',
        'paytr_test_mode' => '1',
        'shipping_flat' => '0',
        'shipping_free_over' => '0',
    ];
    $stmt = $pdo->prepare('INSERT INTO settings (`key`, `value`) VALUES (:key, :value)');
    foreach ($settings as $key => $value) {
        $stmt->execute(['key' => $key, 'value' => $value]);
    }

    $config = "<?php\nreturn [\n    'db_host' => '" . addslashes($dbHost) . "',\n    'db_name' => '" . addslashes($dbName) . "',\n    'db_user' => '" . addslashes($dbUser) . "',\n    'db_pass' => '" . addslashes($dbPass) . "',\n];\n";
    file_put_contents(dirname(__DIR__) . '/storage/config.php', $config);
    file_put_contents($lockFile, 'locked');

    header('Location: /admin/login');
    exit;
}
?>
<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kurulum</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h1>GMStores Kurulum</h1>
  <form method="post">
    <div class="row">
      <div class="col-md-3 mb-3">
        <label class="form-label">DB Host</label>
        <input class="form-control" name="db_host" value="localhost" required>
      </div>
      <div class="col-md-3 mb-3">
        <label class="form-label">DB Name</label>
        <input class="form-control" name="db_name" required>
      </div>
      <div class="col-md-3 mb-3">
        <label class="form-label">DB User</label>
        <input class="form-control" name="db_user" required>
      </div>
      <div class="col-md-3 mb-3">
        <label class="form-label">DB Pass</label>
        <input class="form-control" name="db_pass" type="password">
      </div>
    </div>
    <h5>Admin Kullanıcı</h5>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">E-posta</label>
        <input class="form-control" type="email" name="admin_email" required>
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">Şifre</label>
        <input class="form-control" type="password" name="admin_password" required>
      </div>
    </div>
    <button class="btn btn-primary">Kurulumu Tamamla</button>
  </form>
</div>
</body>
</html>
