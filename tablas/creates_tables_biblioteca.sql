DROP TABLE IF EXISTS libros;

-- Crea la tabla con INT para año_publicacion y campos requeridos por Base.php
CREATE TABLE libros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    autor VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    genero VARCHAR(100),
    anio_publicacion INT,
    editorial VARCHAR(100),
    paginas INT,
    prestado BOOLEAN DEFAULT FALSE, -- Cambiado de disponible a prestado
    ubicacion VARCHAR(50),
    fecha_alta DATE DEFAULT (CURRENT_DATE), -- Cambiado de fecha_ingreso
    fecha_baja DATE DEFAULT ("99991231"),
    
    -- DATOS AUDITORÍA (requeridos por Base.php)
    usuario_alta      VARCHAR(255),
    ip_alta           CHAR(15),
    fecha_sis_alta    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    usuario_modi      VARCHAR(255),
    ip_modi           CHAR(15),
    fecha_modi        TIMESTAMP NULL DEFAULT NULL
);

-- Ahora inserta los libros (con años fuera del rango YEAR permitido)
INSERT INTO libros (titulo, autor, isbn, genero, anio_publicacion, editorial, paginas, prestado, ubicacion, fecha_alta) VALUES
('Cien años de soledad', 'Gabriel García Márquez', '978-8437604947', 'Realismo mágico', 1967, 'Cátedra', 471, FALSE, 'EST-101', CURDATE()),
('1984', 'George Orwell', '978-0451524935', 'Ciencia ficción', 1949, 'Secker & Warburg', 328, FALSE, 'EST-102', CURDATE()),
('El principito', 'Antoine de Saint-Exupéry', '978-0156012195', 'Fábula', 1943, 'Reynal & Hitchcock', 96, TRUE, 'EST-103', CURDATE()),
('Don Quijote de la Mancha', 'Miguel de Cervantes', '978-8424113496', 'Novela', 1605, 'Francisco de Robles', 863, FALSE, 'EST-104', CURDATE()),
('Harry Potter y la piedra filosofal', 'J.K. Rowling', '978-8478884452', 'Fantasía', 1997, 'Salamandra', 309, FALSE, 'EST-105', CURDATE()),
('Orgullo y prejuicio', 'Jane Austen', '978-0141439518', 'Romántica', 1813, 'T. Egerton', 432, FALSE, 'EST-106', CURDATE()),
('El señor de los anillos', 'J.R.R. Tolkien', '978-8445000667', 'Fantasía', 1954, 'Minotauro', 1216, TRUE, 'EST-107', CURDATE()),
('Crimen y castigo', 'Fiódor Dostoyevski', '978-8420664207', 'Novela psicológica', 1866, 'Alba', 671, FALSE, 'EST-108', CURDATE()),
('La sombra del viento', 'Carlos Ruiz Zafón', '978-8408079545', 'Misterio', 2001, 'Planeta', 575, FALSE, 'EST-109', CURDATE()),
('Fahrenheit 451', 'Ray Bradbury', '978-1451673319', 'Ciencia ficción', 1953, 'Ballantine Books', 256, FALSE, 'EST-110', CURDATE());

-- Verifica
SELECT * FROM libros;