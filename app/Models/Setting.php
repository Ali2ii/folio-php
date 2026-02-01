<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Setting
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT setting_key, setting_value FROM settings");
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR) ?: [];
    }

    public function updateBatch(array $settings): void
    {
        // اصلاح مهم: استفاده از روش استاندارد برای جلوگیری از ارور PDO
        $sql = "INSERT INTO settings (setting_key, setting_value) 
                VALUES (:k, :v) 
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)";
        
        $stmt = $this->db->prepare($sql);

        foreach ($settings as $key => $value) {
            $stmt->execute([
                ':k' => $key, 
                ':v' => $value
            ]);
        }
    }
}