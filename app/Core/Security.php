<?php
namespace App\Core;

class Security
{
    public static function startSecureSession(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            ini_set('session.cookie_httponly', '1');
            
            ini_set('session.use_only_cookies', '1');
            
            ini_set('session.cookie_samesite', 'Strict');

            // Trust proxy-terminated HTTPS.
            $isHttps = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ||
                       (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

            if ($isHttps) {
                ini_set('session.cookie_secure', '1');
            }

            session_start();
        }
    }

    public static function setGlobalHeaders(): void
    {
        // Baseline browser hardening; HSTS is added only when the request is HTTPS.
        header("X-Frame-Options: DENY");

        header("X-Content-Type-Options: nosniff");

        header("X-XSS-Protection: 1; mode=block");

        header("Referrer-Policy: strict-origin-when-cross-origin");

        // Trust proxy-terminated HTTPS.
        $isHttps = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ||
                   (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

        if ($isHttps) {
            header("Strict-Transport-Security: max-age=31536000; includeSubDomains");
        }
        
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

    public static function generateCsrfToken(): string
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

    public static function e($string): string
    {
        return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
    }
}