-- surf_shop.sql
DROP DATABASE IF EXISTS surf_shop;
CREATE DATABASE surf_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE surf_shop;

CREATE TABLE categorias (
  id_categoria INT AUTO_INCREMENT PRIMARY KEY,
  categoria VARCHAR(80) NOT NULL,
  slug VARCHAR(120) NOT NULL UNIQUE
);

INSERT INTO categorias (categoria, slug) VALUES
('Tablas de surf','tablas-surf'),
('Neoprenos','neoprenos'),
('Bañadores','banadores'),
('Accesorios','accesorios'),
('Escuela & Clases','escuela-clases');

CREATE TABLE productos (
  id_producto INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  descripcion TEXT,
  precio DECIMAL(10,2) NOT NULL DEFAULT 0,
  stock INT NOT NULL DEFAULT 0,
  imagen VARCHAR(255),
  id_categoria INT NOT NULL,
  visitas INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria) ON DELETE CASCADE
);

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  rol ENUM('admin','editor') NOT NULL DEFAULT 'admin',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Admin', 'admin@surfshop.local', SHA2('admin123',256), 'admin');

INSERT INTO productos (nombre, descripcion, precio, stock, imagen, id_categoria, visitas) VALUES
('Tabla Shortboard 6\'2"','Shortboard polivalente para olas medianas.', 489.00, 8, 'shortboard62.webp', 1, 32),
('Tabla Longboard 9\'0"','Longboard clásico estable para iniciación.', 699.00, 5, 'longboard90.webp', 1, 21),
('Neopreno 4/3mm Zip-Free','Traje cálido para invierno, sellado GBS.', 259.00, 12, 'wetsuit43.webp', 2, 11),
('Bañador performance','Secado rápido, tejido elástico.', 39.90, 25, 'banador_perf.webp', 3, 8),
('Invento 6 pies','Leash 6ft para shortboard.', 24.90, 50, 'leash6.webp', 4, 15),
('Escuela: Clase grupal 2h','Incluye material, seguro y monitor.', 45.00, 99, 'clase_grupal.webp', 5, 6);
