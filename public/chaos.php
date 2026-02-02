<?php
// فایل: public/chaos.php
ini_set('display_errors', 1);
require __DIR__ . '/../app/Core/Database.php';
use App\Core\Database;

try {
    $db = Database::getInstance();
    echo "<body style='background:#111; color:#0f0; font-family:monospace; padding:20px;'>";
    echo "<h1>💀 Chaos Mode Activated</h1>";

    // 1. حذف کامل یک جدول (تست MISSING_TABLE)
    // جدول تنظیمات را کلاً پاک می‌کنیم
    $db->exec("DROP TABLE IF EXISTS settings");
    echo "❌ [DELETED] Table 'settings' wiped out completely.<br>";

    // 2. حذف یک ستون حیاتی (تست MISSING_COLUMN)
    // ستون عکس پروژه را حذف می‌کنیم
    $db->exec("ALTER TABLE projects DROP COLUMN image_path");
    echo "❌ [DAMAGED] Column 'image_path' removed from 'projects'.<br>";

    // 3. تغییر نام ستون به نام قدیمی (تست هوش مصنوعی RENAME / MIGRATION)
    // ستون page_url را به url برمی‌گردانیم تا ببینیم آیا سیستم می‌فهمد؟
    // اول چک می‌کنیم اگر page_url هست تغییرش بدیم
    $cols = $db->query("SHOW COLUMNS FROM analytics")->fetchAll(PDO::FETCH_COLUMN);
    if (in_array('page_url', $cols)) {
        $db->exec("ALTER TABLE analytics CHANGE page_url url VARCHAR(255) NOT NULL");
        echo "⚠️ [CONFUSED] Column 'page_url' renamed back to old 'url' in 'analytics'.<br>";
    }

    echo "<hr><h2>🔥 Sabotage Complete!</h2>";
    echo "Go to <a href='/admin/database' style='color:yellow; font-size:1.2em;'>Smart Database Manager</a> to see if it survives.";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}