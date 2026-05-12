-- 0. LIMPIEZA INICIAL
DROP TABLE IF EXISTS horarios;
DROP TABLE IF EXISTS modulos;
DROP TABLE IF EXISTS aulas;
DROP TABLE IF EXISTS cursos;
DROP TABLE IF EXISTS personas;

-- 1. TABLA PERSONAS 
CREATE TABLE personas (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    apellidos   VARCHAR(100) NOT NULL,
    email       VARCHAR(150) UNIQUE,
    tipo        CHAR(1) NOT NULL,
    creado_en   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. TABLA CURSOS
CREATE TABLE cursos (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nombre_grado    VARCHAR(50) NOT NULL,
    curso_numero    INT NOT NULL,
    letra           CHAR(1) NOT NULL,
    UNIQUE(nombre_grado, curso_numero, letra)
);

-- 3. TABLA MÓDULOS 
CREATE TABLE modulos (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(100) NOT NULL,
    siglas          VARCHAR(10) NOT NULL,
    color           VARCHAR(7) NOT NULL UNIQUE,
    curso_asignado  INT NOT NULL,
    FOREIGN KEY (curso_asignado) REFERENCES cursos(id)
);

-- 4. TABLA aulas
CREATE TABLE aulas(
    id      INT AUTO_INCREMENT PRIMARY KEY,
    nombre  VARCHAR(100) NOT NULL,
    letra   CHAR(1) NOT NULL,
    numero  INT NOT NULL UNIQUE,
    planta  CHAR(1)
);

-- 5. TABLA HORARIOS 
CREATE TABLE horarios (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    dia                 CHAR(1) NOT NULL,
    hora_inicio         TIME NOT NULL,
    hora_fin            TIME NOT NULL,
    id_modulo           INT NOT NULL,
    id_profesor         INT NOT NULL,
    id_aula             INT NULL,
    FOREIGN KEY (id_modulo) REFERENCES modulos(id),
    FOREIGN KEY (id_profesor) REFERENCES personas(id),
    FOREIGN KEY (id_aula) REFERENCES aulas(id) 
);