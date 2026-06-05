<?php

declare(strict_types=1);

$router->get('/', function (Request $request): void {
    Response::json([
        'success' => true,
        'message' => 'API del Sistema de Reservacion de Salones funcionando',
        'data' => [
            'rutas_principales' => [
                'GET /api/usuarios',
                'GET /api/espacios',
                'GET /api/espacios/disponibles',
                'GET /api/reservaciones',
                'POST /api/reservaciones',
                'GET /api/historial',
            ],
        ],
    ]);
});

// Login
$router->post('/api/login', [$authController, 'login']);

// Usuarios
$router->get('/api/usuarios', [$usuarioController, 'index'], $protectedMiddlewares);
$router->get('/api/usuarios/{id}', [$usuarioController, 'show'], $protectedMiddlewares);
$router->post('/api/usuarios', [$usuarioController, 'store'], $protectedMiddlewares);
$router->put('/api/usuarios/{id}', [$usuarioController, 'update'], $protectedMiddlewares);
$router->delete('/api/usuarios/{id}', [$usuarioController, 'destroy'], $protectedMiddlewares);

// Roles
$router->get('/api/roles', [$rolController, 'index'], $protectedMiddlewares);

// Edificios
$router->get('/api/edificios', [$edificioController, 'index'], $protectedMiddlewares);
$router->post('/api/edificios', [$edificioController, 'store'], $protectedMiddlewares);

// Pisos
$router->get('/api/pisos', [$pisoController, 'index'], $protectedMiddlewares);
$router->post('/api/pisos', [$pisoController, 'store'], $protectedMiddlewares);

// Tipos de salon o espacio
$router->get('/api/tipos-espacio', [$tipoEspacioController, 'index'], $protectedMiddlewares);
$router->post('/api/tipos-espacio', [$tipoEspacioController, 'store'], $protectedMiddlewares);

// Salones o espacios
$router->get('/api/espacios/disponibles', [$espacioController, 'disponibles'], $protectedMiddlewares);
$router->get('/api/espacios', [$espacioController, 'index'], $protectedMiddlewares);
$router->get('/api/espacios/{id}', [$espacioController, 'show'], $protectedMiddlewares);
$router->post('/api/espacios', [$espacioController, 'store'], $protectedMiddlewares);
$router->put('/api/espacios/{id}', [$espacioController, 'update'], $protectedMiddlewares);
$router->delete('/api/espacios/{id}', [$espacioController, 'destroy'], $protectedMiddlewares);

// Reservaciones
$router->get('/api/reservaciones', [$reservacionController, 'index'], $protectedMiddlewares);
$router->get('/api/reservaciones/{id}', [$reservacionController, 'show'], $protectedMiddlewares);
$router->post('/api/reservaciones', [$reservacionController, 'store'], $protectedMiddlewares);
$router->put('/api/reservaciones/{id}', [$reservacionController, 'update'], $protectedMiddlewares);
$router->delete('/api/reservaciones/{id}', [$reservacionController, 'destroy'], $protectedMiddlewares);

// Historial
$router->get('/api/historial', [$historialController, 'index'], $protectedMiddlewares);
$router->get('/api/historial/estados', [$historialController, 'estados'], $protectedMiddlewares);
