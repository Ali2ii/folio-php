<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Setting;
use App\Core\Security;
use App\Traits\SecureFileUpload; // استفاده از سیستم آپلود امن

class AdminSettingController
{
    use SecureFileUpload; // فعال‌سازی قابلیت آپلود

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
            $_SESSION['flash_error'] = 'Security Token Error.';
            header('Location: /admin/settings');
            exit;
        }

        $model = new Setting();
        $currentSettings = $model->getAll();
        $dataToUpdate = [];

        // 1. لیست فیلدهای متنی مجاز
        $textFields = [
            'hero_name', 'hero_title', 'hero_bio', 
            'email', 'social_github', 'social_linkedin', 
            'location', 'resume_link', 
            'google_verification', 'site_name' // فیلدهای جدید
        ];

        foreach ($textFields as $key) {
            if (isset($_POST[$key])) {
                $dataToUpdate[$key] = trim($_POST[$key]);
            }
        }

        // 2. مدیریت آپلود Favicon
        if (!empty($_FILES['favicon']['name'])) {
            $upload = $this->uploadImage($_FILES['favicon']);
            if ($upload['success']) {
                // حذف فایل قبلی
                if (!empty($currentSettings['favicon']) && file_exists(__DIR__ . '/../../public' . $currentSettings['favicon'])) {
                    @unlink(__DIR__ . '/../../public' . $currentSettings['favicon']);
                }
                $dataToUpdate['favicon'] = $upload['path'];
            } else {
                $_SESSION['flash_error'] = 'Favicon Error: ' . $upload['message'];
            }
        }

        // 3. مدیریت آپلود تصویر سئو (Default OG Image)
        if (!empty($_FILES['default_og_image']['name'])) {
            $upload = $this->uploadImage($_FILES['default_og_image']);
            if ($upload['success']) {
                if (!empty($currentSettings['default_og_image']) && file_exists(__DIR__ . '/../../public' . $currentSettings['default_og_image'])) {
                    @unlink(__DIR__ . '/../../public' . $currentSettings['default_og_image']);
                }
                $dataToUpdate['default_og_image'] = $upload['path'];
            } else {
                $_SESSION['flash_error'] = 'SEO Image Error: ' . $upload['message'];
            }
        }

        // ذخیره تغییرات
        if (!empty($dataToUpdate)) {
            $model->updateBatch($dataToUpdate);
            $_SESSION['flash_success'] = 'Settings updated successfully.';
        }

        header('Location: /admin/settings');
        exit;
    }
}