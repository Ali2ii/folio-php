<?php

declare(strict_types=1);

// >>> بخش هوشمند برای سازگاری همزمان لوکال و هاست <<<
if (php_sapi_name() === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $file = __DIR__ . $path;
    if (is_file($file)) {
        return false;
    }
}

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
use App\Controllers\MobileApiController; // اضافه کردن این خط برای تمیزی کد
use App\Controllers\Api\V1\ConnectionController; // <--- این خط را اضافه کنید

// 1. تنظیم اتولودر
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

// 3. اعمال هدرهای امنیتی
Security::setGlobalHeaders();

// 4. تنظیمات خطا (بر اساس محیط)
if (($_ENV['APP_ENV'] ?? 'production') === 'development') {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(0);
}

// ✅ CORS: only reflect explicitly allowed origins
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    Security::setCorsHeaders();
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
    header("Access-Control-Allow-Headers: Content-Type, X-API-KEY, Authorization");
    http_response_code(200);
    exit;
}

// 5. شروع سیستم
Security::startSecureSession();
$router = new Router();

// ==========================================
// تعریف تمام روت‌ها (Routes)
// ==========================================

// --- صفحه اصلی ---
$router->get('/', function () {
    $pModel = new \App\Models\Project();
    $sModel = new \App\Models\Setting();

    $projects = $pModel->getAll();
    $settings = $sModel->getAll();

    $view = __DIR__ . '/../portfolio.php';
    if (is_file($view)) require $view;
});

// --- پروژه تکی ---
$router->get('/project/{slug}', function (array $params) {
    (new FrontController())->show($params);
});

// --- سئو ---
$router->get('/sitemap.xml', function () {
    (new SeoController())->sitemap();
});
$router->get('/robots.txt', function () {
    (new SeoController())->robots();
});

// --- API ---
$router->post('/api/analytics', function () {
    (new AnalyticsController())->track();
});

// --- ادمین (Admin) ---
$router->get('/admin', function () {
    header('Location: /admin/dashboard');
    exit;
});

// لاگین و خروج ادمین وب
$router->get('/admin/login', function () {
    if (!empty($_SESSION['admin_id'])) {
        header('Location: /admin/dashboard');
        exit;
    }
    require __DIR__ . '/../app/Views/auth/login.php';
});
$router->post('/admin/login', function () {
    (new AuthController())->login();
});
$router->post('/admin/logout', function () {
    (new AuthController())->logout();
});

// داشبورد و پروژه‌ها
$router->get('/admin/dashboard', function () {
    (new AdminProjectController())->index();
}, 'auth');
$router->get('/admin/projects', function () {
    (new AdminProjectController())->index();
}, 'auth');
$router->get('/admin/projects/create', function () {
    (new AdminProjectController())->create();
}, 'auth');
$router->post('/admin/projects/create', function () {
    (new AdminProjectController())->create();
}, 'auth');
$router->get('/admin/projects/edit/{id}', function ($params) {
    (new AdminProjectController())->edit($params);
}, 'auth');
$router->post('/admin/projects/edit/{id}', function ($params) {
    (new AdminProjectController())->update($params);
}, 'auth');
$router->post('/admin/projects/delete/{id}', function ($params) {
    (new AdminProjectController())->delete($params);
}, 'auth');

// سایر بخش‌های ادمین
$router->get('/admin/visitors', function () {
    (new AdminProjectController())->allVisitors();
}, 'auth');
$router->get('/admin/visitor/{uuid}', function ($params) {
    (new AdminProjectController())->visitorDetails($params);
}, 'auth');
$router->get('/admin/database', function () {
    (new AdminDatabaseController())->index();
}, 'auth');
$router->post('/admin/database', function () {
    (new AdminDatabaseController())->index();
}, 'auth');
$router->get('/admin/settings', function () {
    (new AdminSettingController())->index();
}, 'auth');
$router->post('/admin/settings', function () {
    (new AdminSettingController())->index();
}, 'auth');
$router->get('/admin/security-logs', function () {
    (new \App\Controllers\AdminAuditController())->index();
}, 'auth');


// ==========================================
// 🦅 روت‌های API اتاق فرمان (EAGLE EYE) 🦅
// ==========================================

// 1. لاگین اپلیکیشن (حیاتی - این بخش گم شده بود)
$router->post('/api/mobile/login', function () {
    (new MobileApiController())->login();
});

// 2. آمار کلی (داشبورد)
$router->get('/api/mobile/stats', function () {
    (new MobileApiController())->getStats();
});

// 3. لیست لاگ‌های امنیتی
$router->get('/api/mobile/logs', function () {
    (new MobileApiController())->getLogs();
});

// 4. ترافیک زنده (رادار)
$router->get('/api/mobile/live-traffic', function () {
    (new MobileApiController())->liveTraffic();
});

// 5. مسدودسازی IP
$router->post('/api/mobile/block-ip', function () {
    (new MobileApiController())->blockIp();
});
$router->get('/api/v1/connection', [new ConnectionController(), 'index']);

// ==========================================
// اجرای نهایی (Dispatch)
// ==========================================

try {
    // اجرای روتر
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
} catch (\Throwable $e) {
    \App\Core\Logger::error($e);

    // تشخیص درخواست API
    $isApi = strpos($_SERVER['REQUEST_URI'] ?? '', '/api/') !== false;

    if ($isApi) {
        // بازگرداندن خطای JSON تمیز برای ریکت
        header('Content-Type: application/json');
        http_response_code(500);

        $errorPayload = [
            'status' => 'error',
            'message' => 'Internal Server Error',
        ];

        if (($_ENV['APP_ENV'] ?? 'production') === 'development') {
            $errorPayload = [
                'status' => 'error',
                'message' => $e->getMessage(),
                'file' => basename($e->getFile()),
                'line' => $e->getLine(),
            ];
        }

        echo json_encode($errorPayload);
        exit;
    }

    // نمایش خطای HTML برای محیط وب (کد قبلی شما)
    if (($_ENV['APP_ENV'] ?? 'production') === 'development') {
        echo "<div style='background:#fef2f2; color:#991b1b; padding:20px; font-family:monospace; border:2px solid #ef4444; margin:20px; direction:ltr; text-align:left;'>";
        echo "<strong>🚨 Error:</strong> " . $e->getMessage() . "<br>";
        echo "<small>in " . $e->getFile() . ":" . $e->getLine() . "</small>";
        echo "<pre style='margin-top:10px; overflow:auto;'>" . $e->getTraceAsString() . "</pre>";
        echo "</div>";
    } else {
        http_response_code(500);
        require __DIR__ . '/../app/Views/errors/500.php';
    }
}
