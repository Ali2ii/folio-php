<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    // متد GET با پشتیبانی از میدلور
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

    // اجرای روتر (نسخه آپدیت شده برای API)
    public function dispatch(string $method, string $uri)
    {
        // 1. گرفتن مسیر تمیز (بدون کوئری استرینگ)
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';

        // 2. اصلاح مسیر برای هاست‌های اشتراکی
        if (str_starts_with(strtolower($path), '/public')) {
            $path = substr($path, 7);
        }
        
        if ($path === '' || $path === false) {
            $path = '/';
        }

        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route) {
            if (preg_match($route['regex'], $path, $matches)) {
                
                // 3. بررسی میدلور (مثلاً چک کردن لاگین ادمین)
                if (($route['middleware'] ?? null) === 'auth') {
                    if (empty($_SESSION['admin_id'])) {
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

        // 4. مدیریت خطای 404
        
        // >>> بخش جدید: اگر درخواست برای API بود، پاسخ JSON بده <<<
        if (str_starts_with($path, '/api/')) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'status' => 404,
                'message' => 'Endpoint not found',
                'error_code' => 'ROUTE_NOT_FOUND'
            ]);
            exit;
        }
        // -------------------------------------------------------

        http_response_code(404);
        
        $view404 = __DIR__ . '/../Views/errors/404.php';
        if (is_file($view404)) {
            require $view404;
        } else {
            echo '<div style="text-align:center; padding:50px;"><h1>404 Not Found</h1></div>';
        }
    }
}