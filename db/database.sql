CREATE DATABASE IF NOT EXISTS usuarios_db;
USE usuarios_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telefono VARCHAR(20) NOT NULL,
    fecha_nacimiento DATE NOT NULL,
    direccion TEXT NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO usuarios (nombre, apellido, email, telefono, fecha_nacimiento, direccion) VALUES
('Juan', 'Pérez', 'juan.perez@email.com', '3001234567', '1990-05-15', 'Calle 123 #45-67, Bogotá'),
('María', 'González', 'maria.gonzalez@email.com', '3007654321', '1985-12-03', 'Carrera 45 #78-90, Medellín'),
('Carlos', 'Rodríguez', 'carlos.rodriguez@email.com', '3009876543', '1992-08-22', 'Avenida 30 #12-34, Cali');
