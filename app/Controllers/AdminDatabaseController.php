<?php
namespace App\Controllers;

use App\Core\SchemaManager;

class AdminDatabaseController
{
    public function index(): void
    {
        // نکته: بررسی لاگین توسط Router (میدلور auth) انجام شده است
        // بنابراین نیازی به چک کردن دوباره سشن در اینجا نیست.

        $manager = new SchemaManager();
        $message = '';
        
        // اگر دکمه فیکس زده شد
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fix_issue'])) {
            $issueData = json_decode($_POST['issue_data'], true);
            if ($manager->fixIssue($issueData)) {
                $message = "✅ Fix applied successfully: " . ($issueData['message'] ?? 'Done');
            } else {
                $message = "❌ Failed to fix: " . ($issueData['message'] ?? 'Unknown error');
            }
        }

        // دریافت لیست مشکلات فعلی
        $issues = $manager->diagnose();

        $title = 'Smart Database Manager';
        $content = __DIR__ . '/../Views/admin/database.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }
}