<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Analytics;

class AnalyticsController
{
    public function track(): void
    {
        // دریافت داده‌های JSON
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) return;

        $type = $input['type'] ?? 'view';
        $model = new Analytics();

        if ($type === 'view') {
            // ثبت بازدید اولیه
            $id = $model->logVisit([
                'uuid' => $input['uuid'] ?? 'guest',
                'url' => $input['url'] ?? '',
                'referrer' => $input['referrer'] ?? '',
                'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
                'device_type' => $this->detectDevice(),
            ]);
            
            // بازگرداندن ID رکورد به فرانت برای آپدیت‌های بعدی
            echo json_encode(['status' => 'ok', 'visit_id' => $id]);
        } 
        elseif ($type === 'heartbeat') {
            // آپدیت زمان
            $visitId = (int)($input['visit_id'] ?? 0);
            $duration = (int)($input['duration'] ?? 0);
            if ($visitId > 0) {
                $model->updateDuration($visitId, $duration);
            }
            echo json_encode(['status' => 'ok']);
        }
    }

    private function detectDevice(): string
    {
        $ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
        if (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')) {
            return 'mobile';
        }
        return 'desktop';
    }
}