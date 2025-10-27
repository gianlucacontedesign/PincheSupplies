-- 🛠️ Script para REPARAR y CONFIGURAR el carrito completamente
-- Ejecutar en phpMyAdmin: http://localhost:8081

-- ========================================
-- 1️⃣ CREAR TABLA DEL CARRITO
-- ========================================

-- Eliminar tabla si ya existe (para empezar limpio)
DROP TABLE IF EXISTS carrito_items;

-- Crear la tabla carrito_items con la estructura correcta
CREATE TABLE carrito_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(255) NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL DEFAULT 1,
    fecha_agregado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
    INDEX idx_session (session_id),
    INDEX idx_producto (producto_id)
);

-- Verificar que se creó correctamente
SELECT 'Tabla carrito_items creada exitosamente' as estado;
DESCRIBE carrito_items;

-- ========================================
-- 2️⃣ VERIFICAR TABLA DE PRODUCTOS
-- ========================================

-- Contar productos existentes
SELECT COUNT(*) as total_productos FROM productos;

-- Si no hay productos, crear algunos de ejemplo
INSERT IGNORE INTO productos (nombre, descripcion, descripcion_corta, precio, sku, stock, categoria_id, destacado, imagen, marca) VALUES
('Máquina Rotativa Premium', 'Máquina de tatuar rotativa profesional con motor silencioso y ajuste de velocidad. Ideal para líneas y sombreado.', 'Máquina rotativa profesional motor silencioso', 45000.00, 'MAQ-ROT-001', 15, 1, 1, 'images/products/maquina-rotativa.jpg', 'TattooTech'),
('Set Tintas Básicas 8 Colores', 'Set de 8 tintas básicas para tatuaje. Colores: negro, rojo, azul, verde, amarillo, naranja, púrpura, blanco.', 'Set 8 tintas básicas colores esenciales', 12500.00, 'TIN-SET-001', 25, 2, 1, 'images/products/set-tintas.jpg', 'InkMaster'),
('Cartuchos Desechables 1RL', 'Cartuchos de agujas desechables 1 Round Liner. Estériles y listos para usar. Caja de 20 unidades.', 'Cartuchos 1RL desechables caja 20 unidades', 8900.00, 'CAR-1RL-001', 50, 3, 1, 'images/products/cartuchos-1rl.jpg', 'NeedlePro'),
('Fuente de Poder Digital', 'Fuente de poder digital con display LCD. Control preciso de voltaje y pantalla de información.', 'Fuente poder digital LCD control preciso', 32000.00, 'FUE-DIG-001', 10, 4, 1, 'images/products/fuente-poder.jpg', 'PowerSupply'),
('Grip Ergonómico 25mm', 'Grip ergonómico de aluminio anodizado. Diámetro 25mm, longitud 100mm. Conexión universal.', 'Grip aluminio 25mm ergonómico universal', 4500.00, 'GRI-ERG-001', 30, 4, 0, 'images/products/grip-ergonomico.jpg', 'GripTech'),
('Tinta Negra Premium 30ml', 'Tinta negra premium de alta densidad. Botella de 30ml. Formulación vegana sin metales pesados.', 'Tinta negra 30ml alta densidad vegana', 3200.00, 'TIN-NEG-001', 40, 2, 1, 'images/products/tinta-negra.jpg', 'InkMaster'),
('Agujas 1203RL Caja 50', 'Agujas tradicionales 1203RL para delineado. Caja de 50 unidades estériles.', 'Agujas 1203RL delineado caja 50 unidades', 15600.00, 'AGU-1203-001', 20, 3, 0, 'images/products/agujas-1203rl.jpg', 'NeedlePro'),
('Vaselina Estéril 250g', 'Vaselina estéril para tatuajes. Envase de 250g con tapa hermética. Sin fragancias.', 'Vaselina estéril 250g sin fragancia', 2800.00, 'VAS-EST-001', 35, 4, 0, 'images/products/vaselina.jpg', 'TattooSupplies');

-- ========================================
-- 3️⃣ VERIFICAR TABLA DE CATEGORÍAS
-- ========================================

-- Verificar si existen categorías
SELECT COUNT(*) as total_categorias FROM categorias;

-- Si no hay categorías, crear las básicas
INSERT IGNORE INTO categorias (nombre, descripcion) VALUES
('Máquinas', 'Máquinas de tatuar, equipos y accesorios principales'),
('Tintas', 'Tintas y pigmentos para tatuajes de todos los colores'),
('Agujas', 'Agujas, cartuchos y elementos desechables'),
('Accesorios', 'Accesorios, fuentes de poder y elementos complementarios');

-- ========================================
-- 4️⃣ VERIFICACIÓN FINAL
-- ========================================

-- Mostrar resumen final
SELECT '=== RESUMEN FINAL ===' as info;
SELECT COUNT(*) as productos_totales FROM productos;
SELECT COUNT(*) as categorias_totales FROM categorias;
SELECT COUNT(*) as items_carrito FROM carrito_items;

-- Mostrar algunos productos para verificar
SELECT 'Primeros 5 productos:' as info;
SELECT id, nombre, precio, stock FROM productos LIMIT 5;

-- Mostrar categorías
SELECT 'Categorías disponibles:' as info;
SELECT id, nombre FROM categorias;

SELECT '✅ ¡CONFIGURACIÓN COMPLETADA!' as resultado;