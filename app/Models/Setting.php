<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Setting
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // دریافت تمام تنظیمات به صورت آرایه (Key => Value)
    public function getAll(): array
    {
        try {
            // تلاش برای خواندن اطلاعات
            $stmt = $this->db->query("SELECT setting_key, setting_value FROM settings");
            $result = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
            return $result ?: [];
        } catch (\Exception $e) {
            // >>> نکته مهم: <<<
            // اگر جدول وجود نداشت (ارور 1146)، به جای متوقف کردن سایت،
            // یک آرایه خالی برمی‌گردانیم تا صفحه ادمین باز شود و بتوانید Sync کنید.
            return [];
        }
    }

    // ذخیره یا آپدیت تنظیمات
    public function updateBatch(array $data): void
    {
        // اینجا هم try-catch می‌گذاریم که اگر جدول نبود ارور ندهد (هرچند تا آن موقع سینک کرده‌اید)
        try {
            $stmt = $this->db->prepare("
                INSERT INTO settings (setting_key, setting_value) 
                VALUES (:key, :value) 
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
            ");

            foreach ($data as $key => $value) {
                // تبدیل آرایه به جیسون برای ذخیره‌سازی (مثلاً tech_icon_map)
                if (is_array($value)) {
                    $value = json_encode($value);
                }
                
                $stmt->execute([
                    ':key' => $key,
                    ':value' => $value
                ]);
            }
        } catch (\Exception $e) {
            // اگر جدول نبود، فعلاً کاری نکن (چون کاربر باید اول Sync را بزند)
        }
    }
}