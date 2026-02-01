<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = ['GET' => [], 'POST' => []];

    // تغییر تایپ $handler از callable به array|callable
    public function get(string $pattern, array|callable $handler, string $middleware = null): void
    {
        $this->addRoute('GET', $pattern, $handler, $middleware);
    }

    public function post(string $pattern, array|callable $handler, string $middleware = null): void
    {
        $this->addRoute('POST', $pattern, $handler, $middleware);
    }

    private function addRoute(string $method, string $pattern, array|callable $handler, ?string $middleware): void
    {
        // تبدیل پترن‌های {id} به Regex
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
        $this->routes[$method][] = [
            'regex' => '#^' . $regex . '$#',
            'handler' => $handler,
            'middleware' => $middleware
        ];
    }

    public function dispatch(string $method, string $uri)
    {
        // نرمال‌سازی مسیر
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
        if ($scriptDir !== '/' && strpos($path, $scriptDir) === 0) {
            $path = substr($path, strlen($scriptDir));
        }
        if ($path === '') $path = '/';

        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route) {
            if (preg_match($route['regex'], $path, $matches)) {
                
                // بررسی میدلور
                if ($route['middleware'] === 'auth') {
                    if (empty($_SESSION['admin_id'])) {
                        $loginPath = ($scriptDir === '/' ? '' : $scriptDir) . '/admin/login';
                        header("Location: " . $loginPath);
                        exit;
                    }
                }

                $params = array_filter($matches, fn($k) => !is_int($k), ARRAY_FILTER_USE_KEY);
                
                // --- بخش اصلاح شده برای ساخت نمونه از کلاس ---
                $handler = $route['handler'];
                
                if (is_array($handler) && count($handler) === 2 && is_string($handler[0])) {
                    [$class, $methodName] = $handler;
                    // ساخت آبجکت از کلاس کنترلر
                    $controllerInstance = new $class();
                    return call_user_func_array([$controllerInstance, $methodName], [$params]);
                }
                
                // اگر تابع معمولی بود
                return call_user_func($handler, $params);
            }
        }

        http_response_code(404);
        $view404 = __DIR__ . '/../Views/errors/404.php';
        if (is_file($view404)) require $view404;
        else echo '404 - Not Found';
    }
}