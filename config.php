<?php
declare(strict_types=1);

return [
    'DB_HOST' => getenv('DB_HOST') !== false ? (string)getenv('DB_HOST') : '127.0.0.1',
    'DB_PORT' => getenv('DB_PORT') !== false ? (int)getenv('DB_PORT') : 3306,
    'DB_NAME' => getenv('DB_NAME') !== false ? (string)getenv('DB_NAME') : 'portfolio',
    'DB_USER' => getenv('DB_USER') !== false ? (string)getenv('DB_USER') : 'root',
    'DB_PASS' => getenv('DB_PASS') !== false ? (string)getenv('DB_PASS') : 'REDACTED_DB_PASS',
];
