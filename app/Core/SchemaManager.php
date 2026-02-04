<?php
namespace App\Core;

use PDO;

class SchemaManager
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function forceConnection(PDO $pdo): void
    {
        $this->db = $pdo;
    }

    // بررسی سلامت دیتابیس
    public function diagnose(): array
    {
        $issues = [];
        $schemas = glob(__DIR__ . '/../../database/schemas/*.php');

        foreach ($schemas as $file) {
            $schema = require $file;
            $table = $schema['table_name'];
            $definedCols = $schema['columns'];

            // 1. آیا جدول وجود دارد؟
            if (!$this->tableExists($table)) {
                $issues[] = [
                    'type' => 'MISSING_TABLE',
                    'table' => $table,
                    'schema_file' => $file, // <--- این خط حیاتی است (مسیر فایل را ذخیره می‌کند)
                    'message' => "Table '$table' does not exist.",
                    'action' => 'create_table'
                ];
                continue;
            }

            // دریافت ستون‌های فعلی دیتابیس
            $dbCols = $this->getDbColumns($table);
            $dbColNames = array_column($dbCols, 'Field');

            // 2. بررسی ستون‌های گمشده
            foreach ($definedCols as $colName => $definition) {
                if (!in_array($colName, $dbColNames)) {
                    if ($colName === 'page_url' && in_array('url', $dbColNames)) {
                        $issues[] = [
                            'type' => 'RENAME_NEEDED',
                            'table' => $table,
                            'col_old' => 'url',
                            'col_new' => 'page_url',
                            'def' => $definition,
                            'message' => "Rename 'url' -> 'page_url'",
                            'action' => 'rename_column'
                        ];
                    } else {
                        $issues[] = [
                            'type' => 'MISSING_COLUMN',
                            'table' => $table,
                            'column' => $colName,
                            'def' => $definition,
                            'message' => "Column '$colName' is missing.",
                            'action' => 'add_column'
                        ];
                    }
                }
            }
        }

        return $issues;
    }

    // اجرای اصلاحات
    public function fixIssue(array $issue): bool
    {
        try {
            if ($issue['action'] === 'create_table') {
                // اصلاح باگ: استفاده از مسیر فایل واقعی به جای حدس زدن نام فایل
                if (isset($issue['schema_file'])) {
                    $schema = require $issue['schema_file'];
                } else {
                    // حالت پشتیبان برای کدهای قدیمی
                    $schema = require __DIR__ . "/../../database/schemas/{$issue['table']}.php";
                }
                
                $this->createTable($issue['table'], $schema['columns']);
                return true;
            }
            
            if ($issue['action'] === 'add_column') {
                $sql = "ALTER TABLE {$issue['table']} ADD COLUMN {$issue['column']} {$issue['def']}";
                $this->db->exec($sql);
                return true;
            }

            if ($issue['action'] === 'rename_column') {
                $sql = "ALTER TABLE {$issue['table']} CHANGE {$issue['col_old']} {$issue['col_new']} {$issue['def']}";
                $this->db->exec($sql);
                return true;
            }

            return false;
        } catch (\Throwable $e) {
            return false;
        }
    }

    private function tableExists($table) {
        try {
            $result = $this->db->query("SHOW TABLES LIKE '$table'");
            return $result && count($result->fetchAll()) > 0;
        } catch (\Exception $e) {
            return false;
        }
    }
    
    private function getDbColumns($table) {
        return $this->db->query("SHOW COLUMNS FROM $table")->fetchAll(PDO::FETCH_ASSOC);
    }
    
    private function createTable($table, $columns) {
        $colsSql = [];
        foreach ($columns as $name => $def) {
            $colsSql[] = "$name $def";
        }
        $sql = "CREATE TABLE IF NOT EXISTS `$table` (" . implode(", ", $colsSql) . ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $this->db->exec($sql);
    }
}