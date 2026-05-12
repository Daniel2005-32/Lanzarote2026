-- ELIMINAR TABLAS
DROP TABLE IF EXISTS horarios;
DROP TABLE IF EXISTS modulos;
DROP TABLE IF EXISTS aulas;
DROP TABLE IF EXISTS cursos;
DROP TABLE IF EXISTS personas;

-- CREAR TABLAS
CREATE TABLE personas (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(100), apellidos VARCHAR(100), email VARCHAR(150), tipo CHAR(1), usuario_alta VARCHAR(50), ip_alta VARCHAR(15), fecha_sis_alta TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE cursos (id INT AUTO_INCREMENT PRIMARY KEY, nombre_grado VARCHAR(50), curso_numero INT, letra CHAR(1), usuario_alta VARCHAR(50), ip_alta VARCHAR(15), fecha_sis_alta TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE modulos (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(100), siglas VARCHAR(10), color VARCHAR(7), curso_asignado INT, usuario_alta VARCHAR(50), ip_alta VARCHAR(15), fecha_sis_alta TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE aulas (id INT AUTO_INCREMENT PRIMARY KEY, nombre VARCHAR(100), letra CHAR(1), numero INT, planta CHAR(1), usuario_alta VARCHAR(50), ip_alta VARCHAR(15), fecha_sis_alta TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE horarios (id INT AUTO_INCREMENT PRIMARY KEY, dia CHAR(1), hora_inicio TIME, hora_fin TIME, id_modulo INT, id_profesor INT, id_aula INT, usuario_alta VARCHAR(50), ip_alta VARCHAR(15), fecha_sis_alta TIMESTAMP DEFAULT CURRENT_TIMESTAMP);

-- INSERTAR DATOS UNO A UNO (EL MÉTODO MÁS SEGURO)
INSERT INTO aulas (id, nombre, letra, numero, planta) VALUES (1, 'Aula 1', 'A', 101, 'P');
INSERT INTO aulas (id, nombre, letra, numero, planta) VALUES (2, 'Aula 2', 'B', 102, 'P');

INSERT INTO cursos (id, nombre_grado, curso_numero, letra) VALUES (1, 'DAW', 1, 'A');
INSERT INTO cursos (id, nombre_grado, curso_numero, letra) VALUES (2, 'DAW', 2, 'A');

INSERT INTO personas (id, nombre, apellidos, email, tipo) VALUES (1, 'Alan', 'Turing', 'alan@test.com', 'P');
INSERT INTO personas (id, nombre, apellidos, email, tipo) VALUES (2, 'Ada', 'Lovelace', 'ada@test.com', 'P');

INSERT INTO modulos (id, nombre, siglas, color, curso_asignado) VALUES (1, 'Programacion', 'PROG', '#FF0000', 1);
INSERT INTO modulos (id, nombre, siglas, color, curso_asignado) VALUES (2, 'Bases de Datos', 'BD', '#00FF00', 1);

INSERT INTO horarios (id, dia, hora_inicio, hora_fin, id_modulo, id_profesor, id_aula) VALUES (1, 'L', '08:00:00', '09:00:00', 1, 1, 1);
INSERT INTO horarios (id, dia, hora_inicio, hora_fin, id_modulo, id_profesor, id_aula) VALUES (2, 'M', '08:00:00', '09:00:00', 2, 2, 1);