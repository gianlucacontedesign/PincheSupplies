-- Base de datos para Pinche Supplies
-- Ejecutar en MySQL/MariaDB

CREATE DATABASE IF NOT EXISTS pinche_supplies CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pinche_supplies;

-- Tabla de categorías
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    imagen VARCHAR(255) DEFAULT 'images/categories/default.jpg',
    activo TINYINT(1) DEFAULT 1,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de productos
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    descripcion_corta VARCHAR(500),
    precio DECIMAL(10,2) NOT NULL,
    precio_oferta DECIMAL(10,2) DEFAULT NULL,
    en_oferta TINYINT(1) DEFAULT 0,
    descuento INT DEFAULT 0,
    sku VARCHAR(50) UNIQUE,
    stock INT DEFAULT 0,
    stock_minimo INT DEFAULT 5,
    imagen VARCHAR(255) DEFAULT 'images/products/default.jpg',
    imagenes_adicionales JSON,
    categoria_id INT,
    destacado TINYINT(1) DEFAULT 0,
    activo TINYINT(1) DEFAULT 1,
    peso DECIMAL(8,2) DEFAULT NULL,
    dimensiones VARCHAR(100),
    marca VARCHAR(100),
    modelo VARCHAR(100),
    garantia INT DEFAULT 12, -- meses
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL,
    INDEX idx_categoria (categoria_id),
    INDEX idx_destacado (destacado),
    INDEX idx_activo (activo),
    INDEX idx_precio (precio)
);

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    direccion TEXT,
    ciudad VARCHAR(100),
    provincia VARCHAR(100),
    codigo_postal VARCHAR(10),
    fecha_nacimiento DATE,
    rol ENUM('cliente', 'admin') DEFAULT 'cliente',
    activo TINYINT(1) DEFAULT 1,
    email_verificado TINYINT(1) DEFAULT 0,
    token_verificacion VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_rol (rol)
);

-- Tabla de pedidos
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo_pedido VARCHAR(20) UNIQUE NOT NULL,
    usuario_id INT,
    nombre_cliente VARCHAR(100) NOT NULL,
    email_cliente VARCHAR(255) NOT NULL,
    telefono_cliente VARCHAR(20),
    direccion_envio TEXT NOT NULL,
    ciudad_envio VARCHAR(100) NOT NULL,
    provincia_envio VARCHAR(100) NOT NULL,
    codigo_postal_envio VARCHAR(10),
    subtotal DECIMAL(10,2) NOT NULL,
    costo_envio DECIMAL(10,2) DEFAULT 0,
    descuento DECIMAL(10,2) DEFAULT 0,
    total DECIMAL(10,2) NOT NULL,
    estado ENUM('pendiente', 'confirmado', 'preparando', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    metodo_pago ENUM('transferencia', 'tarjeta', 'efectivo', 'mercadopago') DEFAULT 'transferencia',
    notas_pedido TEXT,
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_codigo (codigo_pedido),
    INDEX idx_usuario (usuario_id),
    INDEX idx_estado (estado),
    INDEX idx_fecha (fecha_pedido)
);

-- Tabla de detalles de pedidos
CREATE TABLE IF NOT EXISTS pedido_detalles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    nombre_producto VARCHAR(255) NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    cantidad INT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
    INDEX idx_pedido (pedido_id),
    INDEX idx_producto (producto_id)
);

-- Tabla de carrito de compras
CREATE TABLE IF NOT EXISTS carrito_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(255) NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    fecha_agregado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
    INDEX idx_session (session_id),
    INDEX idx_producto (producto_id)
);

-- Tabla de newsletter
CREATE TABLE IF NOT EXISTS newsletter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    activo TINYINT(1) DEFAULT 1,
    fecha_suscripcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email)
);

-- Tabla de configuración del sitio
CREATE TABLE IF NOT EXISTS configuracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(100) UNIQUE NOT NULL,
    valor TEXT,
    descripcion VARCHAR(255),
    tipo ENUM('texto', 'numero', 'boolean', 'json') DEFAULT 'texto',
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_clave (clave)
);

-- Insertar categorías de ejemplo
INSERT INTO categorias (nombre, descripcion, imagen) VALUES
('Herramientas Eléctricas', 'Taladros, sierras, amoladoras y más herramientas eléctricas profesionales', 'images/categories/herramientas-electricas.jpg'),
('Herramientas Manuales', 'Martillos, destornilladores, llaves y herramientas manuales de calidad', 'images/categories/herramientas-manuales.jpg'),
('Seguridad Industrial', 'Cascos, guantes, gafas y equipos de protección personal', 'images/categories/seguridad.jpg'),
('Ferretería General', 'Tornillos, clavos, pegamentos y materiales de ferretería', 'images/categories/ferreteria.jpg'),
('Equipos de Medición', 'Metros, niveles, calibres y instrumentos de medición', 'images/categories/medicion.jpg'),
('Soldadura', 'Equipos de soldadura, electrodos y accesorios', 'images/categories/soldadura.jpg');

