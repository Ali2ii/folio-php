<?php
require __DIR__ . '/../app/Core/Database.php';
$db = \App\Core\Database::getInstance();

try {
    // اضافه کردن ستون‌های کشور و شهر
    $db->exec("ALTER TABLE analytics ADD COLUMN country VARCHAR(50) DEFAULT NULL");
    $db->exec("ALTER TABLE analytics ADD COLUMN city VARCHAR(50) DEFAULT NULL");
    echo "✅ Analytics table updated with Country & City columns!";
} catch (PDOException $e) {
    echo "Error (Maybe columns exist): " . $e->getMessage();
}