<?php
namespace App\Controllers;

use App\Core\SecurityAuditor;

class AdminAuditController
{
    public function index()
    {
        // 1. دریافت داده‌ها
        $logs = (new SecurityAuditor())->getLatestLogs(50);
        
        // 2. تنظیم متغیرهای مورد نیاز قالب
        $title = 'Security Audit Logs';
        $content = __DIR__ . '/../Views/admin/audit_logs.php'; // <--- این خط حیاتی است
        
        // 3. اجرای قالب اصلی (که خودش $content را لود می‌کند)
        require __DIR__ . '/../Views/layouts/admin.php';
    }
}