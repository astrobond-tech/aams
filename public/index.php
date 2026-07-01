<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';

spl_autoload_register(function (string $class): void {
    $paths = [
        __DIR__ . '/../app/Controllers/' . $class . '.php',
        __DIR__ . '/../app/Models/' . $class . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

$routes = require __DIR__ . '/../routes/web.php';

$uri = resolve_request_path();

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$routeKey = $method . ' ' . $uri;

if (!isset($routes[$routeKey])) {
    http_response_code(404);
    echo '<h1>404 Not Found</h1>';
    exit;
}

[$controllerName, $action] = $routes[$routeKey];
$controller = new $controllerName();
$controller->{$action}();
