<?php
namespace App\Controllers;

use App\Core\SchemaManager;

class AdminDatabaseController
{
    public function index(): void
    {

        $manager = new SchemaManager();
        $message = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fix_issue'])) {
            $issueData = json_decode($_POST['issue_data'], true);
            if ($manager->fixIssue($issueData)) {
                $message = "Fix applied successfully: " . ($issueData['message'] ?? 'Done');
            } else {
                $message = "Failed to fix: " . ($issueData['message'] ?? 'Unknown error');
            }
        }

        $issues = $manager->diagnose();

        $title = 'Database Manager';
        $content = __DIR__ . '/../Views/admin/database.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }
}