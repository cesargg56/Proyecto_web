USE reservaciones_universitarias;

INSERT INTO edificios (nombre, ubicacion, descripcion) VALUES
  ('Edificio Central', 'Campus principal', 'Aulas y salas academicas'),
  ('Laboratorios', 'Area norte', 'Laboratorios de computacion y practicas');

INSERT INTO pisos (id_edificio, numero_piso, nombre_piso) VALUES
  (1, 1, 'Primer nivel'),
  (1, 2, 'Segundo nivel'),
  (2, 1, 'Primer nivel');

INSERT INTO tipos_espacio (nombre, descripcion, capacidad_default) VALUES
  ('Aula', 'Salon para clases y exposiciones', 35),
  ('Laboratorio', 'Espacio con equipo de computo', 25),
  ('Sala de reuniones', 'Espacio para trabajo colaborativo', 12);

INSERT INTO espacios (id_piso, id_tipo, nombre, capacidad, descripcion) VALUES
  (1, 1, 'Aula 101', 35, 'Aula con proyector'),
  (2, 3, 'Sala 201', 12, 'Sala para reuniones de grupo'),
  (3, 2, 'Laboratorio A', 25, 'Laboratorio de computacion');

INSERT INTO usuarios (nombre, apellido, email, carnet, telefono, contrasena_hash) VALUES
  ('Admin', 'Sistema', 'admin@universidad.edu', 'ADM001', '55550000', '$2y$10$o9oAHr/IwMdsa1402mctV.BZ61m/jflqsTlgOuPnyCwrDV4zpl6qG'),
  ('Cesar', 'Estudiante', 'cesar@universidad.edu', 'EST001', '55551111', '$2y$10$o9oAHr/IwMdsa1402mctV.BZ61m/jflqsTlgOuPnyCwrDV4zpl6qG');

INSERT INTO usuario_rol (id_usuario, id_rol) VALUES
  (1, 1),
  (2, 3);

-- Contrasena demo para ambos usuarios: 123456
