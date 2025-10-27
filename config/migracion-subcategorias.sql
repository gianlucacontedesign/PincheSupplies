-- =========================================================
-- MIGRACIÓN: SISTEMA DE SUBCATEGORÍAS
-- =========================================================
-- Este script agrega soporte para subcategorías jerárquicas

USE pinche_supplies;

-- =========================================================
-- 1. AGREGAR CAMPO PARENT_ID A CATEGORÍAS
-- =========================================================
ALTER TABLE categorias 
ADD COLUMN parent_id INT NULL DEFAULT NULL AFTER id,
ADD COLUMN orden INT DEFAULT 0 AFTER descripcion,
ADD FOREIGN KEY (parent_id) REFERENCES categorias(id) ON DELETE CASCADE;

-- =========================================================
-- 2. ACTUALIZAR ESTRUCTURA DE PRODUCTOS PARA USAR CATEGORIA_ID
-- =========================================================
-- Agregar campo categoria_id si no existe
ALTER TABLE productos 
ADD COLUMN categoria_id INT NULL AFTER categoria,
ADD COLUMN destacado BOOLEAN DEFAULT FALSE AFTER activo,
ADD COLUMN image_url VARCHAR(500) NULL AFTER imagen,
ADD FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL;

-- =========================================================
-- 3. INSERTAR CATEGORÍAS PRINCIPALES ACTUALIZADAS
-- =========================================================
-- Limpiar y recrear categorías con estructura jerárquica
DELETE FROM categorias WHERE id > 0;
ALTER TABLE categorias AUTO_INCREMENT = 1;

-- Categorías principales
INSERT INTO categorias (id, nombre, descripcion, parent_id, orden, activo) VALUES
-- CATEGORÍAS PRINCIPALES (parent_id = NULL)
(1, 'Máquinas y Equipos', 'Máquinas de tatuar, fuentes y equipos profesionales', NULL, 1, 1),
(2, 'Tintas y Pigmentos', 'Tintas, pigmentos y colores para tatuajes', NULL, 2, 1),
(3, 'Agujas', 'Agujas de diferentes tipos y medidas', NULL, 3, 1),
(4, 'Cartuchos', 'Cartuchos desechables para máquinas', NULL, 4, 1),
(5, 'Accesorios', 'Accesorios y complementos para tatuajes', NULL, 5, 1),
(6, 'Cuidado y Cicatrización', 'Productos para el cuidado post-tatuaje', NULL, 6, 1),
(7, 'Termo Copiadoras', 'Equipos para transferir diseños', NULL, 7, 1),
(8, 'Old School', 'Equipos y accesorios tradicionales', NULL, 8, 1),
(9, 'Fuentes Inalámbricas', 'Fuentes de poder inalámbricas', NULL, 9, 1),
(10, 'Stroke Regulable', 'Equipos con stroke ajustable', NULL, 10, 1),
(11, 'PMU & SMP Supplies', 'Productos para micropigmentación', NULL, 11, 1);

-- =========================================================
-- 4. INSERTAR SUBCATEGORÍAS
-- =========================================================
INSERT INTO categorias (nombre, descripcion, parent_id, orden, activo) VALUES
-- SUBCATEGORÍAS DE MÁQUINAS Y EQUIPOS (parent_id = 1)
('Máquinas Rotativas', 'Máquinas rotativas profesionales', 1, 1, 1),
('Máquinas de Bobinas', 'Máquinas tradicionales de bobinas', 1, 2, 1),
('Pen Inalámbricas', 'Máquinas tipo pen sin cables', 1, 3, 1),
('Fuentes de Poder', 'Fuentes de alimentación para máquinas', 1, 4, 1),
('Pedales y Cables', 'Pedales, cables y conectores', 1, 5, 1),

-- SUBCATEGORÍAS DE TINTAS Y PIGMENTOS (parent_id = 2)
('Tintas Negras', 'Tintas negras de diferentes marcas', 2, 1, 1),
('Tintas de Colores', 'Tintas de colores variados', 2, 2, 1),
('Sets de Tintas', 'Conjuntos de tintas por marca o temática', 2, 3, 1),
('Kuro Sumi', 'Tintas marca Kuro Sumi', 2, 4, 1),
('Eternal Ink', 'Tintas marca Eternal Ink', 2, 5, 1),
('World Famous', 'Tintas marca World Famous', 2, 6, 1),

