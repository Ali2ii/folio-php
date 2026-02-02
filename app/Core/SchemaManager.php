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

    // بررسی سلامت دیتابیس و یافتن مشکلات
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
                    'message' => "Table '$table' does not exist.",
                    'action' => 'create_table'
                ];
                continue;
            }

            // دریافت ستون‌های فعلی دیتابیس
            $dbCols = $this->getDbColumns($table);
            $dbColNames = array_column($dbCols, 'Field');

            // 2. بررسی ستون‌های گمشده (Missing)
            foreach ($definedCols as $colName => $definition) {
                // اگر ستون در کد هست ولی در دیتابیس نیست
                if (!in_array($colName, $dbColNames)) {
                    
                    // >>> هوش مصنوعی: تشخیص تغییر نام <<<
                    // اگر مثلا page_url نیست، ولی url هست، پیشنهاد Rename بده
                    if ($colName === 'page_url' && in_array('url', $dbColNames)) {
                        $issues[] = [
                            'type' => 'RENAME_NEEDED',
                            'table' => $table,
                            'col_old' => 'url',
                            'col_new' => 'page_url',
                            'def' => $definition,
                            'message' => "Potential rename detected: 'url' -> 'page_url' (Preserves Data)",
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

            // 3. بررسی ستون‌های اضافه (Orphan) - فقط هشدار
            foreach ($dbColNames as $dbCol) {
                if (!array_key_exists($dbCol, $definedCols) && $dbCol !== 'id') {
                    // اگر این ستون کاندیدای تغییر نام نباشد، هشدار بده
                    if (!($dbCol === 'url' && array_key_exists('page_url', $definedCols))) {
                        $issues[] = [
                            'type' => 'EXTRA_COLUMN',
                            'table' => $table,
                            'column' => $dbCol,
                            'message' => "Column '$dbCol' exists in DB but not in Schema (Safe to ignore).",
                            'action' => 'ignore'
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
                $this->createTable($issue['table'], (require __DIR__ . "/../../database/schemas/{$issue['table']}.php")['columns']);
                return true;
            }
            
            if ($issue['action'] === 'add_column') {
                $sql = "ALTER TABLE {$issue['table']} ADD COLUMN {$issue['column']} {$issue['def']}";
                $this->db->exec($sql);
                return true;
            }

            if ($issue['action'] === 'rename_column') {
                // انتقال هوشمند داده‌ها
                // 1. اگر MySQL 8+ باشد: RENAME COLUMN
                // 2. روش عمومی امن: CHANGE
                $sql = "ALTER TABLE {$issue['table']} CHANGE {$issue['col_old']} {$issue['col_new']} {$issue['def']}";
                $this->db->exec($sql);
                return true;
            }

            return false;
        } catch (\Throwable $e) {
            return false;
        }
    }

    // توابع کمکی
    private function tableExists($table) {
        return count($this->db->query("SHOW TABLES LIKE '$table'")->fetchAll()) > 0;
    }
    
    private function getDbColumns($table) {
        return $this->db->query("SHOW COLUMNS FROM $table")->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // متد createTable را از کد قبلی خود نگه دارید یا دوباره بنویسید
    private function createTable($table, $columns) {
        $colsSql = [];
        foreach ($columns as $name => $def) {
            $colsSql[] = "$name $def";
        }
        $sql = "CREATE TABLE IF NOT EXISTS $table (" . implode(", ", $colsSql) . ")";
        $this->db->exec($sql);
    }
}