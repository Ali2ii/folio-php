<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    public function get(string $pattern, callable $handler): void
    {
        $this->addRoute('GET', $pattern, $handler);
    }

    public function post(string $pattern, callable $handler): void
    {
        $this->addRoute('POST', $pattern, $handler);
    }

    private function addRoute(string $method, string $pattern, callable $handler): void
    {
        $regex = $this->compilePattern($pattern);
        $this->routes[$method][] = ['pattern' => $pattern, 'regex' => $regex, 'handler' => $handler];
    }

    private function compilePattern(string $pattern): string
    {
        // Convert /path/{param} to regex with named capture groups
        $regex = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $pattern);
        return '#^' . $regex . '$#';
    }

    public function dispatch(string $method, string $uri)
    {
        $path = parse_url($uri, PHP_URL_PATH) ?? '/';
        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route) {
            if (preg_match($route['regex'], $path, $matches)) {
                $params = [];
                foreach ($matches as $key => $value) {
                    if (!is_int($key)) {
                        $params[$key] = $value;
                    }
                }
                return call_user_func($route['handler'], $params);
            }
        }

        http_response_code(404);
        $view404 = __DIR__ . '/../Views/errors/404.php';
        if (is_file($view404)) {
            require $view404;
        } else {
            echo '404 Not Found';
        }
        return null;
    }
}
