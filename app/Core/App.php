<?php
declare(strict_types=1);

namespace App\Core;

final class App
{
    // ... (متد boot همان قبلی بماند) ...
    public static function boot(): void
    {
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
        error_reporting(E_ALL);
        Security::startSecureSession();
    }

    /**
     * تولید آدرس هوشمند (سازگار با لوکال و هاست)
     */
    public static function url(string $path = ''): string
    {
        // 1. تشخیص آدرس پایه از روی مکان اجرای اسکریپت
        // این خط شاه‌کلید ماست: dirname($_SERVER['SCRIPT_NAME'])
        // در لوکال خروجی می‌دهد: /my-project/public
        // در هاست خروجی می‌دهد: / (یا خالی)
        $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
        
        // تمیزکاری اسلش‌ها
        $baseUrl = rtrim(str_replace('\\', '/', $scriptDir), '/');
        
        // اگر آدرس ورودی با http شروع شده، دست نزن
        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return $baseUrl . '/' . ltrim($path, '/');
    }

    /**
     * اصلاح مسیر تصاویر (برای حل مشکل public اضافه)
     */
    public static function image(string $path): string
    {
        if (empty($path)) return '';
        if (str_starts_with($path, 'http')) return $path;

        // حذف /public های احتمالی از آدرس ذخیره شده در دیتابیس
        $cleanPath = str_replace(['/public/public/', '/public/'], '/', $path);
        
        // استفاده از url() برای ساخت آدرس نهایی و صحیح
        return self::url($cleanPath);
    }
}