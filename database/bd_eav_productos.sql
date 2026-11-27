-- =====================================================
-- LABORATORIO: FILTRADO DE DATOS MEDIANTE AJAX - MODELO EAV
-- Base de datos: bd_eav_productos
-- =====================================================

SET NAMES utf8;

DROP DATABASE IF EXISTS bd_eav_productos;
CREATE DATABASE bd_eav_productos CHARACTER SET utf8 COLLATE utf8_general_ci;
USE bd_eav_productos;

-- FASE 2: tablas del modelo EAV

-- entidad padre: categorias
CREATE TABLE categorias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL
);

-- entidad (E): productos
CREATE TABLE productos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(150) NOT NULL,
    id_categoria INT NOT NULL,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id)
);

-- atributo (A): Talla, Color, Sist. Operativo, etc.
CREATE TABLE atributos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL
);

-- valor (V): que valor tiene cada producto en cada atributo
-- (los nombres producto_id y atributo_id son los que usa el script de la guia)
CREATE TABLE valores_productos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    producto_id INT NOT NULL,
    atributo_id INT NOT NULL,
    valor VARCHAR(100) NOT NULL,
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    FOREIGN KEY (atributo_id) REFERENCES atributos(id)
);

-- =====================================================
-- FASE 3: datos de prueba (los de la guia)
-- =====================================================

-- Categorías
INSERT INTO categorias VALUES (1, 'Ropa de Hombre'), (2, 'Teléfonos');

-- Atributos
INSERT INTO atributos VALUES (1, 'Marca'), (2, 'Color'), (3, 'Talla'), (4, 'Año'),
(5, 'Sist. Operativo'), (6, 'Almacenamiento');

-- Datos Ejemplo 1: Ropa
INSERT INTO productos VALUES (1, 'Polo Casual', 1);
INSERT INTO valores_productos (producto_id, atributo_id, valor) VALUES
(1, 1, 'Lacoste'), (1, 2, 'Rojo'), (1, 3, 'L');

-- Datos Ejemplo 2: Teléfonos
INSERT INTO productos VALUES (2, 'Smartphone X1', 2);
INSERT INTO valores_productos (producto_id, atributo_id, valor) VALUES
(2, 1, 'Samsung'), (2, 4, '2025'), (2, 5, 'Android 15'), (2, 6, '256GB'), (2, 2, 'Azul');

-- =====================================================
-- Registros adicionales (minimo 5 mas en cada tabla)
-- =====================================================

-- 5 categorias mas
INSERT INTO categorias VALUES
(3, 'Laptops'),
(4, 'Calzado'),
(5, 'Televisores'),
(6, 'Ropa de Mujer'),
(7, 'Relojes');

-- 5 atributos mas
INSERT INTO atributos VALUES
(7, 'Material'),
(8, 'Procesador'),
(9, 'Memoria RAM'),
(10, 'Tamaño de Pantalla'),
(11, 'Resolución');

-- productos nuevos
INSERT INTO productos VALUES
-- Ropa de Hombre
(3, 'Camisa Oxford', 1),
(4, 'Jean Clásico', 1),
(5, 'Casaca Impermeable', 1),
-- Teléfonos
(6, 'iPhone 16', 2),
(7, 'Redmi Note 14', 2),
(8, 'Motorola G85', 2),
-- Laptops
(9, 'Laptop IdeaPad 3', 3),
(10, 'Laptop VivoBook 15', 3),
(11, 'MacBook Air M3', 3),
-- Calzado
(12, 'Zapatillas Running', 4),
(13, 'Botines de Cuero', 4),
-- Televisores
(14, 'Smart TV 55"', 5),
(15, 'Smart TV 43"', 5),
-- Ropa de Mujer
(16, 'Blusa de Seda', 6),
(17, 'Vestido Floral', 6),
-- Relojes
(18, 'Smartwatch Galaxy Watch', 7),
(19, 'Reloj Clásico', 7);

-- valores de cada producto (aqui se ve el EAV: cada categoria usa atributos distintos)
INSERT INTO valores_productos (producto_id, atributo_id, valor) VALUES
-- Ropa de Hombre: Marca, Color, Talla, Material
(1, 7, 'Algodón'),
(3, 1, 'Tommy Hilfiger'), (3, 2, 'Blanco'), (3, 3, 'M'), (3, 7, 'Algodón'),
(4, 1, 'Levis'), (4, 2, 'Azul'), (4, 3, '32'), (4, 7, 'Denim'),
(5, 1, 'Columbia'), (5, 2, 'Negro'), (5, 3, 'L'), (5, 7, 'Poliéster'),
-- Teléfonos: Marca, Color, Año, Sist. Operativo, Almacenamiento
(6, 1, 'Apple'), (6, 2, 'Negro'), (6, 4, '2024'), (6, 5, 'iOS 18'), (6, 6, '128GB'),
(7, 1, 'Xiaomi'), (7, 2, 'Verde'), (7, 4, '2025'), (7, 5, 'Android 15'), (7, 6, '256GB'),
(8, 1, 'Motorola'), (8, 2, 'Azul'), (8, 4, '2024'), (8, 5, 'Android 14'), (8, 6, '128GB'),
-- Laptops: Marca, Procesador, Memoria RAM, Almacenamiento, Sist. Operativo
(9, 1, 'Lenovo'), (9, 8, 'Intel Core i5'), (9, 9, '8GB'), (9, 6, '512GB'), (9, 5, 'Windows 11'),
(10, 1, 'Asus'), (10, 8, 'AMD Ryzen 7'), (10, 9, '16GB'), (10, 6, '512GB'), (10, 5, 'Windows 11'),
(11, 1, 'Apple'), (11, 8, 'Apple M3'), (11, 9, '16GB'), (11, 6, '256GB'), (11, 5, 'macOS'),
-- Calzado: Marca, Color, Talla, Material
(12, 1, 'Nike'), (12, 2, 'Blanco'), (12, 3, '42'), (12, 7, 'Malla'),
(13, 1, 'CAT'), (13, 2, 'Marrón'), (13, 3, '41'), (13, 7, 'Cuero'),
-- Televisores: Marca, Tamaño de Pantalla, Resolución, Año
(14, 1, 'LG'), (14, 10, '55 pulgadas'), (14, 11, '4K UHD'), (14, 4, '2025'),
(15, 1, 'Samsung'), (15, 10, '43 pulgadas'), (15, 11, 'Full HD'), (15, 4, '2024'),
-- Ropa de Mujer: Marca, Color, Talla, Material
(16, 1, 'Zara'), (16, 2, 'Rosado'), (16, 3, 'S'), (16, 7, 'Seda'),
(17, 1, 'Mango'), (17, 2, 'Amarillo'), (17, 3, 'M'), (17, 7, 'Algodón'),
-- Relojes: Marca, Color, Material, Sist. Operativo
(18, 1, 'Samsung'), (18, 2, 'Negro'), (18, 7, 'Aluminio'), (18, 5, 'Wear OS'),
(19, 1, 'Casio'), (19, 2, 'Plateado'), (19, 7, 'Acero');
