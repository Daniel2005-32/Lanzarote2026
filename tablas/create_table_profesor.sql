
DROP TABLE IF EXISTS curso;


CREATE TABLE curso (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    nombre_modulo       VARCHAR(100) NOT NULL,   
    nombre_tutor        VARCHAR(100) NOT NULL,
    id_tutor            INT,            
    FOREIGN KEY         (id_tutor) REFERENCES personas(id),
    fecha_alta          DATE DEFAULT (CURRENT_DATE),
    fecha_baja          DATE DEFAULT ("99991231")
);



INSERT INTO curso (nombre_modulo, nombre_tutor) VALUES
('Desarrollo de apliciones web', 'Fran'),
('Bid data', 'Pepe'),
('Sistemas de seguridad', 'Maria'),
('Hacking', 'Manolo');