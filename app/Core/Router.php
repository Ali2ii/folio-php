<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    // متد GET با پشتیبانی از میدلور (پارامتر سوم)
    public function get(string $pattern, callable $handler, ?string $middleware = null): void
    {
        $this->addRoute('GET', $pattern, $handler, $middleware);
    }

    // متد POST با پشتیبانی از میدلور
    public function post(string $pattern, callable $handler, ?string $middleware = null): void
    {
        $this->addRoute('POST', $pattern, $handler, $middleware);
    }

    // اضافه کردن مسیر به آرایه روت‌ها
    private function addRoute(string $method, string $pattern, callable $handler, ?string $middleware): void
    {
        $regex = $this->compilePattern($pattern);
        $this->routes[$method][] = [
            'regex' => $regex, 
            'handler' => $handler,
            'middleware' => $middleware
        ];
    }

    // تبدیل پترن آدرس (مثل /project/{id}) به Regex
    private function compilePattern(string $pattern): string
    {
        // تبدیل {param} به (?P<param>[^/]+)
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
        return '#^' . $regex . '$#';
    }

    // اجرای روتر
    public function dispatch(string $method, string $uri)
    {
        // 1. گرفتن مسیر تمیز (بدون کوئری استرینگ)
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        // 2. اصلاح مسیر برای هاست‌های اشتراکی (مثل InfinityFree)
        // اگر آدرس با /public شروع شده بود، آن را حذف کن تا روت اصلی پیدا شود
        if (str_starts_with(strtolower($path), '/public')) {
            $path = substr($path, 7); // طول "/public" برابر 7 است
        }
        
        // اگر بعد از حذف public مسیر خالی شد، آن را اسلش بگذار
        if ($path === '' || $path === false) {
            $path = '/';
        }

        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route) {
            if (preg_match($route['regex'], $path, $matches)) {
                
                // 3. بررسی میدلور (مثلاً چک کردن لاگین ادمین)
                if (($route['middleware'] ?? null) === 'auth') {
                    // اگر سشن ادمین وجود نداشت، بفرست به لاگین
                    if (empty($_SESSION['admin_id'])) {
                        // ریدایرکت هوشمند: اگر روی public بودیم، آدرس ریدایرکت هم باید درست باشد
                        // اما چون .htaccess درست شده، معمولا /admin/login کافی است
                        header('Location: /admin/login');
                        exit;
                    }
                }

                // حذف پارامترهای عددی اضافه از Regex match
                $params = array_filter($matches, fn($k) => !is_int($k), ARRAY_FILTER_USE_KEY);
                
                // اجرای کنترلر مربوطه
                return call_user_func($route['handler'], $params);
            }
        }

        // 4. اگر هیچ مسیری پیدا نشد (404)
        http_response_code(404);
        
        // تلاش برای لود کردن ویوی اختصاصی 404
        $view404 = __DIR__ . '/../Views/errors/404.php';
        if (is_file($view404)) {
            require $view404;
        } else {
            // فال‌بک ساده اگر فایل ویو نبود
            echo '<div style="text-align:center; padding:50px; font-family:sans-serif;">';
            echo '<h1 style="color:#e11d48">404 Not Found</h1>';
            echo '<p>The page <code>' . htmlspecialchars($path) . '</code> does not exist.</p>';
            echo '<a href="/">Go Home</a>';
            echo '</div>';
        }
    }
}