<?php
// فایل: public/fix_settings_final.php
ini_set('display_errors', 1);
require __DIR__ . '/../app/Core/Database.php';
use App\Core\Database;

try {
    $db = Database::getInstance();
    echo "<body style='background:#0d1117; color:#c9d1d9; font-family:sans-serif; padding:40px; line-height:1.6'>";
    echo "<h1 style='color:#58a6ff'>🛠️ Final Settings Fixer</h1>";

    // 1. حذف جدول قدیمی و خراب
    $db->exec("DROP TABLE IF EXISTS settings");
    echo "<p>🗑️ Old 'settings' table dropped.</p>";

    // 2. ساخت جدول جدید و استاندارد (بدون setting_key)
    $sql = "CREATE TABLE settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        site_name VARCHAR(255) NULL DEFAULT 'My Portfolio',
        site_description TEXT NULL,
        admin_email VARCHAR(255) NULL,
        about_text TEXT NULL,
        social_instagram VARCHAR(255) NULL,
        social_github VARCHAR(255) NULL,
        social_linkedin VARCHAR(255) NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    $db->exec($sql);
    echo "<p>✅ New 'settings' table created (Standard Structure).</p>";

    // 3. درج یک رکورد پیش‌فرض (تا فرم همیشه روی حالت Update کار کند)
    $stmt = $db->prepare("
        INSERT INTO settings 
        (site_name, site_description, admin_email, about_text) 
        VALUES 
        (:name, :desc, :email, :about)
    ");
    
    $stmt->execute([
        ':name' => 'Ali Asghar Portfolio',
        ':desc' => 'Welcome to my professional portfolio.',
        ':email' => 'admin@example.com',
        ':about' => 'I am a Full-Stack Developer...'
    ]);
    echo "<p>📝 Default settings row inserted.</p>";

    echo "<hr style='border-color:#30363d'>";
    echo "<h2 style='color:#3fb950'>🎉 Success!</h2>";
    echo "<p>The database error <b>1364</b> is now resolved.</p>";
    echo "<a href='/admin/settings' style='background:#238636; color:white; padding:10px 20px; text-decoration:none; border-radius:6px; display:inline-block; margin-top:20px'>Go to Settings Page</a>";

} catch (Exception $e) {
    echo "<h2 style='color:#f85149'>❌ Error</h2>";
    echo "<pre>" . $e->getMessage() . "</pre>";
}