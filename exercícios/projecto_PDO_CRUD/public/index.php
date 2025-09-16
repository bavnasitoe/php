<?php
$routes = require __DIR__. '/../routes.php';

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

if(array_key_exists($path, $routes)){
    include '../' . $routes[$path];
} else {
    http_response_code(404);
    echo "Página não encontrada";
}

?>