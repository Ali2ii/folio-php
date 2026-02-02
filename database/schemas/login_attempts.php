<?php
return [
    'table_name' => 'login_attempts',
    'columns' => [
        'id' => 'INT UNSIGNED AUTO_INCREMENT PRIMARY KEY',
        'ip_address' => 'VARCHAR(45) NOT NULL',
        'attempts' => 'INT DEFAULT 0',
        'last_attempt_at' => 'TIMESTAMP NULL',
        'locked_until' => 'TIMESTAMP NULL',
        'created_at' => 'TIMESTAMP DEFAULT CURRENT_TIMESTAMP'
    ]
];