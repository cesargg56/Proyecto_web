<?php

declare(strict_types=1);

return [
    'host' => getenv('DB_HOST') ?: '192.168.1.48',
    'port' => getenv('DB_PORT') ?: '3306',
    'database' => getenv('DB_NAME') ?: 'reservaciones_universitarias',
    'username' => getenv('DB_USER') ?: 'api_user',
    'password' => getenv('DB_PASS') ?: 'proyecto2026',
    'charset' => 'utf8mb4',
];
