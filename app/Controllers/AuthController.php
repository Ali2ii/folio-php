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
        // اگر قبلاً لاگین کرده، بفرستش داشبورد
        if (!empty($_SESSION['admin_id'])) {
            header('Location: ' . App::url('admin/projects'));
            exit;
        }

        // پردازش فرم لاگین
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $csrf = $_POST['csrf'] ?? '';
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';

            // 1. بررسی توکن امنیتی (نام متد اصلاح شد)
            if (!Security::validateCsrfToken($csrf)) {
                $_SESSION['flash_error'] = 'Invalid Security Token (CSRF). Reload page.';
                header('Location: ' . App::url('admin/login'));
                exit;
            }

            // 2. بررسی دیتابیس
            $db = Database::getInstance();
            $stmt = $db->prepare('SELECT * FROM admins WHERE username = :u LIMIT 1');
            $stmt->execute([':u' => $username]);
            $admin = $stmt->fetch();

            // 3. بررسی رمز عبور
            if ($admin && password_verify($password, $admin['password_hash'])) {
                // موفقیت
                session_regenerate_id(true); // جلوگیری از Session Fixation
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['flash_success'] = 'Welcome back, Commander.';
                
                header('Location: ' . App::url('admin/projects'));
                exit;
            } else {
                // شکست
                // تاخیر مصنوعی برای جلوگیری از Brute-force
                usleep(300000); // 0.3 ثانیه
                $_SESSION['flash_error'] = 'Invalid username or password.';
                header('Location: ' . App::url('admin/login'));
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