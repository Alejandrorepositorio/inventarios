-- Crear base de datos del sistema 
CREATE DATABASE IF NOT EXISTS db_inventarios;
USE db_inventarios;

-- Tabla de usuarios del sistema
CREATE TABLE usuarios(
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60), 
  email VARCHAR(80) UNIQUE, 
  clave VARCHAR(255), 
  rol ENUM('admin','empleado') DEFAULT 'empleado'
);

-- TABLA DE CATEGORIA DE PRODUCTOS 
CREATE TABLE categorias(
  id INT AUTO_INCREMENT PRIMARY KEY, 
  nombre VARCHAR(60)
);

-- Tabla principal de productos 
CREATE TABLE productos(
  id INT AUTO_INCREMENT PRIMARY KEY, 
  codigo VARCHAR(40) UNIQUE,
  nombre VARCHAR(100), 
  categoria_id INT,
  precio DECIMAL(10,2), 
  stock INT, 
  fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);
-- Insertar usuario administrador por defecto 
INSERT INTO usuarios(nombre,email,clave,rol) VALUES
('Admin','admin@abc.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin');

-- Insertar categorias iniciales 
INSERT INTO categorias(nombre) VALUES('Electrónica'),('Hogar'),('Oficina');