<?php
// فایل: public/upgrade_settings.php
ini_set('display_errors', 1);
require __DIR__ . '/../app/Core/Database.php';
use App\Core\Database;

try {
    $db = Database::getInstance();
    echo "<body style='background:#0d1117; color:#c9d1d9; font-family:monospace; padding:20px;'>";
    echo "<h1 style='color:#58a6ff'>🚀 Upgrading Settings Table...</h1>";

    // لیست ستون‌های جدید که باید اضافه شوند
    $columns = [
        "ADD COLUMN hero_name VARCHAR(255) NULL",
        "ADD COLUMN hero_title VARCHAR(255) NULL",
        "ADD COLUMN hero_bio TEXT NULL",
        "ADD COLUMN hero_bg_image VARCHAR(255) NULL",
        "ADD COLUMN hero_status VARCHAR(255) NULL DEFAULT 'AVAILABLE FOR WORK'",
        "ADD COLUMN home_tech_stack TEXT NULL",
        "ADD COLUMN tech_icon_map TEXT NULL",
        "ADD COLUMN stats_number VARCHAR(50) NULL",
        "ADD COLUMN stats_title VARCHAR(255) NULL",
        "ADD COLUMN stats_desc VARCHAR(255) NULL",
        "ADD COLUMN favicon VARCHAR(255) NULL",
        "ADD COLUMN default_og_image VARCHAR(255) NULL",
        "ADD COLUMN email VARCHAR(255) NULL",
        "ADD COLUMN location VARCHAR(255) NULL",
        "ADD COLUMN resume_link VARCHAR(255) NULL",
        "ADD COLUMN google_verification VARCHAR(255) NULL",
        "ADD COLUMN custom_statuses TEXT NULL"
    ];

    // دریافت لیست ستون‌های فعلی
    $currentCols = $db->query("SHOW COLUMNS FROM settings")->fetchAll(PDO::FETCH_COLUMN);

    foreach ($columns as $sql) {
        // استخراج نام ستون از دستور SQL (مثلا hero_name)
        preg_match('/ADD COLUMN (\w+)/', $sql, $matches);
        $colName = $matches[1];

        if (!in_array($colName, $currentCols)) {
            $db->exec("ALTER TABLE settings $sql");
            echo "✅ Added column: <span style='color:#3fb950'>$colName</span><br>";
        } else {
            echo "ℹ️ Column $colName already exists.<br>";
        }
    }

    echo "<hr><h2 style='color:#3fb950'>🎉 Upgrade Complete!</h2>";
    echo "Now update your Model file.";

} catch (Exception $e) {
    echo "<h2 style='color:red'>Error: " . $e->getMessage() . "</h2>";
}