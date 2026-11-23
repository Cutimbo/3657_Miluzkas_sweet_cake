<?php

header('Content-Type: application/json; charset=utf-8');

require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/app/config/database.php';

try {
    $connection = getConnection();

    $router = require dirname(__DIR__) . '/app/routes/api.php';

    $method = $_SERVER['REQUEST_METHOD'];
    $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    if ($uri === '/' && $method === 'GET') {
        echo json_encode([
            'mensaje' => 'API de Miluzka\'s Sweet Cakes funcionando correctamente',
            'conexion' => 'Conectada a SQL Server',
            'version' => '1.0'
        ]);

        exit;
    }

    $router($method, $uri, $connection);

} catch (Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'error' => 'Error interno del servidor'
    ]);
}
