<?php
// public/reset_factory.php

// ⚠️ هشدار: این فایل کل دیتابیس را پاک می‌کند!
// فقط برای محیط توسعه (Development) استفاده شود.

require __DIR__ . '/../app/Core/Database.php';
use App\Core\Database;

try {
    $db = Database::getInstance();
    
    // 1. لیست جداولی که باید پاک شوند
    $tables = ['settings', 'projects', 'analytics', 'users'];
    
    echo "<body style='background:#111; color:#fff; font-family:sans-serif; text-align:center; padding-top:50px;'>";
    echo "<h1>🧨 Factory Reset Sequence</h1>";
    
    // 2. حذف جداول
    foreach ($tables as $table) {
        $db->exec("DROP TABLE IF EXISTS $table");
        echo "<p style='color:#f87171'>🗑️ Table <b>$table</b> dropped.</p>";
    }

    // 3. شکستن قفل نصب
    $lockFile = __DIR__ . '/../installed.lock';
    if (file_exists($lockFile)) {
        unlink($lockFile);
        echo "<p style='color:#fbbf24'>🔓 Installation lock removed.</p>";
    }

    // 4. هدایت به نصب‌کننده هوشمند
    echo "<h2 style='color:#4ade80'>✅ System Cleaned!</h2>";
    echo "<p>Redirecting to Smart Installer...</p>";
    echo "<script>setTimeout(function(){ window.location.href = '/install.php'; }, 2000);</script>";

} catch (Exception $e) {
    echo "<h1>Error</h1>" . $e->getMessage();
}