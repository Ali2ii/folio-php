<?php
declare(strict_types=1);

use App\Core\Router;
use App\Core\Security;
use App\Controllers\AuthController;
use App\Controllers\AdminProjectController;
use App\Controllers\FrontController;
use App\Controllers\AdminSettingController;
use App\Controllers\SeoController;
use App\Controllers\AnalyticsController;
use App\Controllers\AdminDatabaseController;

// 1. تنظیم اتولودر
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;
    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});

// 2. تنظیمات خطا (Environment)
$config = [];
if (file_exists(__DIR__ . '/../config.php')) {
    $config = require __DIR__ . '/../config.php';
}

if (($config['APP_ENV'] ?? 'development') === 'production') {
    ini_set('display_errors', '0');
    error_reporting(0);
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

// 3. شروع سیستم
Security::startSecureSession();
$router = new Router();

// --- روت‌های عمومی (Public) ---
$router->get('/', function () {
    $pModel = new \App\Models\Project();
    $sModel = new \App\Models\Setting();

    $projects = $pModel->getAll();
    $settings = $sModel->getAll();

    $view = __DIR__ . '/../portfolio.php';
    if (is_file($view)) require $view;
});

// پروژه تکی
$router->get('/project/{slug}', function (array $params) {
    (new FrontController())->show($params);
});

// سئو
$router->get('/sitemap.xml', function () {
    (new SeoController())->sitemap();
});
$router->get('/robots.txt', function () {
    (new SeoController())->robots();
});

// API آنالیتیکس
$router->post('/api/analytics', function () {
    (new AnalyticsController())->track();
});

// --- روت‌های ادمین (Admin) ---

// لاگین (GET)
$router->get('/admin/login', function () {
    if (!empty($_SESSION['admin_id'])) {
        header('Location: /admin/projects');
        exit;
    }
    require __DIR__ . '/../app/Views/auth/login.php';
});

// لاگین (POST) - >>> اصلاح شده <<<
$router->post('/admin/login', function () {
    // اصلاح: متد login ورودی نمی‌گیرد و خودش ریدایرکت را انجام می‌دهد
    (new AuthController())->login();
});

// خروج
$router->post('/admin/logout', function () {
    (new AuthController())->logout();
    header('Location: /admin/login');
});

// داشبورد و مدیریت پروژه‌ها
$router->get('/admin/projects', function () {
    (new AdminProjectController())->index();
}, 'auth');

// ایجاد پروژه
$router->get('/admin/projects/create', function () {
    (new AdminProjectController())->create();
}, 'auth');

$router->post('/admin/projects/create', function () {
    (new AdminProjectController())->create();
}, 'auth');

// ویرایش پروژه
$router->get('/admin/projects/edit/{id}', function ($params) {
    (new AdminProjectController())->edit($params);
}, 'auth');

$router->post('/admin/projects/edit/{id}', function ($params) {
    (new AdminProjectController())->update($params);
}, 'auth');

// حذف پروژه
$router->post('/admin/projects/delete/{id}', function ($params) {
    (new AdminProjectController())->delete($params);
}, 'auth');

// صفحه تمام بازدیدکنندگان (جدید)
$router->get('/admin/visitors', function () {
    (new AdminProjectController())->allVisitors();
}, 'auth');

// جزئیات بازدیدکننده (آنالیتیکس)
$router->get('/admin/visitor/{uuid}', function ($params) {
    (new AdminProjectController())->visitorDetails($params);
}, 'auth');

// مدیریت دیتابیس (Sync)
$router->get('/admin/database', function () { 
    (new AdminDatabaseController())->index(); 
}, 'auth');

$router->post('/admin/database', function () { 
    (new AdminDatabaseController())->index(); 
}, 'auth');

// تنظیمات سایت (GET)
$router->get('/admin/settings', function () {
    (new AdminSettingController())->index();
}, 'auth');

// تنظیمات سایت (POST) - >>> اضافه شده (قبلاً نبود) <<<
$router->post('/admin/settings', function () {
    // متد index خودش POST را تشخیص می‌دهد و update را صدا می‌زند
    (new AdminSettingController())->index();
}, 'auth');


// 4. اجرای روتر
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');