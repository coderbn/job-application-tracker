<?php

use App\Core\Router;
use App\Core\Session;
use App\Controllers\AuthController;
use App\Controllers\UserController;
use App\Controllers\DashboardController;

// Change this if you ever rename the folder or move the app.
define('BASE_PATH', '/job-application-tracker');

// Helper: build a correct link no matter where the app is hosted.
// Use this in every href, form action, and redirect instead of a raw "/login".
function url(string $path = ''): string
{
    return BASE_PATH . '/' . ltrim($path, '/');
}

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/app/';

    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

Session::start();

$router = new Router();

$router->get('/', [AuthController::class, 'showLogin']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'showRegister']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/logout', [AuthController::class, 'logout']);

$router->get('/dashboard', [DashboardController::class, 'index']);

$router->get('/users', [UserController::class, 'index']);
$router->get('/users/create', [UserController::class, 'showCreate']);
$router->post('/users', [UserController::class, 'store']);
$router->get('/users/{id}/edit', [UserController::class, 'showEdit']);
$router->post('/users/{id}', [UserController::class, 'update']);
$router->post('/users/{id}/delete', [UserController::class, 'destroy']);

// Strip "/job-application-tracker" off the front of the URL before matching routes
$uri = $_SERVER['REQUEST_URI'];
if (str_starts_with($uri, BASE_PATH)) {
    $uri = substr($uri, strlen(BASE_PATH));
}
if ($uri === '' || $uri === false) {
    $uri = '/';
}

$router->dispatch($_SERVER['REQUEST_METHOD'], $uri);