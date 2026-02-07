<?php

class AdminSettingsController extends Controller
{
    public function index(): void
    {
        AuthMiddleware::handle();
        $settings = DB::pdo()->query('SELECT * FROM settings')->fetchAll();
        $this->view('admin/settings', compact('settings'));
    }

    public function save(): void
    {
        AuthMiddleware::handle();
        CsrfMiddleware::handle();
        $pairs = [
            'tax_rate' => $_POST['tax_rate'] ?? '20',
            'currency' => $_POST['currency'] ?? 'TRY',
            'prices_include_tax' => $_POST['prices_include_tax'] ?? '0',
            'site_name' => $_POST['site_name'] ?? 'GMStores',
            'paytr_merchant_id' => $_POST['paytr_merchant_id'] ?? '',
            'paytr_merchant_key' => $_POST['paytr_merchant_key'] ?? '',
            'paytr_merchant_salt' => $_POST['paytr_merchant_salt'] ?? '',
            'paytr_test_mode' => $_POST['paytr_test_mode'] ?? '1',
            'shipping_flat' => $_POST['shipping_flat'] ?? '0',
            'shipping_free_over' => $_POST['shipping_free_over'] ?? '0',
        ];
        foreach ($pairs as $key => $value) {
            Settings::set($key, (string) $value);
        }
        Helpers::redirect('/admin/settings');
    }
}
