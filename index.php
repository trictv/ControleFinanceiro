<?php
// index.php

session_start();

require_once 'config/config.php';
require_once 'config/database.php';

// Simple Autoloader (since we don't have composer/vendor initially)
spl_autoload_register(function ($class) {
    if (file_exists("controllers/$class.php")) {
        require_once "controllers/$class.php";
    } elseif (file_exists("models/$class.php")) {
        require_once "models/$class.php";
    }
});

// Incluir autoload do vendor se existir
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

// Basic Routing
$request = $_SERVER['REQUEST_URI'];
$base_path = parse_url(BASE_URL, PHP_URL_PATH);
if ($base_path && strpos($request, $base_path) === 0) {
    $request = substr($request, strlen($base_path));
}
$request = parse_url($request, PHP_URL_PATH);

// Remove trailing slash
if ($request != '/' && substr($request, -1) == '/') {
    $request = substr($request, 0, -1);
}

// Router map
$routes = [
    '/' => ['DashboardController', 'index'],
    '/login' => ['AuthController', 'login'],
    '/register' => ['AuthController', 'register'],
    '/logout' => ['AuthController', 'logout'],
    '/expenses' => ['ExpenseController', 'index'],
    '/expenses/create' => ['ExpenseController', 'create'],
    '/expenses/edit' => ['ExpenseController', 'edit'],
    '/expenses/delete' => ['ExpenseController', 'delete'],
    '/incomes' => ['IncomeController', 'index'],
    '/incomes/create' => ['IncomeController', 'create'],
    '/incomes/edit' => ['IncomeController', 'edit'],
    '/incomes/delete' => ['IncomeController', 'delete'],
    '/goals' => ['GoalController', 'index'],
    '/goals/create' => ['GoalController', 'create'],
    '/budget' => ['BudgetController', 'index'],
    '/reports' => ['ReportController', 'index'],
    '/profile' => ['ProfileController', 'index'],
    '/categories' => ['CategoryController', 'index'],
    '/categories/create' => ['CategoryController', 'create'],
    '/categories/delete' => ['CategoryController', 'delete']
];

// Handle specific dynamic routes or fallbacks
$controllerName = 'DashboardController';
$action = 'index';
$params = [];

if (array_key_exists($request, $routes)) {
    $controllerName = $routes[$request][0];
    $action = $routes[$request][1];
} else {
    // Check for dynamic routes like /expenses/edit?id=1 which is handled by exact match or query params
    // If not exact match, check for prefixes if needed, but our exact map + $_GET works for now.
    if ($request != '/') {
        http_response_code(404);
        echo "404 Not Found";
        exit;
    }
}

// Check authentication for protected routes
$public_routes = ['/login', '/register', '/install.php', '/create_tables.php'];

if (!isset($_SESSION['user_id']) && !in_array($request, $public_routes)) {
    redirect('/login');
}

// Instantiate and call action
if (class_exists($controllerName)) {
    $controller = new $controllerName();
    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        http_response_code(404);
        echo "Action not found";
    }
} else {
    http_response_code(404);
    echo "Controller not found";
}
