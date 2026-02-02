<?php
namespace App\Core;

class Env
{
    /**
     * بارگذاری فایل .env و انتقال متغیرها به $_ENV و $_SERVER
     */
    public static function load(string $path): void
    {
        if (!file_exists($path)) {
            return;
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            // نادیده گرفتن کامنت‌ها
            if (str_starts_with(trim($line), '#')) {
                continue;
            }

            // جدا کردن کلید و مقدار
            if (str_contains($line, '=')) {
                list($name, $value) = explode('=', $line, 2);
                $name = trim($name);
                $value = trim($value);

                // حذف کوتیشن‌های احتمالی دور مقدار
                $value = trim($value, "\"'");

                // ذخیره در متغیرهای محیطی PHP
                if (!array_key_exists($name, $_SERVER) && !array_key_exists($name, $_ENV)) {
                    putenv(sprintf('%s=%s', $name, $value));
                    $_ENV[$name] = $value;
                    $_SERVER[$name] = $value;
                }
            }
        }
    }
}