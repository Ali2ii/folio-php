<?php
declare(strict_types=1);

use App\Core\Router;
use App\Core\Security;
use App\Controllers\AuthController;
use App\Controllers\AdminProjectController;
use App\Controllers\FrontController;
use App\Controllers\AdminSettingController;
use App\Controllers\SeoController;

// Autoloader
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;
    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});

// 1. تنظیمات خطا بر اساس محیط (APP_ENV)
$config = require __DIR__ . '/../config.php';
if (($config['APP_ENV'] ?? 'development') === 'production') {
    ini_set('display_errors', '0');
    error_reporting(0); // یا E_ALL & ~E_DEPRECATED برای لاگ
} else {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
}

Security::startSecureSession();
$router = new Router();

$router->get('/', function () {
    $pModel = new \App\Models\Project();
    $sModel = new \App\Models\Setting();
    
    $projects = $pModel->getAll();
    $settings = $sModel->getAll(); // دریافت تنظیمات
    
    $view = __DIR__ . '/../portfolio.php'; 
    if (is_file($view)) require $view;
});

$router->get('/project/{id}', function ($params) {
    (new FrontController())->show($params);
});

// --- روت‌های احراز هویت ---
$router->get('/admin/login', function () { require __DIR__ . '/../app/Views/auth/login.php'; });
$router->post('/admin/login', function () {
    $res = (new AuthController())->login($_POST);
    if (!$res['success']) {
        $_SESSION['flash_error'] = $res['message'];
        header('Location: /admin/login');
        return;
    }
    header('Location: /admin/projects');
});
$router->post('/admin/logout', function () {
    (new AuthController())->logout();
    header('Location: /admin/login');
});

$router->get('/admin/settings', function () { 
    (new AdminSettingController())->index(); 
}, 'auth');

$router->post('/admin/settings', function () { 
    (new AdminSettingController())->update(); 
}, 'auth');

// --- روت‌های ادمین (با میدلور 'auth') ---
// پارامتر سوم 'auth' باعث می‌شود روتر چک کند کاربر لاگین است یا نه

$router->get('/admin/projects', function () { 
    (new AdminProjectController())->index(); 
}, 'auth');

$router->get('/admin/projects/create', function () { 
    (new AdminProjectController())->create(); 
}, 'auth');

$router->post('/admin/projects', function () { 
    (new AdminProjectController())->create(); 
}, 'auth');

$router->get('/admin/projects/edit/{id}', function ($p) { 
    (new AdminProjectController())->edit($p); 
}, 'auth');

$router->post('/admin/projects/edit/{id}', function ($p) { 
    (new AdminProjectController())->update($p); 
}, 'auth');

$router->post('/admin/projects/delete/{id}', function ($p) { 
    (new AdminProjectController())->delete($p); 
}, 'auth');

$router->get('/sitemap.xml', function () { (new SeoController())->sitemap(); });
$router->get('/robots.txt', function () { (new SeoController())->robots(); });
// اجرا
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');