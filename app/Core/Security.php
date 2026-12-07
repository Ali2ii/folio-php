<?php
namespace App\Core;

class Security
{
    /**
     * شروع نشست امن با تنظیمات سخت‌گیرانه
     */
    public static function startSecureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            // جلوگیری از دسترسی جاوااسکریپت به کوکی (ضد XSS)
            ini_set('session.cookie_httponly', '1');
            
            // جلوگیری از استفاده از ID سشن در URL
            ini_set('session.use_only_cookies', '1');
            
            // جلوگیری از ارسال کوکی در درخواست‌های کراس-سایت (ضد CSRF)
            ini_set('session.cookie_samesite', 'Strict');

            // اگر روی HTTPS هستید یا پروکسی (Render) آن را به عنوان HTTPS ارسال کرده، کوکی را فقط روی HTTPS بفرست (Secure)
            $isHttps = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ||
                       (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

            if ($isHttps) {
                ini_set('session.cookie_secure', '1');
            }

            session_start();
        }
    }

    /**
     * اعمال هدرهای امنیتی HTTP
     */
    public static function setGlobalHeaders(): void
    {
        // 1. جلوگیری از نمایش سایت داخل Iframe (ضد Clickjacking)
        header("X-Frame-Options: DENY");

        // 2. جلوگیری از حدس زدن نوع فایل توسط مرورگر (ضد آپلود فایل مخفی)
        header("X-Content-Type-Options: nosniff");

        // 3. فعال‌سازی فیلتر XSS در مرورگرهای قدیمی
        header("X-XSS-Protection: 1; mode=block");

        // 4. کنترل اطلاعات ارسالی به سایت‌های دیگر (Referrer)
        header("Referrer-Policy: strict-origin-when-cross-origin");

        // 5. اگر روی HTTPS هستید، HSTS را فعال کن (اجبار به استفاده از HTTPS)
        $isHttps = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ||
                   (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

        if ($isHttps) {
            header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
        }
        
        // 6. بستن دسترسی به ویژگی‌های حساس مرورگر
        header("Permissions-Policy: geolocation=(), camera=(), microphone=()");
    }

    /**
     * Return the list of origins allowed to make cross-origin requests.
     */
    public static function allowedOrigins(): array
    {
        $configured = (string)($_ENV['CORS_ALLOWED_ORIGINS'] ?? '');
        $origins = array_values(array_filter(array_map('trim', explode(',', $configured))));

        return $origins ?: ['http://localhost:3000'];
    }

    /**
     * Send CORS headers only when the request origin is explicitly allowed.
     */
    public static function setCorsHeaders(): void
    {
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';

        if ($origin === '' || !in_array($origin, self::allowedOrigins(), true)) {
            return;
        }

        header('Access-Control-Allow-Origin: ' . $origin);
        header('Vary: Origin');
        header('Access-Control-Allow-Credentials: true');
    }

    /**
     * تولید توکن CSRF
     */
    public static function generateCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * اعتبارسنجی توکن CSRF
     */
    public static function validateCsrfToken(?string $token): bool
    {
        if (empty($token) || empty($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * ایمن‌سازی خروجی‌ها (ضد XSS)
     */
    public static function e($string): string
    {
        return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
    }
}