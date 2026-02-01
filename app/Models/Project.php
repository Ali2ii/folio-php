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

    // دریافت همه پروژه‌ها
    public function getAll(): array
    {
        // مرتب‌سازی بر اساس جدیدترین
        $stmt = $this->db->query("SELECT * FROM projects ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // دریافت یک پروژه خاص
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM projects WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ?: null;
    }

    // ایجاد پروژه جدید
    public function create(array $data): bool
    {
        // ساخت دینامیک کوئری برای Insert
        $keys = array_keys($data);
        $fields = implode(', ', $keys);
        $placeholders = ':' . implode(', :', $keys);

        $sql = "INSERT INTO projects ($fields) VALUES ($placeholders)";
        $stmt = $this->db->prepare($sql);

        // بایند کردن مقادیر
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }

        return $stmt->execute();
    }

    // >>> بخش مهم: آپدیت هوشمند <<<
    public function update(int $id, array $data): bool
    {
        // اگر آرایه خالی بود، کاری نکن
        if (empty($data)) {
            return true;
        }

        // ساخت دینامیک کوئری Update بر اساس کلیدهای موجود در $data
        // اگر image_path در $data نباشد (یعنی عکس آپلود نشده)، این فیلد اصلا در کوئری نمی‌آید
        // و مقدار قبلی در دیتابیس دست‌نخورده باقی می‌ماند.
        $setParts = [];
        foreach ($data as $key => $value) {
            $setParts[] = "$key = :$key";
        }
        
        $setString = implode(', ', $setParts);
        $sql = "UPDATE projects SET $setString WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);
        
        // بایند کردن پارامترها
        $stmt->bindValue(':id', $id);
        foreach ($data as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }

        return $stmt->execute();
    }

    // حذف پروژه
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM projects WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}