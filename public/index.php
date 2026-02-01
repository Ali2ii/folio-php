<?php
declare(strict_types=1);

use App\Core\Router;
use App\Core\Security;
use App\Controllers\AuthController;
use App\Controllers\AdminProjectController;
use App\Controllers\FrontController;

// تنظیم اتولودر (Autoloader)
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;
    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});

// شروع نشست امن
Security::startSecureSession();

// ساخت نمونه از روتر
$router = new Router();

// --- روت‌های عمومی ---

// صفحه اصلی
$router->get('/', function () {
    $model = new \App\Models\Project();
    $projects = $model->getAll();
    
    // اگر فایل home.php ساخته‌اید از آن استفاده کنید، وگرنه portfolio.php
    $view = __DIR__ . '/../portfolio.php'; 
    if (is_file($view)) {
        require $view;
    } else {
        echo "Error: portfolio.php not found.";
    }
});

// صفحه جزئیات پروژه
$router->get('/project/{id}', function (array $params) {
    $controller = new FrontController();
    $controller->show($params);
});

// --- روت‌های ادمین ---

// صفحه لاگین
$router->get('/admin/login', function () {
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

// مدیریت پروژه‌ها (داشبورد)
$router->get('/admin/projects', function () { 
    (new AdminProjectController())->index(); 
});

// ایجاد پروژه
$router->get('/admin/projects/create', function () { 
    (new AdminProjectController())->create(); 
});
$router->post('/admin/projects', function () { 
    (new AdminProjectController())->create(); 
});

// ویرایش پروژه
$router->get('/admin/projects/edit/{id}', function ($p) { 
    (new AdminProjectController())->edit($p); 
});
$router->post('/admin/projects/edit/{id}', function ($p) { 
    (new AdminProjectController())->update($p); 
});

// حذف پروژه
$router->post('/admin/projects/delete/{id}', function ($p) { 
    (new AdminProjectController())->delete($p); 
});

// اجرای نهایی روتر
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');