DROP DATABASE IF EXISTS DB_hospital_prueba;
CREATE DATABASE DB_hospital_prueba;
USE DB_hospital_prueba;

CREATE TABLE planes (
    plan_id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_plan VARCHAR(100) NOT NULL
);

CREATE TABLE pacientes (
    paciente_id INT AUTO_INCREMENT PRIMARY KEY,
    tipo_paciente_id INT NOT NULL,
    primer_nombre VARCHAR(50) NOT NULL,
    segundo_nombre VARCHAR(50),
    primer_apellido VARCHAR(50) NOT NULL,
    segundo_apellido VARCHAR(50)
);

CREATE TABLE ingresos (
    ingreso_id INT AUTO_INCREMENT PRIMARY KEY,
    paciente_id INT NOT NULL,
    tipo_paciente_id INT NOT NULL,
    fecha_ingreso DATE NOT NULL,
    FOREIGN KEY (paciente_id) REFERENCES pacientes(paciente_id)
        ON DELETE NO ACTION
        ON UPDATE CASCADE
);

CREATE TABLE cuentas (
    cuenta_id INT AUTO_INCREMENT PRIMARY KEY,
    plan_id INT NOT NULL,
    ingreso_id INT NOT NULL,
    fecha_registro DATE NOT NULL,
    FOREIGN KEY (plan_id) REFERENCES planes(plan_id)
        ON DELETE NO ACTION
        ON UPDATE CASCADE,
    FOREIGN KEY (ingreso_id) REFERENCES ingresos(ingreso_id)
        ON DELETE NO ACTION
        ON UPDATE CASCADE
);

CREATE TABLE cuentas_detalle (
    cuentas_detalle_id INT AUTO_INCREMENT PRIMARY KEY,
    cuenta_id INT NOT NULL,
    cargo INT NOT NULL,
    valor DECIMAL(10,2) NOT NULL,
    cantidad INT NOT NULL,
    fecha_cargo DATE NOT NULL,
    fecha_registro DATE NOT NULL,
    FOREIGN KEY (cuenta_id) REFERENCES cuentas(cuenta_id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE departamentos (
  cod INT AUTO_INCREMENT PRIMARY KEY,
  descripcion VARCHAR(100),
  cod_pais INT,
  cod_area INT
);

CREATE TABLE departamentos (
    cod INT AUTO_INCREMENT PRIMARY KEY,
    descripcion VARCHAR(100) NOT NULL,
    cod_pais INT,
    cod_area INT
);
CREATE TABLE factura (
  id_factura INT AUTO_INCREMENT PRIMARY KEY,
  fecha DATE,
  id_cliente INT,
  id_vendedor INT,
  total DECIMAL(12,2)
);

CREATE TABLE detalle_factura (
  id_detalle INT AUTO_INCREMENT PRIMARY KEY,
  id_factura INT NOT NULL,
  id_producto INT NOT NULL,
  cantidad INT NOT NULL,
  precio_unitario DECIMAL(12,2) NOT NULL,
  FOREIGN KEY (id_factura) REFERENCES factura(id_factura)
);



--------------------------Inserts ---------------------------------

INSERT INTO planes (nombre_plan) VALUES
('Plan Especial'),
('Plan Diamante'),
('Plan Oro'),
('Plan Corporativo'),
('Plan General');

INSERT INTO pacientes (tipo_paciente_id, primer_nombre, segundo_nombre, primer_apellido, segundo_apellido)
VALUES
(1, 'Carlos', 'Andrés', 'Gómez', 'Pérez'),
(1, 'Andrea', NULL, 'López', 'Martínez'),
(2, 'Juan', 'David', 'Castro', 'Ríos'),
(2, 'María', 'Alejandra', 'Ruiz', 'Salazar');

INSERT INTO ingresos (paciente_id, tipo_paciente_id, fecha_ingreso)
VALUES
(1, 1, '2015-01-10'),
(2, 1, '2015-02-10'),
(3, 2, '2015-05-06'),
(4, 2, '2015-05-09'),
(1, 1, '2021-01-21'),
(2, 1, '2020-06-10'),
(3, 2, '2020-12-20');

INSERT INTO cuentas (plan_id, ingreso_id, fecha_registro)
VALUES
(1, 1, '2015-01-10'),
(1, 2, '2015-02-10'),
(2, 3, '2015-05-06'),
(2, 4, '2015-05-09'),
(4, 6, '2020-06-10'),
(4, 7, '2020-12-20'),
(1, 5, '2021-01-21');

INSERT INTO cuentas_detalle (cuenta_id, cargo, valor, cantidad, fecha_cargo, fecha_registro)
VALUES
(1, 500, 500, 1, '2015-01-10', '2015-01-10'),
(2, 300, 300, 2, '2015-02-10', '2015-02-10'),
(3, 901205, 200, 3, '2015-05-06', '2015-05-06'),
(4, 901205, 150, 2, '2015-05-09', '2015-05-09'),
(5, 800, 50, 10, '2020-06-10', '2020-06-10'),
(6, 1200, 300, 1, '2020-12-20', '2020-12-20'),
(7, 500, 500, 1, '2021-01-21', '2021-01-21');

INSERT INTO factura (fecha, id_cliente, id_vendedor, total)
VALUES ('2025-11-14', 1, 2, 0);











SELECT * FROM cuentas;

UPDATE pacientes
SET fecha = '2025-11-15',
    id_cliente = 1,
    id_vendedor = 2,
    total = 500000
WHERE id_factura = 1;


