-- =========================================================
-- PINCHE SUPPLIES - ESTRUCTURA COMPLETA DE BASE DE DATOS
-- =========================================================

-- Crear base de datos si no existe
CREATE DATABASE IF NOT EXISTS pinche_supplies CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pinche_supplies;

-- =========================================================
-- TABLA: productos
-- =========================================================
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL,
    imagen VARCHAR(255),
    categoria VARCHAR(100),
    stock INT DEFAULT 0,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- TABLA: categorias
-- =========================================================
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- TABLA: carrito_items (SESIONES TEMPORALES)
-- =========================================================
CREATE TABLE IF NOT EXISTS carrito_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(128) NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    fecha_agregado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
    INDEX idx_session (session_id),
    INDEX idx_producto (producto_id),
    UNIQUE KEY unique_session_producto (session_id, producto_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- TABLA: pedidos
-- =========================================================
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_pedido VARCHAR(50) UNIQUE NOT NULL,
    nombre_cliente VARCHAR(255) NOT NULL,
    email_cliente VARCHAR(255) NOT NULL,
    telefono_cliente VARCHAR(20) NOT NULL,
    direccion_cliente TEXT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    estado ENUM('pendiente', 'procesando', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    metodo_pago VARCHAR(50) DEFAULT 'mercadopago',
    mercadopago_id VARCHAR(255),
    notas TEXT,
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- TABLA: pedido_items
-- =========================================================
CREATE TABLE IF NOT EXISTS pedido_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    nombre_producto VARCHAR(255) NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    INDEX idx_pedido (pedido_id),
    INDEX idx_producto (producto_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- TABLA: usuarios (PARA FUTURO SISTEMA DE LOGIN)
-- =========================================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    nombre VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    direccion TEXT,
    tipo ENUM('cliente', 'admin') DEFAULT 'cliente',
    activo BOOLEAN DEFAULT TRUE,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultima_conexion TIMESTAMP NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- TABLA: configuracion
-- =========================================================
CREATE TABLE IF NOT EXISTS configuracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(100) UNIQUE NOT NULL,
    valor TEXT,
    descripcion TEXT,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================================
-- INSERTAR CATEGORÍAS BÁSICAS
-- =========================================================
INSERT INTO categorias (nombre, descripcion) VALUES
('agujas', 'Agujas para tatuajes de diferentes tipos y medidas'),
('tintas', 'Tintas y pigmentos para tatuajes'),
('maquinas', 'Máquinas de tatuar y equipos'),
('accesorios', 'Accesorios y complementos para tatuajes'),
('cuidado', 'Productos para el cuidado y cicatrización'),
('higiene', 'Productos de higiene y esterilización')
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);

-- =========================================================
-- INSERTAR CONFIGURACIÓN BÁSICA
-- =========================================================
INSERT INTO configuracion (clave, valor, descripcion) VALUES
('nombre_tienda', 'Pinche Supplies', 'Nombre de la tienda'),
('email_contacto', 'info@pinchesupplies.com', 'Email de contacto'),
('telefono_whatsapp', '+1234567890', 'Número de WhatsApp para pedidos'),
('direccion_tienda', 'Tu dirección aquí', 'Dirección física de la tienda'),
('mercadopago_public_key', '', 'Clave pública de MercadoPago'),
('mercadopago_access_token', '', 'Token de acceso de MercadoPago'),
('moneda', 'ARS', 'Moneda utilizada en la tienda'),
('iva_porcentaje', '21', 'Porcentaje de IVA aplicado'),
('envio_gratis_minimo', '50000', 'Monto mínimo para envío gratis'),
('costo_envio', '1500', 'Costo de envío estándar')
ON DUPLICATE KEY UPDATE valor = VALUES(valor);

-- =========================================================
-- PRODUCTOS DE EJEMPLO (OPCIONAL)
-- =========================================================
INSERT INTO productos (nombre, descripcion, precio, categoria, stock, imagen) VALUES
('Agujas Round Liner 3RL', 'Agujas para líneas finas y detalles precisos. Caja de 50 unidades.', 2500.00, 'agujas', 100, 'agujas-3rl.jpg'),
('Agujas Round Shader 7RS', 'Agujas para sombreado suave y degradados. Caja de 50 unidades.', 2800.00, 'agujas', 80, 'agujas-7rs.jpg'),
('Tinta Negra Premium', 'Tinta negra de alta calidad para tatuajes. Botella de 250ml.', 4500.00, 'tintas', 50, 'tinta-negra.jpg'),
('Máquina Rotativa Pro', 'Máquina rotativa profesional para líneas y sombreado.', 85000.00, 'maquinas', 5, 'maquina-rotativa.jpg'),
('Crema Cicatrizante', 'Crema especial para el cuidado post-tatuaje. Tubo de 100g.', 1800.00, 'cuidado', 60, 'crema-cicatrizante.jpg'),
('Guantes Nitrilo Negro', 'Guantes de nitrilo negro sin polvo. Caja de 100 unidades.', 3200.00, 'higiene', 200, 'guantes-nitrilo.jpg')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

-- =========================================================
-- MOSTRAR RESUMEN DE TABLAS CREADAS
-- =========================================================
SELECT 'ESTRUCTURA DE BASE DE DATOS CREADA EXITOSAMENTE' AS mensaje;
SHOW TABLES;