<?php

return [
    'DB_HOST' => $_ENV['DB_HOST'] ?? '127.0.0.1',
    'DB_PORT' => $_ENV['DB_PORT'] ?? 3306,
    'DB_NAME' => $_ENV['DB_NAME'] ?? 'portfolio',
    'DB_USER' => $_ENV['DB_USER'] ?? 'root',
    'DB_PASS' => $_ENV['DB_PASS'] ?? '',
    'APP_ENV' => $_ENV['APP_ENV'] ?? 'production',
    'APP_DEBUG' => $_ENV['APP_DEBUG'] ?? false,
];