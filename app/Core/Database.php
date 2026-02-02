<?php
namespace App\Core;

use PDO;
use PDOException;

class Database
{
    private static $instance = null;
    private $connection;

    private function __construct()
    {
        // لود کردن تنظیمات
        $configPath = __DIR__ . '/../../config.php';
        if (!file_exists($configPath)) {
            die("❌ Config file missing at: $configPath");
        }
        
        $config = require $configPath;

        // نرمال‌سازی: پیدا کردن کلیدها چه با حروف بزرگ چه کوچک
        $host = $config['DB_HOST'] ?? ($config['db_host'] ?? '127.0.0.1');
        $port = $config['DB_PORT'] ?? ($config['db_port'] ?? 3306);
        $name = $config['DB_NAME'] ?? ($config['db_name'] ?? '');
        $user = $config['DB_USER'] ?? ($config['db_user'] ?? 'root');
        $pass = $config['DB_PASS'] ?? ($config['db_pass'] ?? '');

        try {
            // ساخت رشته اتصال (DSN)
            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
            
            // تنظیمات درایور
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            $this->connection = new PDO($dsn, $user, $pass, $options);

        } catch (PDOException $e) {
            // نمایش خطای واقعی برای دیباگ
            // در حالت پروداکشن باید این را به لاگ تغییر داد
            die("<div style='background:#fee2e2; color:#991b1b; padding:20px; font-family:sans-serif; border:2px solid #ef4444; border-radius:8px;'>
                <h2 style='margin-top:0'>🚨 Database Connection Failed</h2>
                <p><b>Error Message:</b> " . $e->getMessage() . "</p>
                <hr style='border-color:#fca5a5'>
                <p><b>Details:</b> Trying to connect to database '<b>$name</b>' on host '<b>$host</b>'.</p>
                <p>Please checks your <code>.env</code> file.</p>
            </div>");
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance->connection;
    }
}