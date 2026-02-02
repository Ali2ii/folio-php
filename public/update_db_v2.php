<?php
require __DIR__ . '/../app/Core/Database.php';
$db = \App\Core\Database::getInstance();

try {
    $defaults = [
        'hero_status' => 'AVAILABLE FOR WORK', // متن وضعیت
        'hero_bg_image' => '', // عکس پس‌زمینه کارت اصلی
        'home_tech_stack' => 'Python, FastAPI, Flutter, AI / DL, Linux, Docker, PostgreSQL', // لیست مهارت‌ها
        'stats_number' => '18.15', // عدد آمار
        'stats_title' => 'Diploma GPA (CS)', // عنوان آمار
        'stats_desc' => 'Top performing student in Computer Science fundamentals.' // توضیحات آمار
    ];

    $stmt = $db->prepare("INSERT IGNORE INTO settings (setting_key, setting_value) VALUES (:k, :v)");
    foreach ($defaults as $key => $value) {
        $stmt->execute([':k' => $key, ':v' => $value]);
    }

    echo "✅ Database updated with new Home features!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}