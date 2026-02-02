<?php
return [
    'table_name' => 'analytics',
    'columns' => [
        'id' => 'INT AUTO_INCREMENT PRIMARY KEY',
        'visitor_uuid' => 'VARCHAR(64) NOT NULL',
        'page_url' => 'VARCHAR(255) NOT NULL', // نام استاندارد شده
        'referrer' => 'VARCHAR(255) DEFAULT NULL',
        'ip_address' => 'VARCHAR(45) DEFAULT NULL',
        'user_agent' => 'VARCHAR(255) DEFAULT NULL',
        'device_type' => "VARCHAR(20) DEFAULT 'desktop'",
        'country' => 'VARCHAR(50) DEFAULT NULL',
        'city' => 'VARCHAR(50) DEFAULT NULL',
        'duration' => 'INT DEFAULT 0',

        // >>> این ستون جدید است: <<<
        'last_seen' => 'DATETIME DEFAULT CURRENT_TIMESTAMP',

        'created_at' => 'DATETIME DEFAULT CURRENT_TIMESTAMP'
    ]
];
