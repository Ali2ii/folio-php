<?php
return [
    'table_name' => 'security_audit_logs',
    'columns' => [
        'id' => 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY',
        'event_type' => 'VARCHAR(50) NOT NULL',
        'ip_address' => 'VARCHAR(45) NOT NULL',
        'user_agent' => 'TEXT NULL',
        'country_code' => "VARCHAR(5) DEFAULT 'XX'",
        'input_payload' => 'JSON NULL',
        'request_headers' => 'JSON NULL',
        'severity' => "ENUM('INFO', 'WARNING', 'CRITICAL') DEFAULT 'INFO'",
        'created_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
    ]
];