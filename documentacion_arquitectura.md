# Documentacion de arquitectura

## Proyecto

Sistema de Reservacion de Espacios Universitarios.

El proyecto esta guiado por la estructura de `ProyectoFinalAPI` y aplica una arquitectura por capas:

```text
public/index.php
    -> routes/api.php
        -> app/Controllers
            -> app/Services
                -> app/Repositories
                    -> MariaDB
```

## Carpetas principales

```text
app/Controllers
```

Reciben las peticiones HTTP, leen el objeto `Request`, llaman al servicio correspondiente y devuelven respuestas JSON con `Response`.

```text
app/Services
```

Contienen las reglas del sistema. Por ejemplo, `ReservacionService` valida horarios y evita reservas duplicadas antes de guardar.

```text
app/Repositories
```

Ejecutan consultas SQL usando PDO. No contienen reglas de negocio, solo acceso a datos.

```text
app/Validators
```

Validan los datos obligatorios y formatos basicos.

```text
core
```

Contiene clases generales reutilizables: `Database`, `Request`, `Response`, `Router` y `Middleware`.

```text
config
```

Carga variables `.env` y configuracion de conexion a MariaDB.

```text
database
```

Incluye la estructura original de MariaDB y datos demo para probar.

## Modulos implementados

- Usuarios
- Roles
- Edificios
- Pisos
- Tipos de espacio
- Espacios
- Reservaciones
- Historial

## Regla principal

Una reservacion no se puede crear si ya existe otra reservacion activa para el mismo espacio, fecha y rango de horario.

Esta regla esta protegida en dos niveles:

1. En `ReservacionService`, antes de insertar.
2. En MariaDB, con el trigger `trg_evitar_duplicado_reserva`.

## Rutas base

Todas las rutas del API usan el prefijo:

```text
/api
```

Ejemplos:

```text
GET  /api/usuarios
POST /api/reservaciones
GET  /api/espacios/disponibles
GET  /api/historial
```
