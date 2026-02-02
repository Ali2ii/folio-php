<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Setting;
use App\Core\Security;
use App\Traits\SecureFileUpload;

class AdminSettingController
{
    use SecureFileUpload;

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

        // 1. فیلدهای متنی
        $textFields = [
            'hero_name', 'hero_title', 'hero_bio', 
            'email', 'social_github', 'social_linkedin', 
            'location', 'resume_link', 
            'google_verification', 'site_name',
            'home_tech_stack', 
            'stats_number', 'stats_title', 'stats_desc'
        ];

        foreach ($textFields as $key) {
            if (isset($_POST[$key])) {
                $dataToUpdate[$key] = trim($_POST[$key]);
            }
        }

        // 2. مدیریت وضعیت کاری (رنگی)
        $defaults = ['AVAILABLE FOR WORK', 'BUSY / DO NOT DISTURB', 'OPEN TO OFFERS', 'ON VACATION'];
        $selectedStatus = trim($_POST['hero_status'] ?? 'AVAILABLE FOR WORK');
        $newCustomStatus = trim($_POST['new_custom_status'] ?? '');
        $newCustomColor = $_POST['new_custom_color'] ?? 'purple';

        if (!empty($newCustomStatus)) {
            $selectedStatus = $newCustomStatus;
            $savedCustoms = json_decode($currentSettings['custom_statuses'] ?? '[]', true);
            if (!is_array($savedCustoms)) $savedCustoms = [];

            $exists = false;
            foreach ($savedCustoms as $item) {
                $text = is_array($item) ? ($item['text'] ?? '') : $item;
                if ($text === $newCustomStatus) { $exists = true; break; }
            }

            if (!$exists && !in_array($newCustomStatus, $defaults)) {
                $savedCustoms[] = ['text' => $newCustomStatus, 'color' => $newCustomColor];
                $dataToUpdate['custom_statuses'] = json_encode($savedCustoms);
            }
        }
        $dataToUpdate['hero_status'] = $selectedStatus;

        // >>> 3. مدیریت آیکون‌های تکنولوژی (بخش جدید) <<<
        $iconKeys = $_POST['icon_keys'] ?? [];
        $iconValues = $_POST['icon_values'] ?? [];
        $iconMap = [];
        
        // ترکیب کلیدها و مقادیر در یک آرایه
        for ($i = 0; $i < count($iconKeys); $i++) {
            $key = trim($iconKeys[$i]);
            $val = trim($iconValues[$i]);
            if (!empty($key) && !empty($val)) {
                $iconMap[$key] = $val;
            }
        }
        // ذخیره به صورت JSON
        $dataToUpdate['tech_icon_map'] = json_encode($iconMap);


        // 4. آپلود فایل‌ها
        $files = ['favicon', 'default_og_image', 'hero_bg_image'];
        foreach ($files as $fileKey) {
            if (!empty($_FILES[$fileKey]['name'])) {
                $upload = $this->uploadImage($_FILES[$fileKey]);
                if ($upload['success']) {
                    $dataToUpdate[$fileKey] = $upload['path'];
                }
            }
        }

        if (!empty($dataToUpdate)) {
            $model->updateBatch($dataToUpdate);
            $_SESSION['flash_success'] = 'Settings updated successfully.';
        }

        header('Location: /admin/settings');
        exit;
    }
}