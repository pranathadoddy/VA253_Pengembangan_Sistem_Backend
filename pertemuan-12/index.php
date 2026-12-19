<?php

require_once __DIR__."/config.php";
require_once __DIR__."/helpers.php";
require_once __DIR__."/routes.php";

require_once __DIR__."/Models/Mahasiswa.php";
require_once __DIR__."/Controllers/MahasiswaController.php";

$method = $_SERVER['REQUEST_METHOD']; // http method (GET, POST, PUT, DELETE)
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // path dari url contoh http://localhost:8000/mahasiswa -> /mahasiswa

foreach ($routes as $route) {

    // $route = ['GET', '/mahasiswa', 'MahasiswaController', 'index']
    [$routeMethod, $routePath, $controllerName, $action] = $route; // Destructuring array

    if ($method === $routeMethod && $path === $routePath) {
        $controller = new $controllerName($pdo); // $controller = new MahasiswaController($pdo)
        $controller->$action(); // $controller->index()
        exit;
    }
}