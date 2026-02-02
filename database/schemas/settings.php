<?php
return [
    'table_name' => 'settings',
    'columns' => [
        'id' => 'INT AUTO_INCREMENT PRIMARY KEY',
        'setting_key' => 'VARCHAR(50) NOT NULL UNIQUE',
        'setting_value' => 'TEXT',
        'created_at' => 'DATETIME DEFAULT CURRENT_TIMESTAMP',
        'updated_at' => 'DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
    ]
];