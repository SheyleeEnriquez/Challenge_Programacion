<?php

declare(strict_types=1);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../../backend/Config/Database.php';

require_once __DIR__ . '/../../backend/Core/Request.php';
require_once __DIR__ . '/../../backend/Core/Response.php';
require_once __DIR__ . '/../../backend/Core/Controller.php';
require_once __DIR__ . '/../../backend/Core/Router.php';

require_once __DIR__ . '/../../backend/Models/Provincia.php';
require_once __DIR__ . '/../../backend/Models/Empleado.php';

require_once __DIR__ . '/../../backend/Validators/EmpleadoValidator.php';

require_once __DIR__ . '/../../backend/Services/EmpleadoService.php';

require_once __DIR__ . '/../../backend/Controllers/ProvinciaController.php';
require_once __DIR__ . '/../../backend/Controllers/EmpleadoController.php';
require_once __DIR__ . '/../../backend/Controllers/UploadController.php';

$config = require __DIR__ . '/../../backend/Config/config.php';
date_default_timezone_set($config['app']['timezone']);

$router = new Router();

$router->get('/', function () {
    Response::json([
        'success' => true,
        'message' => 'Employee Challenge API running',
    ]);
});

$router->get('/health', function () {
    try {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT NOW() AS server_time');
        $result = $stmt->fetch();

        Response::json([
            'success' => true,
            'message' => 'Database connection successful',
            'data' => $result,
        ]);
    } catch (Throwable $e) {
        Response::json([
            'success' => false,
            'message' => 'Database connection failed',
            'error' => $e->getMessage(),
        ], 500);
    }
});

$router->get('/provincias', [ProvinciaController::class, 'index']);
$router->get('/provincia', [ProvinciaController::class, 'show']);

$router->get('/empleados', [EmpleadoController::class, 'index']);
$router->get('/empleado', [EmpleadoController::class, 'show']);
$router->post('/empleados', [EmpleadoController::class, 'store']);
$router->put('/empleados', [EmpleadoController::class, 'update']);
$router->delete('/empleados', [EmpleadoController::class, 'destroy']);
$router->post('/empleados/aprobacion', [EmpleadoController::class, 'approve']);
$router->post('/upload-image', [UploadController::class, 'image']);

$request = new Request();
$router->dispatch($request);