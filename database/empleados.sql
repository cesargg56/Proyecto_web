CREATE TABLE if NOT EXISTS empleados(
id INT auto_increment PRIMARY KEY,
nombre VARCHAR (100) NOT NULL,
apellido VARCHAR (100) NOT NULL,
correo VARCHAR (150) NOT NULL,
puesto VARCHAR (100) NOT NULL,
salario DECIMAL  (10,2) NOT NULL,
fecha_contratacion date NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
update_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP 
);

INSERT INTO empleados 
(nombre, apellido, correo, puesto, salario, fecha_contratacion)
VALUES
('Juan', 'Pérez', 'juan.perez@gmail.com', 'Gerente', 8500.00, '2024-01-15'),

('María', 'López', 'maria.lopez@gmail.com', 'Contadora', 6500.50, '2023-08-10'),

('Carlos', 'Ramírez', 'carlos.ramirez@gmail.com', 'Programador', 7200.75, '2025-03-05'),

('Ana', 'García', 'ana.garcia@gmail.com', 'Recursos Humanos', 5800.00, '2022-11-20'),

('Luis', 'Martínez', 'luis.martinez@gmail.com', 'Soporte Técnico', 4300.25, '2024-06-01');

Create database if not exists bd_empleados_api
