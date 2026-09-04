<?php
namespace App\Controllers;

use App\Core\Database;
use App\Core\SecurityAuditor;

class MobileApiController
{
    private $db;
    private $auditor;
    private $apiKey;

    public function __construct()
    {
        // کلید امنیتی (از محیط یا مقدار پیش‌فرض امن)
        $this->apiKey = $_ENV['MOBILE_APP_KEY'] ?? "REDACTED_MOBILE_KEY";
        // 1. هندل کردن مشکل CORS
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            header("Access-Control-Allow-Origin: *");
            header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
            header("Access-Control-Allow-Headers: Content-Type, X-API-KEY, Authorization");
            http_response_code(200);
            exit;
        }

        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');

        // 2. چک کردن کلید API
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $clientKey = $headers['X-API-KEY'] ?? ($_GET['key'] ?? '');

        if ($clientKey !== $this->apiKey) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Access Denied: Invalid API Key']);
            exit;
        }

        // 3. اتصال به دیتابیس
        $this->db = Database::getInstance(); 
        $this->auditor = new SecurityAuditor();
    }

    /**
     * ورود به سیستم (Login) - اصلاح شده برای جدول admins
     * POST /api/mobile/login
     */
    public function login()
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $username = $data['username'] ?? ''; // نام کاربری (ادمین)
        $password = $data['password'] ?? '';

        // >>> اصلاح مهم: استفاده از جدول admins به جای users <<<
        $stmt = $this->db->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        // >>> اصلاح مهم: استفاده از ستون password_hash <<<
        if ($admin && password_verify($password, $admin['password_hash'])) {
            // تولید توکن
            $token = base64_encode($admin['id'] . ':' . time() . ':REDACTED_SECRET');
            
            // ثبت لاگ
            $this->auditor->logEvent('ADMIN_LOGIN', 'INFO', ['user' => $username, 'status' => 'Success']);

            echo json_encode([
                'status' => 'success',
                'message' => 'Welcome Commander',
                'token' => $token,
                'user' => [
                    'name' => $admin['username'],
                    'role' => 'Super Admin'
                ]
            ]);
        } else {
            // ثبت لاگ خطا
            $this->auditor->logEvent('LOGIN_FAILED', 'WARNING', ['user' => $username, 'ip' => $_SERVER['REMOTE_ADDR']]);
            
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Invalid Credentials']);
        }
    }

    /**
     * آمار داشبورد
     * GET /api/mobile/stats
     */
    public function getStats()
    {
        try {
            // چک کردن اینکه جداول وجود دارند یا خیر تا ارور ندهد
            $attacks = 0;
            try {
                $stmtAttacks = $this->db->query("SELECT COUNT(*) as c FROM security_audit_logs WHERE created_at >= NOW() - INTERVAL 24 HOUR AND severity = 'CRITICAL'");
                $attacks = $stmtAttacks->fetch()['c'];
            } catch (\Exception $e) { /* جدول هنوز ساخته نشده */ }

            $visitors = 0;
            try {
                $stmtVisits = $this->db->query("SELECT COUNT(DISTINCT ip_address) as c FROM analytics WHERE created_at >= CURDATE()");
                $visitors = $stmtVisits->fetch()['c'];
            } catch (\Exception $e) { }

            echo json_encode([
                'status' => 'success',
                'system_status' => 'ONLINE',
                'server_time' => date('Y-m-d H:i:s'),
                'kpi' => [
                    'attacks_24h' => (int)$attacks,
                    'visitors_today' => (int)$visitors
                ]
            ]);
        } catch (\Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    /**
     * ترافیک زنده
     * GET /api/mobile/live-traffic
     */
    public function liveTraffic()
    {
        try {
            $sql = "SELECT ip_address, created_at, page_url, user_agent 
                    FROM analytics 
                    ORDER BY id DESC LIMIT 20";
            
            $stmt = $this->db->query($sql);
            $traffic = $stmt->fetchAll();

            $formatted = [];
            foreach ($traffic as $t) {
                $formatted[] = [
                    'ip' => $t['ip_address'],
                    'page' => $t['page_url'] ?? '/',
                    'device' => strpos($t['user_agent'], 'Mobile') ? 'Mobile' : 'Desktop',
                    'time_ago' => $this->timeElapsedString($t['created_at'])
                ];
            }
            echo json_encode(['status' => 'success', 'data' => $formatted]);
        } catch (\Exception $e) {
            echo json_encode(['status' => 'success', 'data' => []]);
        }
    }

    /**
     * لاگ‌های امنیتی
     * GET /api/mobile/logs
     */
    public function getLogs()
    {
        try {
            $logs = $this->auditor->getLatestLogs(50);
            
            foreach ($logs as &$log) {
                $decoded = json_decode($log['input_payload'] ?? '{}', true);
                $log['forensic_data'] = $decoded ?: ['raw' => $log['input_payload']];
                $log['country_code'] = 'UNK'; 
            }
            echo json_encode(['status' => 'success', 'data' => $logs]);
        } catch (\Exception $e) {
            echo json_encode(['status' => 'success', 'data' => []]);
        }
    }

    /**
     * مسدود کردن IP
     * POST /api/mobile/block-ip
     */
    public function blockIp()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $ip = $input['ip'] ?? '';

        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid IP']);
            return;
        }

        $bannedUntil = date('Y-m-d H:i:s', strtotime('+1 year'));

        try {
            $stmt = $this->db->prepare("SELECT id FROM login_attempts WHERE ip_address = ?");
            $stmt->execute([$ip]);
            
            if ($stmt->fetch()) {
                $upd = $this->db->prepare("UPDATE login_attempts SET attempts_count = 999, blocked_until = ? WHERE ip_address = ?");
                $upd->execute([$bannedUntil, $ip]);
            } else {
                $ins = $this->db->prepare("INSERT INTO login_attempts (ip_address, attempts_count, blocked_until, last_attempt_at) VALUES (?, 999, ?, NOW())");
                $ins->execute([$ip, $bannedUntil]);
            }

            $this->auditor->logEvent('MANUAL_BLOCK', 'CRITICAL', ['target_ip' => $ip, 'admin' => 'Eagle Eye App']);
            echo json_encode(['status' => 'success', 'message' => "Target $ip neutralized."]);

        } catch (\Exception $e) {
            echo json_encode(['status' => 'error', 'message' => "DB Error: Table missing?"]);
        }
    }

    private function timeElapsedString($datetime, $full = false) {
        $now = new \DateTime;
        $ago = new \DateTime($datetime);
        $diff = $now->diff($ago);
        $string = ['y' => 'year','m' => 'month','w' => 'week','d' => 'day','h' => 'hour','i' => 'minute','s' => 'second'];
        foreach ($string as $k => &$v) {
            if ($diff->$k) {
                $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
            } else {
                unset($string[$k]);
            }
        }
        if (!$full) $string = array_slice($string, 0, 1);
        return $string ? implode(', ', $string) . ' ago' : 'just now';
    }
}