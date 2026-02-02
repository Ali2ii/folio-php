<?php
// نمایش خطاها
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../app/Core/Database.php';
$db = \App\Core\Database::getInstance();

echo "<h1>🛠️ Table Reset Tool</h1>";

try {
    // حذف جدول تنظیمات خراب
    $db->exec("DROP TABLE IF EXISTS settings");
    echo "✅ Table 'settings' dropped successfully.<br>";

    echo "<hr><h2 style='color:green'>Done! Now go back to Database Manager and click Sync.</h2>";
    echo "<a href='/admin/database'>Go to Database Manager</a>";

} catch (PDOException $e) {
    echo "<h2 style='color:red'>Error: " . $e->getMessage() . "</h2>";
}