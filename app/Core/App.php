<?php
declare(strict_types=1);

namespace App\Core;

final class App
{
    public static function boot(): void
    {
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
        error_reporting(E_ALL);
        Security::startSecureSession();
    }

    public static function url(string $path = ''): string
    {
        $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
        
        $baseUrl = rtrim(str_replace('\\', '/', $scriptDir), '/');
        
        if (str_starts_with($path, 'http')) {
            return $path;
        }

        return $baseUrl . '/' . ltrim($path, '/');
    }

    public static function image(string $path): string
    {
        if (empty($path)) return '';
        if (str_starts_with($path, 'http')) return $path;

        // Normalize legacy /public prefixes from different deployment layouts.
        $cleanPath = str_replace(['/public/public/', '/public/'], '/', $path);
        
        return self::url($cleanPath);
    }
}