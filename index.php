<?php
declare(strict_types=1);

// نمایش خطاها برای اطمینان از کارکرد صحیح
ini_set('display_errors', '1');
error_reporting(E_ALL);

// تنظیم Autoloader برای پیدا کردن کلاس‌ها
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/app/'; // مسیر پوشه app در ریشه
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;
    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});

use App\Core\Router;
use App\Models\Project;

$router = new Router();

// روت اصلی سایت
$router->get('/', function () {
    // ۱. گرفتن اطلاعات از دیتابیس
    $model = new Project();
    $projects = $model->getAll();
    
    // ۲. فراخوانی فایل ظاهر سایت که در مرحله ۱ تغییر نام دادید
    $viewPath = __DIR__ . '/portfolio.php';
    
    if (is_file($viewPath)) {
        require $viewPath;
    } else {
        echo "خطا: فایل portfolio.php پیدا نشد!";
    }
});

// اجرای مسیریاب
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');