-- SUBCATEGORÍAS DE AGUJAS (parent_id = 3)
('Round Liner (RL)', 'Agujas para líneas redondas', 3, 1, 1),
('Round Shader (RS)', 'Agujas para sombreado redondo', 3, 2, 1),
('Magnum (M1)', 'Agujas magnum de una fila', 3, 3, 1),
('Curved Magnum (CM)', 'Agujas magnum curvas', 3, 4, 1),
('Flat Shader (F)', 'Agujas planas para sombreado', 3, 5, 1),

-- SUBCATEGORÍAS DE CARTUCHOS (parent_id = 4)
('Cartuchos Cheyenne', 'Cartuchos marca Cheyenne', 4, 1, 1),
('Cartuchos Bishop', 'Cartuchos marca Bishop', 4, 2, 1),
('Cartuchos Kwadron', 'Cartuchos marca Kwadron', 4, 3, 1),
('Cartuchos Genericos', 'Cartuchos de marcas genéricas', 4, 4, 1),

-- SUBCATEGORÍAS DE ACCESORIOS (parent_id = 5)
('Grips y Tips', 'Grips, tips y boquillas', 5, 1, 1),
('Cubiertas Protectoras', 'Cubiertas para máquinas y cables', 5, 2, 1),
('Transferencia', 'Papeles y productos de transferencia', 5, 3, 1),
('Contenedores de Tinta', 'Caps, contenedores y recipientes', 5, 4, 1),
('Mobiliario', 'Camillas, sillas y muebles para estudio', 5, 5, 1),

-- SUBCATEGORÍAS DE CUIDADO (parent_id = 6)
('Cremas Cicatrizantes', 'Cremas para el cuidado post-tatuaje', 6, 1, 1),
('Jabones Especiales', 'Jabones para limpiar tatuajes', 6, 2, 1),
('Películas Protectoras', 'Películas adhesivas protectoras', 6, 3, 1),
('Antisépticos', 'Productos antisépticos y desinfectantes', 6, 4, 1);

-- =========================================================
-- 5. MIGRAR PRODUCTOS EXISTENTES A CATEGORIA_ID
-- =========================================================
-- Actualizar productos existentes para usar categoria_id basado en categoria (texto)
UPDATE productos p 
JOIN categorias c ON LOWER(p.categoria) = LOWER(c.nombre) 
SET p.categoria_id = c.id 
WHERE p.categoria IS NOT NULL;

-- =========================================================
-- 6. CREAR VISTA PARA CATEGORÍAS CON JERARQUÍA
-- =========================================================
CREATE OR REPLACE VIEW vista_categorias_completa AS
SELECT 
    c.id,
    c.nombre,
    c.descripcion,
    c.parent_id,
    c.orden,
    c.activo,
    CASE 
        WHEN c.parent_id IS NULL THEN c.nombre
        ELSE CONCAT(p.nombre, ' > ', c.nombre)
    END as nombre_completo,
    CASE 
        WHEN c.parent_id IS NULL THEN 'principal'
        ELSE 'subcategoria'
    END as tipo,
    p.nombre as categoria_padre,
    (SELECT COUNT(*) FROM productos WHERE categoria_id = c.id) as total_productos
FROM categorias c
LEFT JOIN categorias p ON c.parent_id = p.id
ORDER BY 
    COALESCE(c.parent_id, c.id), 
    c.orden, 
    c.nombre;

-- =========================================================
-- 7. CREAR ÍNDICES PARA OPTIMIZACIÓN
-- =========================================================
CREATE INDEX idx_categorias_parent ON categorias(parent_id);
CREATE INDEX idx_categorias_orden ON categorias(orden);
CREATE INDEX idx_productos_categoria ON productos(categoria_id);
CREATE INDEX idx_productos_destacado ON productos(destacado);

-- =========================================================
-- 8. MOSTRAR RESUMEN
-- =========================================================
SELECT 'MIGRACIÓN DE SUBCATEGORÍAS COMPLETADA' as mensaje;
SELECT 'Categorías principales creadas:' as info, COUNT(*) as cantidad FROM categorias WHERE parent_id IS NULL;
SELECT 'Subcategorías creadas:' as info, COUNT(*) as cantidad FROM categorias WHERE parent_id IS NOT NULL;
SELECT 'Vista de categorías jerárquicas creada: vista_categorias_completa' as info;