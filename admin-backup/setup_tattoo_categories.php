<?php
/**
 * Script para crear las categorías de tatuajes para la demo
 * ⚠️ DESACTIVADO PARA EVITAR CONFLICTOS CON CATEGORÍAS PERSONALIZADAS
 * El usuario debe gestionar sus categorías desde el panel admin
 */

echo "❌ SCRIPT DESACTIVADO\n";
echo "Este script ha sido desactivado para evitar que sobrescriba las categorías personalizadas.\n";
echo "Gestiona las categorías desde el Panel de Administración.\n";
exit;

require_once '../config/database.php';

try {
    $db = getDatabaseConnection();
    
    // Limpiar categorías existentes (solo para demo)
    $db->exec("DELETE FROM categorias");
    $db->exec("ALTER TABLE categorias AUTO_INCREMENT = 1");
    
    // Categorías para el negocio de tatuajes
    $categories = [
        [
            'nombre' => 'Máquinas',
            'descripcion' => 'Máquinas de tatuar profesionales, rotativas y bobinas, para todo tipo de trabajos',
            'imagen' => 'images/categories/maquinas.jpg'
        ],
        [
            'nombre' => 'Tintas',
            'descripcion' => 'Tintas de tatuaje profesionales de alta calidad en todos los colores',
            'imagen' => 'images/categories/tintas.jpg'
        ],
        [
            'nombre' => 'Agujas',
            'descripcion' => 'Agujas de tatuaje esterilizadas, cartuchos y puntas de diversos tamaños',
            'imagen' => 'images/categories/agujas.jpg'
        ],
        [
            'nombre' => 'Accesorios',
            'descripcion' => 'Fuentes de poder, cables, grips, vaselina y accesorios para tatuajes',
            'imagen' => 'images/categories/accesorios.jpg'
        ]
    ];
    
    $stmt = $db->prepare("INSERT INTO categorias (nombre, descripcion, imagen, activo) VALUES (?, ?, ?, 1)");
    
    foreach ($categories as $category) {
        $stmt->execute([
            $category['nombre'], 
            $category['descripcion'], 
            $category['imagen']
        ]);
        echo "✅ Categoría '{$category['nombre']}' creada exitosamente\n";
    }
    
    echo "\n🎯 ¡Todas las categorías han sido creadas!\n";
    echo "Las categorías disponibles ahora son:\n";
    
    $categories = $db->query("SELECT * FROM categorias ORDER BY id")->fetchAll();
    foreach ($categories as $cat) {
        echo "- {$cat['nombre']} (ID: {$cat['id']})\n";
    }
    
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>