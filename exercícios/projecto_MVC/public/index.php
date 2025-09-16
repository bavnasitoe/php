<?php

require_once __DIR__ . '/../vendor/autoload.php';
$routes = require __DIR__. '/../routes/routes.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (isset($routes[$path])){
    [$controller, $method] = $routes[$path];
    (new $controller())->$method($_REQUEST);
} else {
    echo "Página não encontrada.";
}


?>