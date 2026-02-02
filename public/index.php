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

// تنظیم اتولودر (Autoloader)
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;
    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});

// تنظیمات خطا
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

Security::startSecureSession();
$router = new Router();

// --- روت‌های عمومی ---
$router->get('/', function () {
    $pModel = new \App\Models\Project();
    $sModel = new \App\Models\Setting();

    $projects = $pModel->getAll();
    $settings = $sModel->getAll();

    $view = __DIR__ . '/../portfolio.php';
    if (is_file($view)) require $view;
});

$router->get('/sitemap.xml', function () {
    (new SeoController())->sitemap();
});
$router->get('/robots.txt', function () {
    (new SeoController())->robots();
});

// --- روت‌های ادمین ---

// لاگین هوشمند
$router->get('/admin/login', function () {
    if (!empty($_SESSION['admin_id'])) {
        header('Location: /admin/projects');
        exit;
    }
    require __DIR__ . '/../app/Views/auth/login.php';
});

$router->post('/admin/login', function () {
    $controller = new AuthController();
    $result = $controller->login($_POST);
    if (!$result['success']) {
        $_SESSION['flash_error'] = $result['message'];
        header('Location: /admin/login');
        return;
    }
    header('Location: /admin/projects');
});

$router->post('/admin/logout', function () {
    (new AuthController())->logout();
    header('Location: /admin/login');
});

// مدیریت پروژه‌ها
$router->get('/admin/projects', function () {
    (new AdminProjectController())->index();
}, 'auth');

// نمایش فرم ایجاد
$router->get('/admin/projects/create', function () {
    (new AdminProjectController())->create();
}, 'auth');

// >>> اصلاح مهم: ثبت فرم ایجاد <<<
// قبلا این خط /admin/projects بود که باعث ارور 404 میشد
$router->post('/admin/projects/create', function () {
    (new AdminProjectController())->create();
}, 'auth');

// ویرایش
$router->get('/admin/projects/edit/{id}', function ($p) {
    (new AdminProjectController())->edit($p);
}, 'auth');

$router->post('/admin/projects/edit/{id}', function ($p) {
    (new AdminProjectController())->update($p);
}, 'auth');

// حذف
$router->post('/admin/projects/delete/{id}', function ($p) {
    (new AdminProjectController())->delete($p);
}, 'auth');

// تنظیمات سایت
$router->get('/admin/settings', function () {
    (new AdminSettingController())->index();
}, 'auth');

$router->post('/admin/settings', function () {
    (new AdminSettingController())->update();
}, 'auth');

$router->get('/project/{slug}', function (array $params) {
    (new FrontController())->show($params);
});

// روت API آنالیتیکس (POST)
$router->post('/api/analytics', function () {
    (new AnalyticsController())->track();
});

$router->get('/admin/visitor/{uuid}', function ($params) {
    (new AdminProjectController())->visitorDetails($params);
}, 'auth');
$router->get('/admin/database', function () { 
    (new AdminDatabaseController())->index(); 
}, 'auth');

$router->post('/admin/database', function () { 
    (new AdminDatabaseController())->index(); 
}, 'auth');
// اجرای روتر
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
