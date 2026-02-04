<?php
namespace App\Core;

class SecurityAuditor
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * ثبت لاگ امنیتی
     */
    public function logEvent(string $type, string $severity, array $inputs = []): void
    {
        // 1. سانسور رمز عبور
        if (isset($inputs['password'])) {
            $inputs['password'] = '*** [REDACTED] ***'; 
        }
        
        // 2. دریافت اطلاعات
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

        // 3. ثبت در دیتابیس
        try {
            $stmt = $this->db->prepare("
                INSERT INTO security_audit_logs 
                (event_type, ip_address, user_agent, input_payload, request_headers, severity) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $type, 
                $ip, 
                $ua, 
                json_encode($inputs, JSON_UNESCAPED_UNICODE), 
                json_encode($headers, JSON_UNESCAPED_UNICODE), 
                $severity
            ]);
        } catch (\Exception $e) {
            // فقط لاگ کن، نگذار سایت کرش کند
            Logger::error($e);
        }
    }

    /**
     * دریافت آخرین لاگ‌ها
     */
    public function getLatestLogs($limit = 50)
    {
        // اطمینان از اینکه limit عدد است
        $limit = (int)$limit;
        
        try {
            // بررسی وجود جدول قبل از کوئری (برای جلوگیری از ارور در نصب اولیه)
            $check = $this->db->query("SHOW TABLES LIKE 'security_audit_logs'");
            if ($check->rowCount() === 0) return [];

            $stmt = $this->db->prepare("SELECT * FROM security_audit_logs ORDER BY id DESC LIMIT $limit");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }
}