CREATE DATABASE IF NOT EXISTS inventario_db;

USE inventario_db;

CREATE TABLE IF NOT EXISTS equipos(
	id INT AUTO_INCREMENT PRIMARY KEY,
	nombre VARCHAR(100) NOT NULL,
	estado VARCHAR(50) NOT NULL

);

INSERT INTO equipos (nombre,estado)VALUES
('servicio Rack 01 -Rancagua', 'Operativo'),
('Switch CoreL3', 'Operrativo'),
('Firewall Perimetral', 'En mantencion');


