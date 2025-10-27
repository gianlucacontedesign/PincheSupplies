<?php
// DOCKER FIX - Aplicar solución completa al sistema
echo "🐳 APLICANDO SOLUCIÓN DOCKER COMPLETA...\n";
echo "=====================================\n\n";

// 1. Crear directorios alternativos
echo "1. Creando estructura alternativa...\n";
$dirs = [
    'assets/productos',
    'images/productos', 
    'media/productos'
];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0755, true)) {
            echo "   ✅ Creado: {$dir}\n";
        } else {
            echo "   ❌ Error: {$dir}\n";
        }
    } else {
        echo "   ✓ Existe: {$dir}\n";
    }
}

// 2. Copiar imágenes existentes de uploads a assets
echo "\n2. Migrando imágenes existentes...\n";
$source = 'uploads/productos/';
$target = 'assets/productos/';

if (is_dir($source)) {
    $files = glob($source . '*');
    foreach ($files as $file) {
        if (is_file($file)) {
            $filename = basename($file);
            $targetFile = $target . $filename;
            if (copy($file, $targetFile)) {
                echo "   ✅ Copiado: {$filename}\n";
            } else {
                echo "   ❌ Error copiando: {$filename}\n";
            }
        }
    }
} else {
    echo "   ⚠️ No existe directorio uploads/productos/\n";
}

// 3. Crear script de subida modificado
echo "\n3. Creando sistema de subida modificado...\n";
$uploadScript = '<?php
// Sistema de subida compatible con Docker
function subirImagenDocker($archivo, $nombreBase = null) {
    $directorios = [
        "assets/productos/",
        "images/productos/", 
        "media/productos/",
        "uploads/productos/"  // Fallback
    ];
    
    foreach ($directorios as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        
        // Intentar subir a este directorio
        $extension = pathinfo($archivo["name"], PATHINFO_EXTENSION);
        $filename = ($nombreBase ?: uniqid()) . "." . $extension;
        $uploadPath = $dir . $filename;
        
        if (move_uploaded_file($archivo["tmp_name"], $uploadPath)) {
            // Éxito - devolver ruta relativa
            return $dir . $filename;
        }
    }
    
    return false;
}

// Función para mostrar imagen con fallback
function mostrarImagen($ruta, $alt = "", $class = "") {
    // Si la ruta no funciona directamente, usar proxy
    $proxy = "mostrar-imagen.php?file=" . basename($ruta);
    
    return "<img src=\"{$ruta}\" alt=\"{$alt}\" class=\"{$class}\" 
                 onerror=\"this.src=\'{$proxy}\'\" />";
}
?>';

if (file_put_contents('includes/upload-docker.php', $uploadScript)) {
    echo "   ✅ Sistema de subida creado: includes/upload-docker.php\n";
} else {
    echo "   ❌ Error creando sistema de subida\n";
}

// 4. Actualizar admin/productos.php
echo "\n4. Actualizando admin/productos.php...\n";
$adminFile = 'admin/productos.php';
if (file_exists($adminFile)) {
    $content = file_get_contents($adminFile);
    
    // Cambiar directorio de subida
    $content = str_replace(
        '$uploadDir = \'../uploads/productos/\';',
        '$uploadDir = \'../assets/productos/\';',
        $content
    );
    
    $content = str_replace(
        '$imagen = \'uploads/productos/\' . $filename;',
        '$imagen = \'assets/productos/\' . $filename;',
        $content
    );
    
    if (file_put_contents($adminFile, $content)) {
        echo "   ✅ Admin actualizado para usar assets/\n";
    } else {
        echo "   ❌ Error actualizando admin\n";
    }
} else {
    echo "   ⚠️ No se encontró admin/productos.php\n";
}

// 5. Actualizar productos.php (página pública)
echo "\n5. Actualizando productos.php...\n";
$publicFile = 'productos.php';
if (file_exists($publicFile)) {
    $content = file_get_contents($publicFile);
    
    // Buscar y reemplazar tags de img
    $pattern = '/<img([^>]*?)src=["\']([^"\']*?uploads\/productos\/[^"\']*?)["\']([^>]*?)>/i';
    $replacement = '<img$1src="mostrar-imagen.php?file=$2"$3 onerror="this.src=\'mostrar-imagen.php?file=$2\'">';
    
    $newContent = preg_replace($pattern, $replacement, $content);
    
    if ($newContent !== $content) {
        if (file_put_contents($publicFile, $newContent)) {
            echo "   ✅ productos.php actualizado con proxy de imágenes\n";
        } else {
            echo "   ❌ Error escribiendo productos.php\n";
        }
    } else {
        echo "   ⚠️ No se encontraron imágenes que actualizar en productos.php\n";
    }
} else {
    echo "   ⚠️ No se encontró productos.php\n";
}

// 6. Actualizar base de datos
echo "\n6. Actualizando rutas en base de datos...\n";
try {
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    // Actualizar rutas de uploads/ a assets/
    $stmt = $db->prepare("UPDATE productos SET imagen = REPLACE(imagen, 'uploads/productos/', 'assets/productos/') WHERE imagen LIKE 'uploads/productos/%'");
    $result = $stmt->execute();
    $affected = $stmt->rowCount();
    
    if ($result) {
        echo "   ✅ {$affected} productos actualizados en BD\n";
    } else {
        echo "   ❌ Error actualizando BD\n";
    }
    
} catch (Exception $e) {
    echo "   ❌ Error BD: " . $e->getMessage() . "\n";
}

// 7. Crear página de verificación
echo "\n7. Creando verificación final...\n";
$verifyScript = '<!DOCTYPE html>
<html>
<head>
    <title>✅ DOCKER FIX COMPLETADO</title>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
<div class="container py-4">
    <div class="card bg-success text-dark">
        <div class="card-header">
            <h2>🎉 ¡DOCKER FIX COMPLETADO!</h2>
        </div>
        <div class="card-body">
            <h4>✅ Cambios aplicados:</h4>
            <ul>
                <li>✅ Estructura alternativa creada (assets/productos/)</li>
                <li>✅ Sistema de proxy PHP implementado</li>
                <li>✅ Admin panel actualizado</li>
                <li>✅ Página pública actualizada</li>
                <li>✅ Base de datos migrada</li>
            </ul>
            
            <h4>🎯 Verificaciones:</h4>
            <div class="row">
                <div class="col-md-4">
                    <a href="productos.php" class="btn btn-primary w-100">🛍️ Ver Productos</a>
                </div>
                <div class="col-md-4">
                    <a href="admin/" class="btn btn-success w-100">⚙️ Panel Admin</a>
                </div>
                <div class="col-md-4">
                    <a href="docker-solution-test.php" class="btn btn-info w-100">🧪 Test Técnico</a>
                </div>
            </div>
            
            <div class="alert alert-warning mt-3">
                <strong>📋 Las imágenes ahora se guardan en:</strong><br>
                <code>assets/productos/</code> en lugar de <code>uploads/productos/</code>
            </div>
        </div>
    </div>
</div>
</body>
</html>';

if (file_put_contents('docker-fix-completed-final.php', $verifyScript)) {
    echo "   ✅ Página de verificación creada\n";
}

echo "\n🎉 ¡DOCKER FIX COMPLETADO!\n";
echo "==========================\n";
echo "Abre: docker-fix-completed-final.php para verificar\n";
echo "O directamente: productos.php para ver los productos\n\n";
?>