<?php

$isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
]);

session_start();

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/database.php';

$envPath = dirname(__DIR__);

if (file_exists($envPath . '/.env')) {
    $dotenv = Dotenv\Dotenv::createImmutable($envPath);
    $dotenv->safeLoad();
}

use App\Controller\AuthController;
use App\Controller\DashboardController;
use App\Controller\UserController;
use App\Controller\ClientController;
use App\Core\Security;

Security::setSecurityHeaders();
Security::enforceSessionTimeout((int) ($_ENV['SESSION_TIMEOUT'] ?? 1800));

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

$controller = new AuthController();
$userController = new UserController();
$clientController = new ClientController();
$dashboard = new DashboardController();

if ($uri === '/' || $uri === '/login') {
    $controller->login();
} elseif ($uri === '/dashboard') {
    $dashboard->index();
} elseif ($uri === '/users') {
    $userController->index();
} elseif ($uri === '/users/create') {
    $userController->create();
} elseif ($uri === '/users/store') {
    $userController->store();
} elseif ($uri === '/users/edit') {
    $userController->edit();
} elseif ($uri === '/users/update') {
    $userController->update();
} elseif ($uri === '/users/delete') {
    $userController->delete();
} elseif ($uri === '/clients') {
    $clientController->index();
} elseif ($uri === '/clients/create') {
    $clientController->create();
} elseif ($uri === '/clients/store') {
    $clientController->store();
} elseif ($uri === '/clients/edit') {
    $clientController->edit();
} elseif ($uri === '/clients/update') {
    $clientController->update();
} elseif ($uri === '/clients/delete') {
    $clientController->delete();
} elseif ($uri === '/logout') {
    $controller->logout();
} else {
    http_response_code(404);
    echo '404';
}
