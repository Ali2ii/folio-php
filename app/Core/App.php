<?php
declare(strict_types=1);

namespace App\Core;

final class App
{
    public static function boot(): void
    {
        // تنظیمات نمایش خطا (در هاست واقعی 0 باشد)
        ini_set('display_errors', '0'); 
        ini_set('log_errors', '1');
        error_reporting(E_ALL);

        // هدرهای امنیتی
        header("X-Frame-Options: DENY");
        header("X-Content-Type-Options: nosniff");
        header("X-XSS-Protection: 1; mode=block");
        header("Referrer-Policy: strict-origin-when-cross-origin");

        // اتولودر کلاس‌ها
        spl_autoload_register(function (string $class): void {
            $prefix = 'App\\';
            $baseDir = __DIR__ . '/../';
            if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;
            $relative = substr($class, strlen($prefix));
            $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
            if (is_file($file)) require $file;
        });

        Security::startSecureSession();
    }

    // تابع کمکی برای ساخت آدرس صحیح در لوکال و هاست
    public static function url(string $path = ''): string
    {
        $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
        $scriptDir = dirname($scriptName);
        
        // حذف اسلش اضافه آخر مسیر
        $base = rtrim($scriptDir, '/');
        
        // ترکیب آدرس پایه با مسیر درخواستی
        return $base . '/' . ltrim($path, '/');
    }
}