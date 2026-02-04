<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\Security;
use App\Core\App; // اضافه کردن کلاس App برای آدرس‌دهی

class AuthController
{
    public function login(): void
    {
        if (!empty($_SESSION['admin_id'])) {
            header('Location: /admin/projects');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // 0. >>> نگهبان: بررسی بلاک بودن <<<
            $limiter = new \App\Core\RateLimiter();

            if ($limiter->isBlocked()) {
                $wait = ceil($limiter->remainingTime() / 60);
                $_SESSION['flash_error'] = "Too many failed attempts. Try again in $wait minutes.";
                header('Location: /admin/login');
                exit;
            }

            $csrf = $_POST['csrf'] ?? '';
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            if (!Security::validateCsrfToken($csrf)) {
                $_SESSION['flash_error'] = 'Invalid Security Token.';
                header('Location: /admin/login');
                exit;
            }

            $db = Database::getInstance();
            $stmt = $db->prepare('SELECT * FROM admins WHERE username = :u LIMIT 1');
            $stmt->execute([':u' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                // موفقیت: پاک کردن سابقه بلاک
                $limiter->clear();

                session_regenerate_id(true);
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                header('Location: /admin/projects');
                exit;
            } else {
                // کد قبلی RateLimiter سر جای خودش بماند
                $limiter->hit();

                // >>> اضافه شده: ثبت در سیستم امنیتی <<<
                (new \App\Core\SecurityAuditor())->logEvent(
                    'LOGIN_FAILED',
                    'WARNING',
                    $_POST // نگران نباشید، پسورد در کلاس Auditor سانسور می‌شود
                );

                $_SESSION['flash_error'] = 'Invalid username or password.';
                header('Location: /admin/login');
                exit;
            }
        }
    }

    public function logout(): void
    {
        // خروج فقط با متد POST برای امنیت
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf'] ?? '';
            if (Security::validateCsrfToken($csrf)) {
                session_destroy();
                // شروع سشن جدید برای نمایش پیام
                Security::startSecureSession();
                $_SESSION['flash_success'] = 'Logged out successfully.';
                header('Location: ' . App::url('admin/login'));
                exit;
            }
        }

        // اگر درخواست GET بود یا CSRF غلط بود
        header('Location: ' . App::url('admin/login'));
        exit;
    }
}
