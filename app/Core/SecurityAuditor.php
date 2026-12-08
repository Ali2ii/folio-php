<?php
namespace App\Core;

class SecurityAuditor
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function logEvent(string $type, string $severity, array $inputs = []): void
    {
        // Never persist plaintext passwords.
        if (isset($inputs['password'])) {
            $inputs['password'] = '*** [REDACTED] ***'; 
        }
        
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';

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
            Logger::error($e);
        }
    }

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
public function getRecentLogsWithDetails($limit = 50) {
    $sql = "SELECT * FROM security_audit_logs ORDER BY id DESC LIMIT :limit";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
    $stmt->execute();
    
    $logs = $stmt->fetchAll();
    
    foreach ($logs as &$log) {
        $payload = $log['input_payload'] ?? '';
        $decoded = json_decode($payload, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $log['payload_data'] = $decoded;
        } else {
            $log['payload_data'] = ['raw_log' => $payload];
        }
    }
    
    return $logs;
}
}