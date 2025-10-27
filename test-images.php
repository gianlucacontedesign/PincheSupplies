<?php
// Archivo de prueba para verificar las rutas de imágenes
require_once 'config/database.php';

echo "<h2>🔍 Test de Configuración de Imágenes</h2>";

// 1. Verificar estructura de carpetas
echo "<h3>📁 Estructura de Carpetas:</h3>";
echo "- uploads/productos/ existe: " . (is_dir('uploads/productos') ? "✅ SÍ" : "❌ NO") . "<br>";
echo "- admin/uploads/ existe: " . (is_dir('admin/uploads') ? "✅ SÍ" : "❌ NO") . "<br>";

// 2. Verificar permisos
echo "<h3>🔐 Permisos:</h3>";
echo "- uploads/productos/ escribible: " . (is_writable('uploads/productos') ? "✅ SÍ" : "❌ NO") . "<br>";
echo "- admin/uploads/ escribible: " . (is_writable('admin/uploads') ? "✅ SÍ" : "❌ NO") . "<br>";

// 3. Crear archivo de prueba
$test_file = 'uploads/productos/test.txt';
if (file_put_contents($test_file, 'test')) {
    echo "- Creación de archivos: ✅ SÍ<br>";
    unlink($test_file); // Limpiar
} else {
    echo "- Creación de archivos: ❌ NO<br>";
}

// 4. Verificar productos con imágenes en la base de datos
try {
    $database = new Database();
    $db = $database->getConnection();
    
    $stmt = $db->query("SELECT nombre, imagen FROM productos WHERE imagen IS NOT NULL AND imagen != '' LIMIT 5");
    $productos_con_imagen = $stmt->fetchAll();
    
    echo "<h3>🖼️ Productos con Imágenes en BD:</h3>";
    if (empty($productos_con_imagen)) {
        echo "- No hay productos con imágenes configuradas<br>";
    } else {
        foreach ($productos_con_imagen as $producto) {
            $imagen_existe = file_exists($producto['imagen']);
            echo "- " . htmlspecialchars($producto['nombre']) . ": " . 
                 htmlspecialchars($producto['imagen']) . " " . 
                 ($imagen_existe ? "✅" : "❌") . "<br>";
        }
    }
} catch (Exception $e) {
    echo "Error al conectar con la base de datos: " . $e->getMessage() . "<br>";
}

echo "<h3>✨ Resumen:</h3>";
echo "<p><strong>Panel Admin:</strong> <a href='admin/' target='_blank'>admin/</a></p>";
echo "<p><strong>Productos Frontend:</strong> <a href='productos.php' target='_blank'>productos.php</a></p>";
echo "<p><strong>Carpeta de Imágenes:</strong> uploads/productos/</p>";
?>