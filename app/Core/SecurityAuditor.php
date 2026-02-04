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
     * ثبت لاگ امنیتی (با سانسور رمز عبور)
     */
    public function logEvent(string $type, string $severity, array $inputs = []): void
    {
        // 1. سانسور رمز عبور برای امنیت
        if (isset($inputs['password'])) {
            $inputs['password'] = '*** [REDACTED] ***'; 
        }
        
        // 2. دریافت هدرها و اطلاعات کاربر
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
            // فقط لاگ کن و ادامه بده (سایت نباید کرش کند)
            Logger::error($e);
        }
    }

    /**
     * دریافت آخرین لاگ‌ها (برای API موبایل و پنل ادمین)
     */
    public function getLatestLogs($limit = 50)
    {
        $limit = (int)$limit;
        try {
            $stmt = $this->db->prepare("SELECT * FROM security_audit_logs ORDER BY id DESC LIMIT $limit");
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }
    // app/Core/SecurityAuditor.php

public function getRecentLogsWithDetails($limit = 50) {
    $sql = "SELECT * FROM security_audit_logs ORDER BY id DESC LIMIT :limit";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
    $stmt->execute();
    
    $logs = $stmt->fetchAll();
    
    // تبدیل payload از رشته به آرایه برای استفاده راحت‌تر در فرانت
    foreach ($logs as &$log) {
        // اگر payload جیسون است، آن را دیکود کن، اگر نه همان متن را بگذار
        $decoded = json_decode($log['details'], true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $log['payload_data'] = $decoded;
        } else {
            // ساختار پیش‌فرض اگر جیسون نبود
            $log['payload_data'] = ['raw_log' => $log['details']];
        }
    }
    
    return $logs;
}
}