-- Insertar productos de ejemplo
INSERT INTO productos (nombre, descripcion, descripcion_corta, precio, precio_oferta, en_oferta, descuento, sku, stock, categoria_id, destacado, imagen, marca, modelo, garantia) VALUES
('Taladro Inalámbrico 20V', 'Taladro inalámbrico profesional con batería de litio de 20V. Incluye 2 baterías, cargador y maletín. Ideal para trabajos de construcción y carpintería.', 'Taladro inalámbrico 20V con 2 baterías y maletín incluido', 89500.00, 76075.00, 1, 15, 'TAL-20V-001', 25, 1, 1, 'images/products/taladro-inalambrico.jpg', 'ProTool', 'PT-2000', 24),
('Martillo de Carpintero 500g', 'Martillo de carpintero con mango de fibra de vidrio. Peso de 500g, ideal para trabajos de precisión en madera.', 'Martillo carpintero 500g mango fibra de vidrio', 12500.00, NULL, 0, 0, 'MAR-500-001', 50, 2, 1, 'images/products/martillo-carpintero.jpg', 'StrongHand', 'SH-500', 12),
('Casco de Seguridad Blanco', 'Casco de seguridad industrial color blanco. Cumple con normas de seguridad internacional. Ajuste universal.', 'Casco seguridad industrial blanco ajuste universal', 8900.00, NULL, 0, 0, 'CAS-BLA-001', 75, 3, 0, 'images/products/casco-seguridad.jpg', 'SafeGuard', 'SG-WHITE', 12),
('Set de Destornilladores 12 Piezas', 'Set completo de destornilladores con mangos ergonómicos. Incluye puntas planas y Phillips de diferentes tamaños.', 'Set 12 destornilladores mangos ergonómicos', 15600.00, 13260.00, 1, 15, 'DES-SET-001', 40, 2, 1, 'images/products/set-destornilladores.jpg', 'ToolMaster', 'TM-12SET', 12),
('Soldadora Inverter 200A', 'Soldadora inverter profesional de 200 amperios. Tecnología IGBT, portátil y eficiente. Incluye cables y porta electrodo.', 'Soldadora inverter 200A tecnología IGBT portátil', 185000.00, 157250.00, 1, 15, 'SOL-200-001', 12, 6, 1, 'images/products/soldadora-inverter.jpg', 'WeldPro', 'WP-200I', 24),
('Guantes de Seguridad Nitrilo', 'Guantes de seguridad con recubrimiento de nitrilo. Excelente agarre y resistencia. Talla M/L/XL disponible.', 'Guantes seguridad nitrilo excelente agarre', 5200.00, NULL, 0, 0, 'GUA-NIT-001', 100, 3, 0, 'images/products/guantes-nitrilo.jpg', 'SecureGrip', 'SG-NIT', 6),
('Metro Láser Digital 40m', 'Medidor láser digital con alcance de 40 metros. Pantalla LCD, memoria de mediciones y función de área/volumen.', 'Metro láser digital 40m LCD memoria mediciones', 32400.00, NULL, 0, 0, 'MET-LAS-001', 18, 5, 1, 'images/products/metro-laser.jpg', 'PrecisionTool', 'PT-40L', 18),
('Amoladora Angular 900W', 'Amoladora angular de 900W con disco de 115mm. Motor potente, empuñadura auxiliar y protector de disco ajustable.', 'Amoladora angular 900W disco 115mm empuñadura auxiliar', 45800.00, 38930.00, 1, 15, 'AMO-900-001', 22, 1, 1, 'images/products/amoladora-angular.jpg', 'PowerGrind', 'PG-900', 12);

-- Insertar usuario administrador
INSERT INTO usuarios (nombre, apellido, email, password, rol, activo, email_verificado) VALUES
('Admin', 'Sistema', 'admin@pinchesupplies.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, 1);
-- Contraseña: password123

-- Insertar configuraciones básicas
INSERT INTO configuracion (clave, valor, descripcion, tipo) VALUES
('sitio_nombre', 'Pinche Supplies', 'Nombre del sitio web', 'texto'),
('sitio_descripcion', 'Tu tienda de confianza para suministros industriales y herramientas profesionales', 'Descripción del sitio', 'texto'),
('contacto_telefono', '+54 11 4000-5000', 'Teléfono de contacto', 'texto'),
('contacto_email', 'info@pinchesupplies.com', 'Email de contacto', 'texto'),
('contacto_direccion', 'Av. Corrientes 1234, CABA', 'Dirección física', 'texto'),
('envio_gratis_minimo', '50000', 'Monto mínimo para envío gratis', 'numero'),
('costo_envio_estandar', '5000', 'Costo de envío estándar', 'numero'),
('whatsapp_numero', '5411400050000', 'Número de WhatsApp', 'texto'),
('redes_facebook', '#', 'URL de Facebook', 'texto'),
('redes_instagram', '#', 'URL de Instagram', 'texto'),
('redes_twitter', '#', 'URL de Twitter', 'texto');