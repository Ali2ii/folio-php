<?php
declare(strict_types=1);

namespace App\Core;

class Security
{
    // شروع امن سشن
    public static function startSecureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            // تنظیمات امنیتی کوکی
            ini_set('session.cookie_httponly', '1');
            ini_set('session.use_only_cookies', '1');
            // در لوکال‌هاست این خط ممکن است باعث مشکل شود، پس فعلا کامنت است
            // ini_set('session.cookie_secure', '1'); 
            
            session_start();
        }
    }

    // تولید توکن CSRF
    public static function generateCsrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) {
            self::startSecureSession();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    // اعتبارسنجی توکن
    public static function validateCsrfToken(?string $token): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            self::startSecureSession();
        }
        if (empty($token) || empty($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    // ایمن‌سازی خروجی (XSS)
    public static function e(?string $string): string
    {
        return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
    }
}