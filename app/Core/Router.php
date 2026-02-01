<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    // اضافه شدن پارامتر $middleware (پیش‌فرض null)
    public function get(string $pattern, callable $handler, ?string $middleware = null): void
    {
        $this->addRoute('GET', $pattern, $handler, $middleware);
    }

    public function post(string $pattern, callable $handler, ?string $middleware = null): void
    {
        $this->addRoute('POST', $pattern, $handler, $middleware);
    }

    private function addRoute(string $method, string $pattern, callable $handler, ?string $middleware): void
    {
        $regex = $this->compilePattern($pattern);
        $this->routes[$method][] = [
            'regex' => $regex, 
            'handler' => $handler,
            'middleware' => $middleware // ذخیره میدلور
        ];
    }

    private function compilePattern(string $pattern): string
    {
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
        return '#^' . $regex . '$#';
    }

    public function dispatch(string $method, string $uri)
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route) {
            if (preg_match($route['regex'], $path, $matches)) {
                
                // --- بخش جدید: بررسی میدلور ---
                if ($route['middleware'] === 'auth') {
                    // چک کردن لاگین بودن ادمین
                    if (empty($_SESSION['admin_id'])) {
                        header('Location: /admin/login');
                        exit;
                    }
                }
                // -----------------------------

                $params = array_filter($matches, fn($k) => !is_int($k), ARRAY_FILTER_USE_KEY);
                return call_user_func($route['handler'], $params);
            }
        }

        http_response_code(404);
        $view404 = __DIR__ . '/../Views/errors/404.php';
        if (is_file($view404)) require $view404;
        else echo '404 Not Found';
    }
}