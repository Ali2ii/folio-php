<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\SchemaManager;

class AdminDatabaseController
{
    public function index(): void
    {
        $manager = new SchemaManager();
        
        // اگر دکمه Sync زده شده بود
        $syncResult = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sync'])) {
            $syncResult = $manager->sync();
        }

        // دریافت گزارش وضعیت فعلی (برای نمایش)
        $statusReport = $manager->checkSyncStatus();

        $title = 'Database Manager';
        $content = __DIR__ . '/../Views/admin/database.php';
        require __DIR__ . '/../Views/layouts/admin.php';
    }
}