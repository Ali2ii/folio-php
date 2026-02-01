<?php
declare(strict_types=1);

namespace App\Core;

final class Security
{
    public static function startSecureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            
            // تشخیص اینکه آیا روی HTTPS هستیم یا نه
            $https = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on';
            
            // تشخیص اینکه آیا روی لوکال هاست هستیم (برای توسعه)
            $host = $_SERVER['HTTP_HOST'] ?? '';
            $isLocal = str_contains($host, 'localhost') || str_contains($host, '127.0.0.1');

            // اگر روی لوکال بودیم، کوکی Secure اجباری نیست
            // اما اگر روی هاست واقعی بودیم، حتما باید Secure باشد
            $secureCookie = $https || !$isLocal;

            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'domain' => '', 
                'secure' => $secureCookie, // تنظیم هوشمند
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
            session_start();
        }
    }

    public static function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function validateCsrfToken(?string $token): bool
    {
        if (empty($token) || empty($_SESSION['csrf_token'])) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }

    public static function e($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}