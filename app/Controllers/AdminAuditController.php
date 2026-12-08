<?php
namespace App\Controllers;

use App\Core\SecurityAuditor;

class AdminAuditController
{
    public function index()
    {
        $logs = (new SecurityAuditor())->getLatestLogs(50);
        
        $title = 'Security Audit Logs';
        $content = __DIR__ . '/../Views/admin/audit_logs.php';
        
        require __DIR__ . '/../Views/layouts/admin.php';
    }
}