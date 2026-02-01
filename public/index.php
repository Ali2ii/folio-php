<?php
declare(strict_types=1);

use App\Core\Router;
use App\Core\Security;
use App\Controllers\AuthController;
use App\Controllers\AdminProjectController;
use App\Controllers\FrontController;
use App\Controllers\AdminSettingController;
use App\Controllers\SeoController;

// تنظیم اتولودر (Autoloader)
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;
    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});

// تنظیمات خطا (Production/Development)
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

// شروع نشست امن
Security::startSecureSession();

// ساخت نمونه از روتر
$router = new Router();

// --- روت‌های عمومی ---

// صفحه اصلی
$router->get('/', function () {
    $pModel = new \App\Models\Project();
    $sModel = new \App\Models\Setting();
    
    $projects = $pModel->getAll();
    $settings = $sModel->getAll();
    
    $view = __DIR__ . '/../portfolio.php'; 
    if (is_file($view)) require $view;
});

// صفحه جزئیات پروژه
$router->get('/project/{id}', function (array $params) {
    $controller = new FrontController();
    $controller->show($params);
});

// روت‌های سئو
$router->get('/sitemap.xml', function () { (new SeoController())->sitemap(); });
$router->get('/robots.txt', function () { (new SeoController())->robots(); });

// --- روت‌های ادمین ---

// صفحه لاگین (هوشمند شده)
$router->get('/admin/login', function () {
    // اگر کاربر قبلاً لاگین کرده، او را به داشبورد بفرست
    if (!empty($_SESSION['admin_id'])) {
        header('Location: /admin/projects');
        exit;
    }
    require __DIR__ . '/../app/Views/auth/login.php';
});

// پردازش لاگین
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

// خروج
$router->post('/admin/logout', function () {
    (new AuthController())->logout();
    header('Location: /admin/login');
});

// مدیریت پروژه‌ها (با میدلور auth)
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

// تنظیمات سایت
$router->get('/admin/settings', function () { 
    (new AdminSettingController())->index(); 
}, 'auth');

$router->post('/admin/settings', function () { 
    (new AdminSettingController())->update(); 
}, 'auth');

// اجرای نهایی روتر
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');