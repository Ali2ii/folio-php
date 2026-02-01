<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use PDO;

final class Project
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // گرفتن همه پروژه‌ها
    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT id, title, description, image_path, slug, tech_stack, created_at, updated_at FROM projects ORDER BY id DESC'
        );
        $rows = $stmt->fetchAll();
        return array_map(fn(array $r) => $this->prepareForFrontend($r), $rows);
    }

    // گرفتن یک پروژه با ID (متد مورد نیاز شما)
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, title, description, image_path, slug, tech_stack, created_at, updated_at FROM projects WHERE id = :id'
        );
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        return $this->prepareForFrontend($row);
    }

    // متد قدیمی برای سازگاری (اگر جایی find صدا زده شد، این کار می‌کند)
    public function find(int $id): ?array
    {
        return $this->getById($id);
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO projects (title, description, image_path, slug, tech_stack, created_at, updated_at) VALUES (:t, :d, :i, :s, :ts, NOW(), NOW())'
        );
        $stmt->bindValue(':t', (string)($data['title'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':d', (string)($data['description'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':i', (string)($data['image_path'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':s', (string)($data['slug'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':ts', (string)($data['tech_stack'] ?? ''), PDO::PARAM_STR);
        $stmt->execute();
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE projects SET title = :t, description = :d, image_path = :i, slug = :s, tech_stack = :ts, updated_at = NOW() WHERE id = :id'
        );
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->bindValue(':t', (string)($data['title'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':d', (string)($data['description'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':i', (string)($data['image_path'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':s', (string)($data['slug'] ?? ''), PDO::PARAM_STR);
        $stmt->bindValue(':ts', (string)($data['tech_stack'] ?? ''), PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM projects WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    private function prepareForFrontend(array $row): array
    {
        return [
            'id' => (int)$row['id'],
            'title' => (string)$row['title'],
            'description' => (string)$row['description'],
            'image' => (string)($row['image_path'] ?? ''),
            // سازگاری با کدهای مختلف (image یا image_path)
            'image_path' => (string)($row['image_path'] ?? ''),
            'slug' => (string)($row['slug'] ?? ''),
            'tech_stack' => (string)($row['tech_stack'] ?? ''),
            'created_at' => isset($row['created_at']) ? (string)$row['created_at'] : '',
            'updated_at' => isset($row['updated_at']) ? (string)$row['updated_at'] : '',
        ];
    }
}