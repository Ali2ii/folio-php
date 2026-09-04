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
            $this->handleError("Config file missing at: $configPath");
        }
        
        $config = require $configPath;

        $host = $config['DB_HOST'] ?? ($config['db_host'] ?? '127.0.0.1');
        $port = $config['DB_PORT'] ?? ($config['db_port'] ?? 3306);
        $name = $config['DB_NAME'] ?? ($config['db_name'] ?? '');
        $user = $config['DB_USER'] ?? ($config['db_user'] ?? 'root');
        $pass = $config['DB_PASS'] ?? ($config['db_pass'] ?? '');
        $sslCa = $_ENV['DB_SSL_CA'] ?? null;

        try {
            $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];

            if ($sslCa && file_exists($sslCa)) {
                $options[PDO::MYSQL_ATTR_SSL_CA] = $sslCa;
            } elseif (!empty($_ENV['DB_SSL_MODE']) && $_ENV['DB_SSL_MODE'] === 'REQUIRED') {
                $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
            }

            $this->connection = new PDO($dsn, $user, $pass, $options);

        } catch (PDOException $e) {
            $this->handleError("Database Connection Failed: " . $e->getMessage());
        }
    }

    // مدیریت خطای هوشمند (JSON برای API، HTML برای وب)
    private function handleError($message) {
        $isApi = strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') !== false;

        if ($isApi) {
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => $message]);
            exit;
        } else {
            die("<div style='background:#fee2e2; color:#991b1b; padding:20px; font-family:sans-serif; border:2px solid #ef4444; border-radius:8px;'>
                <h2>🚨 System Error</h2>
                <p>$message</p>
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