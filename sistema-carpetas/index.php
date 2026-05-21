<?php

declare(strict_types=1);

session_start();
date_default_timezone_set('America/Lima');

$controllerName = strtolower($_GET['controller'] ?? 'carpeta');
$action = $_GET['action'] ?? 'index';

$routes = [
    'carpeta' => 'CarpetaController',
    'fiscalia' => 'FiscaliaController',
    'despacho' => 'DespachoController',
    'prestamo' => 'PrestamoController',
    'devolucion' => 'DevolucionController',
    'desarchivamiento' => 'DesarchivamientoController',
];

if (!isset($routes[$controllerName])) {
    http_response_code(404);
    exit('Controlador no encontrado.');
}

$controllerFile = __DIR__ . '/controllers/' . $routes[$controllerName] . '.php';

if (!file_exists($controllerFile)) {
    http_response_code(500);
    exit('Archivo de controlador no encontrado.');
}

require_once $controllerFile;

$controllerClass = $routes[$controllerName];
$controller = new $controllerClass();

if (!method_exists($controller, $action)) {
    http_response_code(404);
    exit('Acción no encontrada.');
}

$controller->$action();
