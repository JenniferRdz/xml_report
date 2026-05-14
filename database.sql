-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS tienda_db;
USE tienda_db;

-- Crear la tabla de ventas
CREATE TABLE IF NOT EXISTS ventas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto VARCHAR(100) NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    fecha DATE NOT NULL
);

-- Insertar datos de prueba
INSERT INTO ventas (producto, cantidad, precio_unitario, fecha) VALUES
('Laptop HP Pavilion', 2, 850.00, '2026-05-01'),
('Monitor Dell 27"', 5, 250.00, '2026-05-02'),
('Teclado Mecánico RGB', 10, 45.99, '2026-05-03'),
('Mouse Inalámbrico Logitech', 15, 29.50, '2026-05-04'),
('Disco Duro SSD 1TB', 8, 110.00, '2026-05-05');
