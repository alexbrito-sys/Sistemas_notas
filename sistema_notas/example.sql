CREATE DATABASE sistema_notas;
USE sistema_notas;

CREATE TABLE notas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alumno VARCHAR(100) NOT NULL,
    materia VARCHAR(100) NOT NULL,
    nota DECIMAL(4,2) NOT NULL
);