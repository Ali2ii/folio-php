<?php
require __DIR__ . '/../app/Core/Database.php';
$db = \App\Core\Database::getInstance();

try {
    $sql = "CREATE TABLE IF NOT EXISTS analytics (
        id INT AUTO_INCREMENT PRIMARY KEY,
        visitor_uuid VARCHAR(64) NOT NULL,
        page_url VARCHAR(255) NOT NULL,
        referrer VARCHAR(255) DEFAULT NULL,
        ip_address VARCHAR(45) DEFAULT NULL,
        user_agent VARCHAR(255) DEFAULT NULL,
        device_type VARCHAR(20) DEFAULT 'desktop',
        duration INT DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

    $db->exec($sql);
    echo "✅ Analytics table created successfully!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}