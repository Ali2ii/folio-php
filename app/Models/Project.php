<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

class Project
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM projects ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM projects WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    // >>> متد جدید: پیدا کردن با اسلاگ <<<
    public function getBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM projects WHERE slug = :slug LIMIT 1");
        $stmt->execute([':slug' => $slug]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    // >>> متد جدید: چک کردن تکراری بودن اسلاگ <<<
    public function isSlugTaken(string $slug, ?int $excludeId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM projects WHERE slug = :slug";
        if ($excludeId) {
            $sql .= " AND id != :excludeId";
        }
        $stmt = $this->db->prepare($sql);
        $params = [':slug' => $slug];
        if ($excludeId) $params[':excludeId'] = $excludeId;
        
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    public function create(array $data): bool
    {
        $keys = array_keys($data);
        $fields = implode(', ', $keys);
        $placeholders = ':' . implode(', :', $keys);
        $stmt = $this->db->prepare("INSERT INTO projects ($fields) VALUES ($placeholders)");
        foreach ($data as $key => $value) $stmt->bindValue(":$key", $value);
        return $stmt->execute();
    }

    public function update(int $id, array $data): bool
    {
        if (empty($data)) return true;
        $setParts = [];
        foreach ($data as $key => $value) $setParts[] = "$key = :$key";
        $sql = "UPDATE projects SET " . implode(', ', $setParts) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $id);
        foreach ($data as $key => $value) $stmt->bindValue(":$key", $value);
        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM projects WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}