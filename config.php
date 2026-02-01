<?php
declare(strict_types=1);

return [
    // تنظیم محیط پروژه: 'development' یا 'production'
    'APP_ENV' => getenv('APP_ENV') ?: 'development', // پیش‌فرض روی لوکال دولوپمنت باشد
    
    'DB_HOST' => getenv('DB_HOST') ?: '127.0.0.1',
    'DB_PORT' => getenv('DB_PORT') ? (int)getenv('DB_PORT') : 3306,
    'DB_NAME' => getenv('DB_NAME') ?: 'personal-cms',
    'DB_USER' => getenv('DB_USER') ?: 'root',
    'DB_PASS' => getenv('DB_PASS') ?: 'REDACTED_DB_PASS',
];