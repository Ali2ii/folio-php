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
        try {
            $stmt = $this->db->query("SELECT * FROM settings LIMIT 1");
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (\Exception $e) {
            return [];
        }
    }

    public function update(array $data): bool
    {
        $fields = [
            'hero_name', 'hero_title', 'hero_bio', 'hero_status',
            'home_tech_stack', 'stats_number', 'stats_title', 'stats_desc',
            'email', 'location', 'resume_link',
            'social_github', 'social_linkedin',
            'site_name', 'google_verification',
            'tech_icon_map', 'custom_statuses',
            'hero_bg_image', 'favicon', 'default_og_image'
        ];

        $setParts = [];
        $params = [];

        foreach ($fields as $field) {
            if (array_key_exists($field, $data)) {
                $setParts[] = "$field = :$field";
                $params[":$field"] = $data[$field];
            }
        }

        if (empty($setParts)) return false;

        $sql = "UPDATE settings SET " . implode(', ', $setParts);
        
        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            
            if ($stmt->rowCount() === 0) {
                $count = $this->db->query("SELECT COUNT(*) FROM settings")->fetchColumn();
                if ($count == 0) {
                   $this->db->exec("INSERT INTO settings (site_name) VALUES ('My Portfolio')");
                   $stmt->execute($params);
                }
            }
            return true;
        } catch (\Exception $e) {
            error_log("Settings Update Error: " . $e->getMessage());
            throw $e;
        }
    }
}