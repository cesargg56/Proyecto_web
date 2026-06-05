-- ============================================================
--  Sistema de Reservación de Espacios Universitarios
--  Base de datos: MariaDB 11.x
--  Solo estructura + datos esenciales del sistema
-- ============================================================
 
CREATE DATABASE IF NOT EXISTS reservaciones_universitarias
  CHARACTER SET utf8mb4;
 
USE reservaciones_universitarias;
 
-- ============================================================
--  MÓDULO 1: INFRAESTRUCTURA DE ESPACIOS
-- ============================================================
 
CREATE TABLE edificios (
    id_edificio    INT          NOT NULL AUTO_INCREMENT,
    nombre         VARCHAR(100) NOT NULL,
    ubicacion      VARCHAR(200) NOT NULL,
    descripcion    VARCHAR(300)     NULL,
    activo         TINYINT(1)   NOT NULL DEFAULT 1,
    fecha_registro TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_edificios PRIMARY KEY (id_edificio)
) ENGINE=InnoDB;
 
CREATE TABLE pisos (
    id_piso     INT         NOT NULL AUTO_INCREMENT,
    id_edificio INT         NOT NULL,
    numero_piso INT         NOT NULL,
    nombre_piso VARCHAR(80)     NULL,
    CONSTRAINT pk_pisos          PRIMARY KEY (id_piso),
    CONSTRAINT fk_pisos_edificio FOREIGN KEY (id_edificio)
        REFERENCES edificios(id_edificio) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT uq_piso_edificio  UNIQUE (id_edificio, numero_piso)
) ENGINE=InnoDB;
 
CREATE TABLE tipos_espacio (
    id_tipo           INT          NOT NULL AUTO_INCREMENT,
    nombre            VARCHAR(80)  NOT NULL,
    descripcion       VARCHAR(250)     NULL,
    capacidad_default INT          NOT NULL DEFAULT 30,
    CONSTRAINT pk_tipos_espacio PRIMARY KEY (id_tipo),
    CONSTRAINT uq_tipo_nombre   UNIQUE (nombre)
) ENGINE=InnoDB;
 
