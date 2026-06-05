<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

require BASE_PATH . '/config/env.php';
loadEnv(BASE_PATH . '/.env');

spl_autoload_register(function (string $classname): void {
    $directories = [
        BASE_PATH . '/core/',
        BASE_PATH . '/app/Controllers/',
        BASE_PATH . '/app/Services/',
        BASE_PATH . '/app/Repositories/',
        BASE_PATH . '/app/Middlewares/',
        BASE_PATH . '/app/Validators/',
    ];

    foreach ($directories as $directory) {
        $file = $directory . $classname . '.php';

        if (file_exists($file)) {
            require $file;
            return;
        }
    }
});

$request = new Request();
$router = new Router();
$databaseConnection = Database::getConnection();

// Usuarios
$usuarioRepository = new UsuarioRepository($databaseConnection);
$usuarioService = new UsuarioService($usuarioRepository);
$usuarioValidator = new UsuarioValidator();
$usuarioController = new UsuarioController($usuarioService, $usuarioValidator);

// Auth
$authService = new AuthService($usuarioRepository);
$authValidator = new AuthValidator();
$authController = new AuthController($authService, $authValidator);

// Roles
$rolRepository = new RolRepository($databaseConnection);
$rolService = new RolService($rolRepository);
$rolValidator = new RolValidator();
$rolController = new RolController($rolService, $rolValidator);

// Edificios
$edificioRepository = new EdificioRepository($databaseConnection);
$edificioService = new EdificioService($edificioRepository);
$edificioController = new EdificioController($edificioService);

// Pisos
$pisoRepository = new PisoRepository($databaseConnection);
$pisoService = new PisoService($pisoRepository);
$pisoController = new PisoController($pisoService);

// Tipos de espacio
$tipoEspacioRepository = new TipoEspacioRepository($databaseConnection);
$tipoEspacioService = new TipoEspacioService($tipoEspacioRepository);
$tipoEspacioController = new TipoEspacioController($tipoEspacioService);

// Espacios o salones
$espacioRepository = new EspacioRepository($databaseConnection);
$espacioService = new EspacioService($espacioRepository);
$espacioValidator = new EspacioValidator();
$espacioController = new EspacioController($espacioService, $espacioValidator);

// Reservaciones de salones
$reservacionRepository = new ReservacionRepository($databaseConnection);
$reservacionService = new ReservacionService($reservacionRepository);
$reservacionValidator = new ReservacionValidator();
$reservacionController = new ReservacionController($reservacionService, $reservacionValidator);

// Historial de reservaciones
$historialRepository = new HistorialRepository($databaseConnection);
$historialService = new HistorialService($historialRepository);
$historialController = new HistorialController($historialService);

$corsMiddleware = new CorsMiddleware();
$jsonMiddleware = new JsonMiddleware();
$authMiddleware = new AuthMiddleware();

$corsMiddleware->handle($request);
$jsonMiddleware->handle($request);

$protectedMiddlewares = [$authMiddleware];

require BASE_PATH . '/routes/api.php';

$router->dispatch($request);
