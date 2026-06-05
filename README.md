# Sistema de Reservacion de Espacios Universitarios

API en PHP y MariaDB para registrar usuarios, registrar espacios, crear reservaciones, consultar reservaciones, evitar reservas duplicadas y mostrar historial.

## Estructura

```text
app/Controllers/     Reciben las peticiones HTTP
app/Services/        Reglas del sistema
app/Repositories/    Consultas a la base de datos
app/Validators/      Validaciones de entrada
app/Middlewares/     CORS, JSON y autenticacion demo
config/              Configuracion de MariaDB y variables .env
core/                Database, Request, Response, Router y Middleware
database/            Scripts SQL
public/              Punto de entrada del API
routes/              Rutas HTTP
```

## Instalacion rapida

1. Crea la base de datos ejecutando `database/reservaciones_universitarias.sql` en MariaDB.
2. Opcionalmente ejecuta `database/datos_demo.sql` para tener edificios, espacios y usuarios de prueba.
3. Revisa `.env` y ajusta usuario o contrasena de MariaDB si tu equipo no usa `root` sin contrasena.
4. Apunta Apache/XAMPP a la carpeta `public`, o ejecuta:

```bash
php -S localhost:8000 -t public
```

## Endpoints principales

```text
GET    /api/usuarios
GET    /api/usuarios/{id}
POST   /api/usuarios
PUT    /api/usuarios/{id}
DELETE /api/usuarios/{id}

GET    /api/espacios
GET    /api/espacios/disponibles?fecha=2026-06-10&hora_inicio=08:00&hora_fin=10:00
POST   /api/espacios
PUT    /api/espacios/{id}
DELETE /api/espacios/{id}

GET    /api/reservaciones
GET    /api/reservaciones/{id}
POST   /api/reservaciones
PUT    /api/reservaciones/{id}
DELETE /api/reservaciones/{id}

GET    /api/historial
GET    /api/historial/estados
POST   /api/login
```

## Ejemplos JSON

Crear usuario:

```json
{
  "nombre": "Ana",
  "apellido": "Lopez",
  "email": "ana@universidad.edu",
  "carnet": "EST002",
  "telefono": "55552222",
  "contrasena": "123456",
  "id_rol": 3
}
```

Crear reservacion:

```json
{
  "id_espacio": 1,
  "id_usuario": 2,
  "fecha_reserva": "2026-06-10",
  "hora_inicio": "08:00",
  "hora_fin": "10:00",
  "proposito": "Reunion de proyecto",
  "num_asistentes": 6
}
```

El sistema valida conflictos antes de insertar y la base de datos tambien tiene el trigger `trg_evitar_duplicado_reserva` como segunda proteccion.
