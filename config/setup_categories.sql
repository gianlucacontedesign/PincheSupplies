-- ⚠️ SCRIPT DESACTIVADO PARA EVITAR CONFLICTOS CON CATEGORÍAS PERSONALIZADAS
-- El usuario debe gestionar sus categorías desde el panel admin
-- Este script ha sido desactivado para evitar que sobrescriba las categorías del usuario

SELECT 'SCRIPT DESACTIVADO - No se ejecutarán cambios en categorías' as mensaje;

-- -- Script SQL para crear las categorías de tatuajes (DESACTIVADO)
-- -- Ejecutar en phpMyAdmin en http://localhost:8081

-- -- Limpiar categorías existentes (solo para demo) (DESACTIVADO)
-- DELETE FROM categorias;
-- ALTER TABLE categorias AUTO_INCREMENT = 1;

-- -- Insertar las nuevas categorías para tatuajes (DESACTIVADO)
-- INSERT INTO categorias (nombre, descripcion, imagen, activo) VALUES
-- ('Máquinas', 'Máquinas de tatuar profesionales, rotativas y bobinas, para todo tipo de trabajos', 'images/categories/maquinas.jpg', 1),
-- ('Tintas', 'Tintas de tatuaje profesionales de alta calidad en todos los colores', 'images/categories/tintas.jpg', 1),
-- ('Agujas', 'Agujas de tatuaje esterilizadas, cartuchos y puntas de diversos tamaños', 'images/categories/agujas.jpg', 1),
-- ('Accesorios', 'Fuentes de poder, cables, grips, vaselina y accesorios para tatuajes', 'images/categories/accesorios.jpg', 1);

-- -- Verificar que se crearon correctamente (DESACTIVADO)
-- SELECT * FROM categorias ORDER BY id;