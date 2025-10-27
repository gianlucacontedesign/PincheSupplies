<?php
/**
 * Script para eliminar productos de prueba y limpiar la base de datos
 * Úsalo una sola vez antes de poner el sitio en producción
 */

require_once 'config/database.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "🧹 Iniciando limpieza de productos de prueba...\n\n";

    // Primero, mostrar los productos que se van a eliminar
    $stmt = $pdo->query("SELECT id, nombre, precio FROM productos WHERE descripcion LIKE '%Producto de prueba%' OR nombre LIKE '%Prueba %'");
    $productos_prueba = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($productos_prueba)) {
        echo "✅ No se encontraron productos de prueba para eliminar.\n";
        echo "💡 La base de datos ya está limpia.\n\n";
    } else {
        echo "📋 Productos de prueba encontrados:\n";
        foreach ($productos_prueba as $producto) {
            echo "   • ID: {$producto['id']} - {$producto['nombre']} - \${$producto['precio']}\n";
        }
        
        echo "\n🗑️  Eliminando productos de prueba...\n";
        
        // Eliminar productos de prueba
        $stmt = $pdo->prepare("DELETE FROM productos WHERE descripcion LIKE '%Producto de prueba%' OR nombre LIKE '%Prueba %'");
        $eliminados = $stmt->execute();
        $count = $stmt->rowCount();
        
        echo "✅ Productos eliminados: $count\n\n";
    }

    // Verificar que la tabla esté limpia
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos");
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    echo "📊 Estado final de la base de datos:\n";
    echo "   • Total de productos: $total\n";
    
    if ($total == 0) {
        echo "   • ✅ Base de datos lista para productos reales\n";
    } else {
        echo "   • ✅ Productos de prueba eliminados, productos reales conservados\n";
    }
    
    echo "\n🎉 ¡Limpieza completada exitosamente!\n";
    echo "💡 Tu sitio está listo para producción.\n\n";

} catch (PDOException $e) {
    echo "❌ Error al conectar con la base de datos: " . $e->getMessage() . "\n";
    echo "💡 Verifica que tu contenedor de base de datos esté ejecutándose.\n";
    exit(1);
} catch (Exception $e) {
    echo "❌ Error durante la limpieza: " . $e->getMessage() . "\n";
    exit(1);
}
?>