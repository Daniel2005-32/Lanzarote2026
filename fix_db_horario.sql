SET FOREIGN_KEY_CHECKS = 0;

-- Asegurar que la tabla usuarios tiene los campos necesarios
ALTER TABLE usuarios MODIFY COLUMN tipo_profesor VARCHAR(255) NULL;

-- Insertar profesores en la tabla usuarios si no existen
INSERT INTO usuarios (nombre, apellidos, email, tipo_profesor, nick, password)
SELECT 'Alan', 'Turing', 'alan@test.com', 'P', 'alan', 'alan.pass' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM usuarios WHERE email = 'alan@test.com');

INSERT INTO usuarios (nombre, apellidos, email, tipo_profesor, nick, password)
SELECT 'Ada', 'Lovelace', 'ada@test.com', 'P', 'ada', 'ada.pass' FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM usuarios WHERE email = 'ada@test.com');

-- Obtener los IDs de los nuevos profesores
SET @id_alan = (SELECT id FROM usuarios WHERE email = 'alan@test.com');
SET @id_ada = (SELECT id FROM usuarios WHERE email = 'ada@test.com');

-- Limpiar y recrear tablas de calendario con IDs correctos
DROP TABLE IF EXISTS horarios;
DROP TABLE IF EXISTS modulos;
DROP TABLE IF EXISTS aulas;
DROP TABLE IF EXISTS cursos;

CREATE TABLE cursos (id INT AUTO_INCREMENT PRIMARY KEY, nombre_grado VARCHAR(50), curso_numero INT, letra CHAR(1), usuario_alta VARCHAR(50), ip_alta VARCHAR(15), fecha_sis_alta TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE modulos (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(100), siglas VARCHAR(10), color VARCHAR(7), curso_asignado INT, usuario_alta VARCHAR(50), ip_alta VARCHAR(15), fecha_sis_alta TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE aulas (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(100), letra CHAR(1), numero INT, planta CHAR(1), usuario_alta VARCHAR(50), ip_alta VARCHAR(15), fecha_sis_alta TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE horarios (id INT AUTO_INCREMENT PRIMARY KEY, dia CHAR(1), hora_inicio TIME, hora_fin TIME, id_modulo INT, id_profesor INT, id_aula INT, usuario_alta VARCHAR(50), ip_alta VARCHAR(15), fecha_sis_alta TIMESTAMP DEFAULT CURRENT_TIMESTAMP);

-- Insertar datos
INSERT INTO aulas (id, nombre, letra, numero, planta) VALUES (1, 'Aula 1', 'A', 101, 'P'), (2, 'Aula 2', 'B', 102, 'P');
INSERT INTO cursos (id, nombre_grado, curso_numero, letra) VALUES (1, 'DAW', 1, 'A'), (2, 'DAW', 2, 'A');
INSERT INTO modulos (id, nombre, siglas, color, curso_asignado) VALUES (1, 'Programacion', 'PROG', '#FF0000', 1), (2, 'Bases de Datos', 'BD', '#00FF00', 1);

-- Insertar horarios vinculando a los usuarios recien creados
INSERT INTO horarios (id, dia, hora_inicio, hora_fin, id_modulo, id_profesor, id_aula) VALUES 
(1, 'L', '08:00:00', '09:00:00', 1, @id_alan, 1),
(2, 'M', '08:00:00', '09:00:00', 2, @id_ada, 1);

SET FOREIGN_KEY_CHECKS = 1;
