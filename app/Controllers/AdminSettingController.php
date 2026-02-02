<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Setting;
use App\Core\Security;
use App\Traits\SecureFileUpload;

// لود دستی Trait برای اطمینان
require_once __DIR__ . '/../Traits/SecureFileUpload.php';

class AdminSettingController
{
    use SecureFileUpload;

    public function index(): void
    {
        $model = new Setting();
        
        // اگر متد POST بود، همین‌جا update را صدا می‌زنیم
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->update($model);
            return;
        }

        // نمایش صفحه
        $settings = $model->getAll();
        $csrf = Security::generateCsrfToken(); // حالا این متد وجود دارد
        
        $title = 'Settings';
        $content = __DIR__ . '/../Views/admin/settings.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }

    // این متد private است و نباید مستقیم از index.php صدا زده شود
    private function update(Setting $model): void
    {
        $csrf = $_POST['csrf'] ?? '';
        if (!Security::validateCsrfToken($csrf)) {
            $_SESSION['flash_error'] = 'Invalid Security Token';
            header('Location: /admin/settings');
            exit;
        }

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
            'tech_icon_map' => json_encode($iconMap),
        ];

        // مدیریت کاستوم استاتوس
        if (!empty($_POST['new_custom_status'])) {
            $existingCustoms = json_decode($model->getAll()['custom_statuses'] ?? '[]', true);
            if (!is_array($existingCustoms)) $existingCustoms = [];
            
            $newStatus = [
                'text' => strtoupper(trim($_POST['new_custom_status'])),
                'color' => $_POST['new_custom_color'] ?? 'purple'
            ];
            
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

        // آپلود عکس‌ها
        $files = ['hero_bg_image', 'favicon', 'default_og_image'];
        foreach ($files as $field) {
            if (!empty($_FILES[$field]['name'])) {
                // >>> اصلاح شد: حذف پارامتر دوم (مسیر) <<<
                $upload = $this->uploadImage($_FILES[$field]);
                if ($upload['success']) {
                    $data[$field] = $upload['path'];
                }
            }
        }

        $model->updateBatch($data);

        $_SESSION['flash_success'] = 'Settings updated successfully.';
        header('Location: /admin/settings');
        exit;
    }
}