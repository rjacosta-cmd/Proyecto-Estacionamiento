CREATE DATABASE IF NOT EXISTS estacionamiento;
USE estacionamiento;

DROP TABLE IF EXISTS vehiculos;
CREATE TABLE vehiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL,
    marca VARCHAR(100) NOT NULL,
    modelo VARCHAR(100) NOT NULL,
    patente VARCHAR(50) NOT NULL,
    telefono VARCHAR(30) NOT NULL,
    fecha_ingreso DATETIME NOT NULL,
    fecha_egreso DATETIME NULL
);
