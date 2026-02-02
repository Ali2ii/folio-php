<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Setting;
use App\Core\Security;
use App\Traits\SecureFileUpload;

require_once __DIR__ . '/../Traits/SecureFileUpload.php';

class AdminSettingController
{
    use SecureFileUpload;

    public function index(): void
    {
        $model = new Setting();
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update($model);
            return;
        }

        $settings = $model->getAll();
        $csrf = Security::generateCsrfToken();
        
        $title = 'Settings';
        $content = __DIR__ . '/../Views/admin/settings.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }

    private function update(Setting $model): void
    {
        $csrf = $_POST['csrf'] ?? '';
        if (!Security::validateCsrfToken($csrf)) {
            $_SESSION['flash_error'] = 'Invalid Security Token';
            header('Location: /admin/settings');
            exit;
        }

        // 1. جمع‌آوری داده‌های متنی
        $data = [
            'hero_name' => $_POST['hero_name'] ?? '',
            'hero_title' => $_POST['hero_title'] ?? '',
            'hero_bio' => $_POST['hero_bio'] ?? '',
            'hero_status' => $_POST['hero_status'] ?? '',
            'home_tech_stack' => $_POST['home_tech_stack'] ?? '',
            'stats_number' => $_POST['stats_number'] ?? '',
            'stats_title' => $_POST['stats_title'] ?? '',
            'stats_desc' => $_POST['stats_desc'] ?? '',
            'email' => $_POST['email'] ?? '',
            'location' => $_POST['location'] ?? '',
            'resume_link' => $_POST['resume_link'] ?? '',
            'social_github' => $_POST['social_github'] ?? '',
            'social_linkedin' => $_POST['social_linkedin'] ?? '',
            'site_name' => $_POST['site_name'] ?? '',
            'google_verification' => $_POST['google_verification'] ?? '',
        ];

        // پردازش آیکون‌ها
        $iconKeys = $_POST['icon_keys'] ?? [];
        $iconValues = $_POST['icon_values'] ?? [];
        $iconMap = [];
        for ($i = 0; $i < count($iconKeys); $i++) {
            $key = trim($iconKeys[$i]);
            $val = trim($iconValues[$i]);
            if (!empty($key)) {
                $iconMap[$key] = $val;
            }
        }
        $data['tech_icon_map'] = json_encode($iconMap);

        // پردازش وضعیت‌های سفارشی
        if (!empty($_POST['new_custom_status'])) {
            $currentSettings = $model->getAll();
            $existingCustoms = json_decode($currentSettings['custom_statuses'] ?? '[]', true);
            if (!is_array($existingCustoms)) $existingCustoms = [];
            
            $newStatus = [
                'text' => strtoupper(trim($_POST['new_custom_status'])),
                'color' => $_POST['new_custom_color'] ?? 'purple'
            ];
            
            // جلوگیری از تکراری بودن
            $exists = false;
            foreach ($existingCustoms as $c) {
                $cText = is_array($c) ? $c['text'] : $c;
                if ($cText === $newStatus['text']) $exists = true;
            }
            
            if (!$exists) {
                $existingCustoms[] = $newStatus;
                $data['custom_statuses'] = json_encode($existingCustoms);
                $data['hero_status'] = $newStatus['text'];
            }
        }

        // 2. پردازش آپلود فایل (با نمایش خطا)
        $files = ['hero_bg_image', 'favicon', 'default_og_image'];
        $uploadErrors = [];

        foreach ($files as $field) {
            if (!empty($_FILES[$field]['name'])) {
                $upload = $this->uploadImage($_FILES[$field]);
                if ($upload['success']) {
                    $data[$field] = $upload['path'];
                } else {
                    $uploadErrors[] = "Upload failed for $field: " . $upload['message'];
                }
            }
        }

        // اگر خطای آپلود داشتیم، متوقف شو و ارور بده
        if (!empty($uploadErrors)) {
            $_SESSION['flash_error'] = implode('<br>', $uploadErrors);
            header('Location: /admin/settings');
            exit;
        }

        // 3. ذخیره در دیتابیس
        try {
            if ($model->update($data)) {
                $_SESSION['flash_success'] = 'Settings updated successfully.';
            } else {
                $_SESSION['flash_error'] = 'Database update failed (No changes made or unknown error).';
            }
        } catch (\Exception $e) {
            $_SESSION['flash_error'] = 'Database Error: ' . $e->getMessage();
        }

        header('Location: /admin/settings');
        exit;
    }
}