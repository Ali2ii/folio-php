<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Setting;
use App\Core\Security;
use App\Core\App;

class AdminSettingController
{
    public function index(): void
    {
        $model = new Setting();
        $settings = $model->getAll();

        $title = 'Site Settings';
        $content = __DIR__ . '/../Views/admin/settings.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }

    public function update(): void
    {
        $csrf = $_POST['csrf'] ?? '';
        if (!Security::validateCsrfToken($csrf)) {
            $_SESSION['flash_error'] = 'CSRF Error.';
            header('Location: /admin/settings');
            exit;
        }

        // لیست فیلدهای مجاز
        $allowedKeys = [
            'hero_name', 'hero_title', 'hero_bio', 
            'email', 'social_github', 'social_linkedin', 
            'location', 'resume_link'
        ];

        $dataToUpdate = [];
        foreach ($allowedKeys as $key) {
            if (isset($_POST[$key])) {
                $dataToUpdate[$key] = trim($_POST[$key]);
            }
        }

        $model = new Setting();
        $model->updateBatch($dataToUpdate);

        $_SESSION['flash_success'] = 'Settings updated successfully.';
        header('Location: /admin/settings');
        exit;
    }
}