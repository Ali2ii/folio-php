<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Analytics;

class AnalyticsController
{
    public function track(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // نادیده گرفتن ادمین (برای تست واقعی حتما با مرورگر دیگر یا Incognito تست کنید)
        if (!empty($_SESSION['admin_id'])) {
            header('Content-Type: application/json');
            echo json_encode(['status' => 'skipped']);
            return;
        }

        $input = file_get_contents('php://input');
        $data = json_decode($input, true);

        if (!$data) {
            http_response_code(400);
            echo json_encode(['status' => 'error']);
            return;
        }

        $model = new Analytics();
        $type = $data['type'] ?? 'view';

        if ($type === 'view') {
            // >>> اصلاح کلیدها و دریافت اطلاعات <<<
            $visitData = [
                'uuid' => $data['uuid'] ?? 'guest',
                'url' => $data['url'] ?? '/',
                'referrer' => $data['referrer'] ?? '',
                'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
                
                // اصلاح نام کلیدها برای هماهنگی با مدل
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '', 
                'device_type' => $this->detectDevice()
            ];

            $id = $model->logVisit($visitData);
            
            header('Content-Type: application/json');
            echo json_encode(['status' => 'ok', 'visit_id' => $id]);
        } 
        elseif ($type === 'heartbeat') {
            $visitId = (int)($data['visit_id'] ?? 0);
            $duration = (int)($data['duration'] ?? 0);
            
            if ($visitId > 0) {
                $model->updateDuration($visitId, $duration);
            }
            header('Content-Type: application/json');
            echo json_encode(['status' => 'ok']);
        }
    }

    private function detectDevice(): string {
        $ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
        if (str_contains($ua, 'mobile') || str_contains($ua, 'android') || str_contains($ua, 'iphone')) {
            return 'mobile';
        }
        return 'desktop';
    }
}