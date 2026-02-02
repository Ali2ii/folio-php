<?php
declare(strict_types=1);

use App\Core\Router;
use App\Core\Security;
use App\Core\Env;
use App\Controllers\AuthController;
use App\Controllers\AdminProjectController;
use App\Controllers\FrontController;
use App\Controllers\AdminSettingController;
use App\Controllers\SeoController;
use App\Controllers\AnalyticsController;
use App\Controllers\AdminDatabaseController;

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;
    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});

// 2. لود کردن متغیرهای محیطی
Env::load(__DIR__ . '/../.env');

// >>> 3. اعمال هدرهای امنیتی (جدید) <<<
Security::setGlobalHeaders();

// 4. تنظیمات خطا
if (($_ENV['APP_ENV'] ?? 'production') === 'development') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

// 4. شروع سیستم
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

// ریدایرکت‌های هوشمند (برای جلوگیری از 404)
$router->get('/admin', function () {
    header('Location: /admin/dashboard');
    exit;
});

// لاگین (GET)
$router->get('/admin/login', function () {
    if (!empty($_SESSION['admin_id'])) {
        header('Location: /admin/dashboard'); // تغییر به داشبورد
        exit;
    }
    require __DIR__ . '/../app/Views/auth/login.php';
});

// لاگین (POST)
$router->post('/admin/login', function () {
    (new AuthController())->login();
});

// خروج
$router->post('/admin/logout', function () {
    (new AuthController())->logout();
});

// >>> داشبورد اصلی (این همان روتی است که گم شده بود) <<<
$router->get('/admin/dashboard', function () {
    (new AdminProjectController())->index();
}, 'auth');

// برای سازگاری با لینک‌های قدیمی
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

// بازدیدکنندگان
$router->get('/admin/visitors', function () {
    (new AdminProjectController())->allVisitors();
}, 'auth');

$router->get('/admin/visitor/{uuid}', function ($params) {
    (new AdminProjectController())->visitorDetails($params);
}, 'auth');

// مدیریت دیتابیس
$router->get('/admin/database', function () { 
    (new AdminDatabaseController())->index(); 
}, 'auth');

$router->post('/admin/database', function () { 
    (new AdminDatabaseController())->index(); 
}, 'auth');

// تنظیمات سایت
$router->get('/admin/settings', function () {
    (new AdminSettingController())->index();
}, 'auth');

$router->post('/admin/settings', function () {
    (new AdminSettingController())->index();
}, 'auth');

$router->get('/', function () {
    $pModel = new \App\Models\Project();
    $sModel = new \App\Models\Setting();

    $projects = $pModel->getAll();
    $settings = $sModel->getAll();

    $view = __DIR__ . '/../portfolio.php';
    if (is_file($view)) require $view;
});


// 4. اجرای روتر
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
