<?php
session_start();

$lockFile = dirname(__DIR__) . '/install/LOCK';
if (!file_exists($lockFile) && strpos($_SERVER['REQUEST_URI'], '/install') !== 0) {
    header('Location: /install');
    exit;
}

$configFile = dirname(__DIR__) . '/storage/config.php';
if (!file_exists($configFile)) {
    http_response_code(500);
    echo 'Konfigürasyon bulunamadı. Lütfen /install ile kurulum yapın.';
    exit;
}
$config = require $configFile;

spl_autoload_register(function ($class) {
    $paths = [
        dirname(__DIR__) . '/app/Core/',
        dirname(__DIR__) . '/app/Controllers/',
        dirname(__DIR__) . '/app/Models/',
        dirname(__DIR__) . '/app/Middleware/',
        dirname(__DIR__) . '/app/Modules/Payment/',
        dirname(__DIR__) . '/app/Modules/Shipping/',
    ];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

DB::init($config);

$router = new Router();

$router->add('GET', '/', [new HomeController(), 'index']);
$router->add('GET', '/cart', [new CartController(), 'index']);
$router->add('POST', '/cart/add', [new CartController(), 'add']);
$router->add('GET', '/cart/remove/{id}', [new CartController(), 'remove']);
$router->add('GET', '/checkout', [new CheckoutController(), 'index']);
$router->add('POST', '/checkout', [new CheckoutController(), 'placeOrder']);
$router->add('GET', '/account', [new AccountController(), 'index']);
$router->add('GET', '/payment/paytr/start', [new PaytrController(), 'start']);
$router->add('POST', '/payment/paytr/callback', [new PaytrController(), 'callback']);

$router->add('GET', '/admin/login', [new AdminAuthController(), 'loginForm']);
$router->add('POST', '/admin/login', [new AdminAuthController(), 'login']);
$router->add('GET', '/admin/logout', [new AdminAuthController(), 'logout']);
$router->add('GET', '/admin', [new AdminDashboardController(), 'index']);
$router->add('GET', '/admin/products', [new AdminProductController(), 'index']);
$router->add('GET', '/admin/products/create', [new AdminProductController(), 'createForm']);
$router->add('POST', '/admin/products/create', [new AdminProductController(), 'create']);
$router->add('GET', '/admin/products/edit/{id}', [new AdminProductController(), 'editForm']);
$router->add('POST', '/admin/products/edit/{id}', [new AdminProductController(), 'update']);
$router->add('GET', '/admin/categories', [new AdminCategoryController(), 'index']);
$router->add('POST', '/admin/categories', [new AdminCategoryController(), 'create']);
$router->add('GET', '/admin/orders', [new AdminOrderController(), 'index']);
$router->add('POST', '/admin/orders/{id}', [new AdminOrderController(), 'updateStatus']);
$router->add('GET', '/admin/settings', [new AdminSettingsController(), 'index']);
$router->add('POST', '/admin/settings', [new AdminSettingsController(), 'save']);

$router->add('GET', '/sitemap.xml', function () {
    include dirname(__DIR__) . '/public/sitemap.php';
});

$router->add('GET', '/{category}/{product}', [new ProductController(), 'detail']);
$router->add('GET', '/{category}', [new ProductController(), 'category']);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