CREATE TABLE espacios (
    id_espacio  INT           NOT NULL AUTO_INCREMENT,
    id_piso     INT           NOT NULL,
    id_tipo     INT           NOT NULL,
    nombre      VARCHAR(100)  NOT NULL,
    capacidad   INT           NOT NULL,
    descripcion VARCHAR(300)      NULL,
    activo      TINYINT(1)    NOT NULL DEFAULT 1,
    imagen_url  VARCHAR(255)      NULL,
    CONSTRAINT pk_espacios      PRIMARY KEY (id_espacio),
    CONSTRAINT fk_espacios_piso FOREIGN KEY (id_piso)
        REFERENCES pisos(id_piso) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_espacios_tipo FOREIGN KEY (id_tipo)
        REFERENCES tipos_espacio(id_tipo) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;
 
CREATE TABLE recursos_espacio (
    id_recurso     INT           NOT NULL AUTO_INCREMENT,
    id_espacio     INT           NOT NULL,
    nombre_recurso VARCHAR(100)  NOT NULL,
    cantidad       INT           NOT NULL DEFAULT 1,
    descripcion    VARCHAR(200)      NULL,
    CONSTRAINT pk_recursos_espacio PRIMARY KEY (id_recurso),
    CONSTRAINT fk_recursos_espacio FOREIGN KEY (id_espacio)
        REFERENCES espacios(id_espacio) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;
 
-- ============================================================
--  MÓDULO 2: USUARIOS Y ROLES
-- ============================================================
 
CREATE TABLE roles (
    id_rol      INT          NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(60)  NOT NULL,
    descripcion VARCHAR(200)     NULL,
    activo      TINYINT(1)   NOT NULL DEFAULT 1,
    CONSTRAINT pk_roles       PRIMARY KEY (id_rol),
    CONSTRAINT uq_roles_nombre UNIQUE (nombre)
) ENGINE=InnoDB;
 
CREATE TABLE usuarios (
    id_usuario      INT           NOT NULL AUTO_INCREMENT,
    nombre          VARCHAR(80)   NOT NULL,
    apellido        VARCHAR(80)   NOT NULL,
    email           VARCHAR(150)  NOT NULL,
    carnet          VARCHAR(30)       NULL,
    telefono        VARCHAR(20)       NULL,
    contrasena_hash VARCHAR(255)  NOT NULL,
    activo          TINYINT(1)    NOT NULL DEFAULT 1,
    fecha_registro  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_usuarios        PRIMARY KEY (id_usuario),
    CONSTRAINT uq_usuarios_email  UNIQUE (email),
    CONSTRAINT uq_usuarios_carnet UNIQUE (carnet)
) ENGINE=InnoDB;
 
CREATE TABLE usuario_rol (
    id_usuario_rol   INT  NOT NULL AUTO_INCREMENT,
    id_usuario       INT  NOT NULL,
    id_rol           INT  NOT NULL,
    fecha_asignacion DATE NOT NULL DEFAULT (CURRENT_DATE),
    CONSTRAINT pk_usuario_rol  PRIMARY KEY (id_usuario_rol),
    CONSTRAINT fk_ur_usuario   FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_ur_rol       FOREIGN KEY (id_rol)
        REFERENCES roles(id_rol) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT uq_usuario_rol  UNIQUE (id_usuario, id_rol)
) ENGINE=InnoDB;
 
-- ============================================================
--  MÓDULO 3: RESERVACIONES
-- ============================================================
 
CREATE TABLE estados_reservacion (
    id_estado   INT         NOT NULL AUTO_INCREMENT,
    nombre      VARCHAR(50) NOT NULL,
    descripcion VARCHAR(150)    NULL,
    color_hex   CHAR(7)         NULL,
    CONSTRAINT pk_estados_reservacion PRIMARY KEY (id_estado),
    CONSTRAINT uq_estado_nombre       UNIQUE (nombre)
) ENGINE=InnoDB;
 
CREATE TABLE reservaciones (
    id_reservacion INT           NOT NULL AUTO_INCREMENT,
    id_espacio     INT           NOT NULL,
    id_usuario     INT           NOT NULL,
    id_estado      INT           NOT NULL,
    fecha_reserva  DATE          NOT NULL,
    hora_inicio    TIME          NOT NULL,
    hora_fin       TIME          NOT NULL,
    proposito      VARCHAR(200)  NOT NULL,
    num_asistentes INT           NOT NULL DEFAULT 1,
    fecha_creacion TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_reservaciones PRIMARY KEY (id_reservacion),
    CONSTRAINT fk_res_espacio   FOREIGN KEY (id_espacio)
        REFERENCES espacios(id_espacio) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_res_usuario   FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_res_estado    FOREIGN KEY (id_estado)
        REFERENCES estados_reservacion(id_estado) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT chk_horas        CHECK (hora_fin > hora_inicio),
    CONSTRAINT chk_asistentes   CHECK (num_asistentes > 0),
    INDEX idx_res_espacio_fecha (id_espacio, fecha_reserva),
    INDEX idx_res_usuario       (id_usuario),
    INDEX idx_res_fecha         (fecha_reserva)
) ENGINE=InnoDB;
 
CREATE TABLE detalle_reservacion (
    id_detalle        INT          NOT NULL AUTO_INCREMENT,
    id_reservacion    INT          NOT NULL,
    observaciones     VARCHAR(500)     NULL,
    equipo_adicional  VARCHAR(300)     NULL,
    requiere_limpieza TINYINT(1)   NOT NULL DEFAULT 0,
    CONSTRAINT pk_detalle_reservacion PRIMARY KEY (id_detalle),
    CONSTRAINT fk_detalle_reservacion FOREIGN KEY (id_reservacion)
        REFERENCES reservaciones(id_reservacion) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT uq_detalle_reservacion UNIQUE (id_reservacion)
) ENGINE=InnoDB;
 
CREATE TABLE notificaciones (
    id_notificacion INT           NOT NULL AUTO_INCREMENT,
    id_usuario      INT           NOT NULL,
    id_reservacion  INT               NULL,
    tipo            VARCHAR(50)   NOT NULL,
    mensaje         VARCHAR(500)  NOT NULL,
    leida           TINYINT(1)    NOT NULL DEFAULT 0,
    fecha_envio     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_notificaciones    PRIMARY KEY (id_notificacion),
    CONSTRAINT fk_notif_usuario     FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_notif_reservacion FOREIGN KEY (id_reservacion)
        REFERENCES reservaciones(id_reservacion) ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_notif_usuario (id_usuario),
    INDEX idx_notif_leida   (leida)
) ENGINE=InnoDB;
 
-- ============================================================
--  MÓDULO 4: AUDITORÍA E HISTORIAL
-- ============================================================
 
CREATE TABLE cancelaciones (
    id_cancelacion    INT       NOT NULL AUTO_INCREMENT,
    id_reservacion    INT       NOT NULL,
    id_usuario        INT       NOT NULL,
    motivo            TEXT      NOT NULL,
    fecha_cancelacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT pk_cancelaciones      PRIMARY KEY (id_cancelacion),
    CONSTRAINT fk_cancel_reservacion FOREIGN KEY (id_reservacion)
        REFERENCES reservaciones(id_reservacion) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_cancel_usuario     FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT uq_cancelacion        UNIQUE (id_reservacion)
) ENGINE=InnoDB;
 
CREATE TABLE historial_estados (
    id_historial       INT          NOT NULL AUTO_INCREMENT,
    id_reservacion     INT          NOT NULL,
    id_estado_anterior INT              NULL,
    id_estado_nuevo    INT          NOT NULL,
    id_usuario         INT          NOT NULL,
    fecha_cambio       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    observacion        VARCHAR(300)     NULL,
    CONSTRAINT pk_historial_estados    PRIMARY KEY (id_historial),
    CONSTRAINT fk_hist_reservacion     FOREIGN KEY (id_reservacion)
        REFERENCES reservaciones(id_reservacion) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_hist_estado_anterior FOREIGN KEY (id_estado_anterior)
        REFERENCES estados_reservacion(id_estado) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_hist_estado_nuevo    FOREIGN KEY (id_estado_nuevo)
        REFERENCES estados_reservacion(id_estado) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_hist_usuario         FOREIGN KEY (id_usuario)
        REFERENCES usuarios(id_usuario) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_hist_reservacion (id_reservacion)
) ENGINE=InnoDB;
 
CREATE TABLE configuracion_sistema (
    id_config            INT           NOT NULL AUTO_INCREMENT,
    clave                VARCHAR(100)  NOT NULL,
    valor                VARCHAR(500)  NOT NULL,
    descripcion          VARCHAR(300)      NULL,
    ultima_actualizacion TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT pk_configuracion_sistema PRIMARY KEY (id_config),
    CONSTRAINT uq_config_clave          UNIQUE (clave)
) ENGINE=InnoDB;
 
-- ============================================================
--  TRIGGER: Prevención de reservas duplicadas
-- ============================================================
 
DELIMITER $$
 
CREATE TRIGGER trg_evitar_duplicado_reserva
BEFORE INSERT ON reservaciones
FOR EACH ROW
BEGIN
    DECLARE v_conflicto INT DEFAULT 0;
 
    SELECT COUNT(*) INTO v_conflicto
    FROM reservaciones r
    INNER JOIN estados_reservacion e ON r.id_estado = e.id_estado
    WHERE r.id_espacio    = NEW.id_espacio
      AND r.fecha_reserva = NEW.fecha_reserva
      AND e.nombre NOT IN ('CANCELADA', 'RECHAZADA')
      AND NEW.hora_inicio  < r.hora_fin
      AND NEW.hora_fin     > r.hora_inicio;
 
    IF v_conflicto > 0 THEN
        SIGNAL SQLSTATE '45000'
            SET MESSAGE_TEXT = 'Conflicto de horario: el espacio ya tiene una reserva activa en ese rango.';
    END IF;
END$$
 
DELIMITER ;
 
-- ============================================================
--  DATOS ESENCIALES DEL SISTEMA
-- ============================================================
 
INSERT INTO estados_reservacion (nombre, descripcion, color_hex) VALUES
  ('PENDIENTE',  'Reserva creada, en espera de aprobacion', '#F39C12'),
  ('CONFIRMADA', 'Reserva aprobada y vigente',              '#2ECC71'),
  ('EN_CURSO',   'El espacio esta siendo usado ahora',      '#3498DB'),
  ('FINALIZADA', 'La reserva concluyo correctamente',       '#95A5A6'),
  ('CANCELADA',  'Cancelada por el usuario',                '#E74C3C'),
  ('RECHAZADA',  'Rechazada por administracion',            '#C0392B');
 
INSERT INTO roles (nombre, descripcion) VALUES
  ('Administrador', 'Gestion total del sistema'),
  ('Docente',       'Puede reservar y ver historial propio'),
  ('Estudiante',    'Puede solicitar y consultar sus reservas');
 
INSERT INTO configuracion_sistema (clave, valor, descripcion) VALUES
  ('max_horas_reserva', '4',     'Maximo de horas por reserva'),
  ('dias_anticipacion', '30',    'Dias maximos de anticipacion para reservar'),
  ('hora_apertura',     '07:00', 'Hora de inicio de disponibilidad'),
  ('hora_cierre',       '21:00', 'Hora limite de reservas'),
  ('notif_recordatorio','24',    'Horas antes para enviar recordatorio');
 
-- ============================================================
--  VISTAS
-- ============================================================
 
CREATE OR REPLACE VIEW v_reservaciones_detalle AS
SELECT
    r.id_reservacion,
    CONCAT(u.nombre, ' ', u.apellido)      AS usuario,
    u.email,
    u.carnet,
    rol.nombre                             AS rol_usuario,
    e.nombre                               AS espacio,
    t.nombre                               AS tipo_espacio,
    CONCAT(ed.nombre, ' - ', p.nombre_piso) AS ubicacion,
    r.fecha_reserva,
    r.hora_inicio,
    r.hora_fin,
    TIMEDIFF(r.hora_fin, r.hora_inicio)    AS duracion,
    r.proposito,
    r.num_asistentes,
    er.nombre                              AS estado,
    r.fecha_creacion
FROM reservaciones r
JOIN usuarios            u   ON r.id_usuario = u.id_usuario
JOIN usuario_rol         ur  ON u.id_usuario = ur.id_usuario
JOIN roles               rol ON ur.id_rol    = rol.id_rol
JOIN espacios            e   ON r.id_espacio = e.id_espacio
JOIN tipos_espacio       t   ON e.id_tipo    = t.id_tipo
JOIN pisos               p   ON e.id_piso    = p.id_piso
JOIN edificios           ed  ON p.id_edificio = ed.id_edificio
JOIN estados_reservacion er  ON r.id_estado  = er.id_estado;
 
CREATE OR REPLACE VIEW v_espacios_disponibles_hoy AS
SELECT
    e.id_espacio,
    e.nombre                               AS espacio,
    t.nombre                               AS tipo,
    CONCAT(ed.nombre, ', ', p.nombre_piso) AS ubicacion,
    e.capacidad
FROM espacios      e
JOIN tipos_espacio t  ON e.id_tipo      = t.id_tipo
JOIN pisos         p  ON e.id_piso      = p.id_piso
JOIN edificios     ed ON p.id_edificio  = ed.id_edificio
WHERE e.activo = 1
  AND e.id_espacio NOT IN (
      SELECT r.id_espacio
      FROM reservaciones r
      JOIN estados_reservacion er ON r.id_estado = er.id_estado
      WHERE r.fecha_reserva = CURRENT_DATE
        AND er.nombre IN ('CONFIRMADA', 'EN_CURSO')
        AND CURRENT_TIME BETWEEN r.hora_inicio AND r.hora_fin
  );
 
CREATE OR REPLACE VIEW v_historial_usuario AS
SELECT
    CONCAT(u.nombre, ' ', u.apellido) AS usuario,
    u.carnet,
    e.nombre                          AS espacio,
    r.fecha_reserva,
    r.hora_inicio,
    r.hora_fin,
    r.proposito,
    er.nombre                         AS estado,
    r.fecha_creacion
FROM reservaciones r
JOIN usuarios            u  ON r.id_usuario = u.id_usuario
JOIN espacios            e  ON r.id_espacio = e.id_espacio
JOIN estados_reservacion er ON r.id_estado  = er.id_estado
ORDER BY r.fecha_creacion DESC;