-- Primero elimina la tabla si existe
DROP TABLE IF EXISTS biblioteca;

-- Crea la tabla con INT para año_publicacion
CREATE TABLE biblioteca (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    autor VARCHAR(255) NOT NULL,
    isbn VARCHAR(20) UNIQUE,
    genero VARCHAR(100),
    anio_publicacion INT,  -- ¡CAMBIADO de YEAR a INT!
    editorial VARCHAR(100),
    paginas INT,
    disponible BOOLEAN DEFAULT TRUE,
    ubicacion VARCHAR(50),
    fecha_ingreso DATE
);

-- Ahora inserta los libros (con años fuera del rango YEAR permitido)
INSERT INTO biblioteca (titulo, autor, isbn, genero, anio_publicacion, editorial, paginas, disponible, ubicacion, fecha_ingreso) VALUES
('Cien años de soledad', 'Gabriel García Márquez', '978-8437604947', 'Realismo mágico', 1967, 'Cátedra', 471, TRUE, 'EST-101', CURDATE()),
('1984', 'George Orwell', '978-0451524935', 'Ciencia ficción', 1949, 'Secker & Warburg', 328, TRUE, 'EST-102', CURDATE()),
('El principito', 'Antoine de Saint-Exupéry', '978-0156012195', 'Fábula', 1943, 'Reynal & Hitchcock', 96, FALSE, 'EST-103', CURDATE()),
('Don Quijote de la Mancha', 'Miguel de Cervantes', '978-8424113496', 'Novela', 1605, 'Francisco de Robles', 863, TRUE, 'EST-104', CURDATE()), -- ¡1605 funciona con INT!
('Harry Potter y la piedra filosofal', 'J.K. Rowling', '978-8478884452', 'Fantasía', 1997, 'Salamandra', 309, TRUE, 'EST-105', CURDATE()),
('Orgullo y prejuicio', 'Jane Austen', '978-0141439518', 'Romántica', 1813, 'T. Egerton', 432, TRUE, 'EST-106', CURDATE()),
('El señor de los anillos', 'J.R.R. Tolkien', '978-8445000667', 'Fantasía', 1954, 'Minotauro', 1216, FALSE, 'EST-107', CURDATE()),
('Crimen y castigo', 'Fiódor Dostoyevski', '978-8420664207', 'Novela psicológica', 1866, 'Alba', 671, TRUE, 'EST-108', CURDATE()),
('La sombra del viento', 'Carlos Ruiz Zafón', '978-8408079545', 'Misterio', 2001, 'Planeta', 575, TRUE, 'EST-109', CURDATE()),
('Fahrenheit 451', 'Ray Bradbury', '978-1451673319', 'Ciencia ficción', 1953, 'Ballantine Books', 256, TRUE, 'EST-110', CURDATE());

-- Verifica
SELECT * FROM biblioteca;