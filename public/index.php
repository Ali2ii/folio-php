<?php
declare(strict_types=1);

use App\Core\Router;
use App\Core\Security;
use App\Controllers\AuthController;
use App\Controllers\AdminProjectController;

// Simple PSR-4 style autoloader for App namespace
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../app/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

Security::startSecureSession();

$router = new Router();

// Root portfolio
$router->get('/', function () {
    $model = new App\Models\Project();
    $projects = $model->getAll();
    $portfolio = __DIR__ . '/../portfolio.php';
    if (is_file($portfolio)) {
        require $portfolio;
    } else {
        echo '<pre>No portfolio.php found. Projects:\n' . htmlspecialchars(print_r($projects, true)) . '</pre>';
    }
});

// Auth routes
$router->get('/admin/login', function () {
    // Render login page
    $authView = __DIR__ . '/../app/Views/auth/login.php';
    if (is_file($authView)) {
        require $authView;
    } else {
        require __DIR__ . '/../app/Views/admin/login.php';
    }
});

$router->post('/admin/login', function () {
    $controller = new AuthController();
    $result = $controller->login($_POST);
    if (!($result['success'] ?? false)) {
        $_SESSION['flash_error'] = (string)($result['message'] ?? 'Login failed');
        header('Location: /admin/login');
        return;
    }
    header('Location: /admin/projects');
});

$router->post('/admin/logout', function () {
    $controller = new AuthController();
    $controller->logout();
    header('Location: /admin/login');
});

// Project routes (HTML views)
$router->get('/admin/projects', function () {
    $controller = new AdminProjectController();
    $controller->index();
});

$router->get('/admin/projects/create', function () {
    $controller = new AdminProjectController();
    $controller->create(); // GET -> render form
});

$router->post('/admin/projects', function () {
    $controller = new AdminProjectController();
    $controller->create(); // POST -> handle create and redirect
});

$router->get('/admin/projects/edit/{id}', function (array $params) {
    $controller = new AdminProjectController();
    $controller->edit($params);
});

$router->post('/admin/projects/edit/{id}', function (array $params) {
    $controller = new AdminProjectController();
    $controller->update($params);
});

$router->post('/admin/projects/delete/{id}', function (array $params) {
    $controller = new AdminProjectController();
    $controller->delete($params);
});

// Alias routes
$router->get('/admin/create', function () {
    $controller = new AdminProjectController();
    $controller->create();
});
$router->post('/admin/create', function () {
    $controller = new AdminProjectController();
    $controller->create();
});

// X-Ray route retained for debugging (optional)
$router->get('/admin/projects/xray/{id}', function (array $params) {
    $id = (int)$params['id'];
    $model = new App\Models\Project();
    header('Content-Type: application/json; charset=utf-8');
    echo $model->getAsJson($id);
});

// Dispatch request
$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
