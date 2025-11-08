CREATE DATABASE IF NOT EXISTS newpcstore_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE newpcstore_db;

DROP TABLE IF EXISTS productos;
CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  descripcion TEXT,
  precio DECIMAL(10,2) NOT NULL,
  imagen VARCHAR(255) NOT NULL
);

INSERT INTO productos (nombre, descripcion, precio, imagen) VALUES
('Laptop Lenovo IdeaPad 5', 'Laptop Intel i5 12va Gen, 16GB RAM, 512GB SSD', 3299.00, 'img/Laptop Lenovo IdeaPad 5.jpg'),
('Smartphone Samsung Galaxy S23', 'Pantalla AMOLED 6.1", 128GB, Cámara triple 50MP', 3799.00, 'img/Smartphone Samsung Galaxy S23.jpg'),
('Monitor LG Ultragear 27', 'Monitor gamer 165Hz QHD con tecnología HDR10', 1199.00, 'img/Monitor LG Ultragear 27.jpg'),
('Teclado Mecánico Logitech G Pro', 'Switches Red, RGB, conexión USB-C desmontable', 499.00, 'img/Teclado Mecánico Logitech G Pro.jpg'),
('Mouse Logitech MX Master 3', 'Mouse inalámbrico recargable, sensor de alta precisión', 399.00, 'img/Mouse Logitech MX Master 3.jpg'),
('Auriculares Sony WH-1000XM5', 'Bluetooth, cancelación activa de ruido, batería 30h', 1699.00, 'img/Auriculares Sony WH-1000XM5.jpg');


-- Tabla principal de pedidos
CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  apellidos VARCHAR(100) NOT NULL,
  pais VARCHAR(100) NOT NULL,
  direccion VARCHAR(200) NOT NULL,
  ciudad VARCHAR(100) NOT NULL,
  provincia VARCHAR(100) NOT NULL,
  codigo_postal VARCHAR(20) NOT NULL,
  telefono VARCHAR(30),
  correo VARCHAR(100) NOT NULL,
  notas TEXT,
  metodo_pago VARCHAR(50),
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Detalle de cada producto del pedido
CREATE TABLE detalle_pedido (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  producto_id INT NOT NULL,
  cantidad INT NOT NULL,
  precio_unitario DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
  FOREIGN KEY (producto_id) REFERENCES productos(id)
);
