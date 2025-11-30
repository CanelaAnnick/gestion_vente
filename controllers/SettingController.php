<?php
require_once __DIR__ . '/../models/Setting.php';

class SettingController {
    public function index() {
        $settings = Setting::all();   // ← évite l’erreur Undefined variable
        $viewFile = __DIR__ . '/../views/settings.php';
        include __DIR__ . '/../views/layout.php';
    }

    public function update() {
        Setting::update('organization_name', $_POST['organization_name'] ?? 'SalesPro');
        Setting::update('email_config', $_POST['email_config'] ?? 'smtp@example.com');
        Setting::update('theme', $_POST['theme'] ?? 'clair');
        Setting::update('payment_methods', $_POST['payment_methods'] ?? ['cash','card','cheque']);

        header("Location: index.php?view=settings");
        exit;
    }
}
