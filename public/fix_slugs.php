<?php
require __DIR__ . '/../app/Core/Database.php';
$db = \App\Core\Database::getInstance();

echo "<h1>Fixing Slugs...</h1>";

// گرفتن پروژه‌ها
$stmt = $db->query("SELECT id, title FROM projects");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($projects as $p) {
    // ساخت اسلاگ از تایتل
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $p['title'])));
    // اگر تایتل فارسی بود و اسلاگ خالی شد، از ID استفاده کن
    if (empty($slug)) {
        $slug = 'project-' . $p['id'];
    }
    
    // آپدیت
    $update = $db->prepare("UPDATE projects SET slug = :slug WHERE id = :id");
    $update->execute([':slug' => $slug, ':id' => $p['id']]);
    
    echo "ID {$p['id']}: {$p['title']} -> <b>{$slug}</b><br>";
}

echo "<hr>Done! Now delete this file.";