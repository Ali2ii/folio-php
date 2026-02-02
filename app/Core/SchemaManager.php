<?php
namespace App\Core;

use PDO;

class SchemaManager
{
    private PDO $db;
    private string $schemaPath;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->schemaPath = __DIR__ . '/../../database/schemas/';
    }

    // بررسی وضعیت (گزارش می‌دهد که چه چیزی کم است)
    public function checkSyncStatus(): array
    {
        $report = [];
        $files = glob($this->schemaPath . '*.php');

        foreach ($files as $file) {
            $schema = require $file;
            $table = $schema['table_name'];
            $cols = $schema['columns'];

            // 1. آیا جدول وجود دارد؟
            if (!$this->tableExists($table)) {
                $report[] = [
                    'type' => 'missing_table',
                    'table' => $table,
                    'message' => "Table '$table' does not exist."
                ];
                continue; // وقتی جدول نیست، ستون‌ها را چک نکن
            }

            // 2. آیا ستون‌ها وجود دارند؟
            $existingCols = $this->getColumns($table);
            foreach ($cols as $colName => $definition) {
                if (!in_array(strtolower($colName), $existingCols)) {
                    $report[] = [
                        'type' => 'missing_column',
                        'table' => $table,
                        'column' => $colName,
                        'definition' => $definition,
                        'message' => "Column '$colName' missing in '$table'."
                    ];
                }
            }
        }

        return $report;
    }

    // اجرای همگام‌سازی (تغییرات را اعمال می‌کند)
    public function sync(): array
    {
        $logs = [];
        $files = glob($this->schemaPath . '*.php');

        foreach ($files as $file) {
            $schema = require $file;
            $table = $schema['table_name'];
            $cols = $schema['columns'];

            // 1. ساخت جدول اگر نباشد
            if (!$this->tableExists($table)) {
                $colDefs = [];
                foreach ($cols as $name => $def) {
                    $colDefs[] = "$name $def";
                }
                $sql = "CREATE TABLE $table (" . implode(', ', $colDefs) . ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
                $this->db->exec($sql);
                $logs[] = "✅ Created table: $table";
            } 
            else {
                // 2. اضافه کردن ستون‌های جدید
                $existingCols = $this->getColumns($table);
                foreach ($cols as $colName => $def) {
                    if (!in_array(strtolower($colName), $existingCols)) {
                        $sql = "ALTER TABLE $table ADD COLUMN $colName $def";
                        $this->db->exec($sql);
                        $logs[] = "✅ Added column '$colName' to '$table'";
                    }
                }
            }
        }

        if (empty($logs)) {
            $logs[] = "✨ Database is already up to date.";
        }

        return $logs;
    }

    // توابع کمکی
    private function tableExists(string $table): bool
    {
        try {
            $result = $this->db->query("SELECT 1 FROM $table LIMIT 1");
            return $result !== false;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function getColumns(string $table): array
    {
        $stmt = $this->db->query("DESCRIBE $table");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}