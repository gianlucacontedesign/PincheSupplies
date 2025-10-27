<?php
/**
 * Limpieza Rápida del Workspace
 * Elimina archivos innecesarios de forma directa
 */

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }

    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data || !isset($data['action'])) {
        throw new Exception('Acción no válida');
    }

    switch ($data['action']) {
        case 'delete_all':
            $result = eliminarTodo();
            break;
        case 'conservative_clean':
            $result = limpiezaConservadora();
            break;
        default:
            throw new Exception('Acción no reconocida');
    }

    echo json_encode($result);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

function eliminarTodo() {
    $archivosEliminar = [
        // Archivos obsoletos del logo
        'ajustar-logo.html',
        'apply-logo.php',
        'diagnostico-logo.php',
        'instalar-logos.php',
        'logo-styles.css',
        'manual-logo.html',
        'replace-logo.php',
        'subir-logo.html',
        'subir-logo-simple.html',
        'upload-logo.php',
        'upload-logo-simple.php',
        'resize-logo.php',
        'reparar-carrito.sql',
        'test-carrito.js',
        
        // Documentación duplicada
        'productos-old.php',
        'ADMIN-ROSAMONKEY-RENOVADO.md',
        'CAMBIOS-ROSA-MONKEY-ACTUALIZADOS.md',
        'DOCUMENTACION-PAGINAS-PRINCIPALES.md',
        'PAGINAS-CORREGIDAS-ESTILOS-IDENTICOS.md',
        'ROSA-MONKEY-FINAL.md',
        'ROSA-MONKEY-STYLE-GUIDE.md',
        'CONFIGURACION-MERCADOPAGO.md',
        'SISTEMA-COMPRAS-FUNCIONAL.md',
        'UPLOAD-IMAGES-GUIDE.md',
        
        // Debug/Test
        'docker-debug.php',
        'docker-test.php',
        'diagnostico-carrito.php',
        'instrucciones-blur.html'
    ];
    
    $directoriosEliminar = [
        'extract',
        'imgs',
        'browser'
    ];
    
    return ejecutarEliminacion($archivosEliminar, $directoriosEliminar, 'completa');
}

function limpiezaConservadora() {
    $archivosEliminar = [
        // Solo archivos obsoletos del logo
        'ajustar-logo.html',
        'apply-logo.php',
        'diagnostico-logo.php',
        'instalar-logos.php',
        'logo-styles.css',
        'manual-logo.html',
        'replace-logo.php',
        'subir-logo.html',
        'subir-logo-simple.html',
        'upload-logo.php',
        'upload-logo-simple.php',
        'resize-logo.php',
        'reparar-carrito.sql',
        'test-carrito.js'
    ];
    
    $directoriosEliminar = [
        'extract' // Solo eliminar directorio temporal
    ];
    
    return ejecutarEliminacion($archivosEliminar, $directoriosEliminar, 'conservadora');
}

function ejecutarEliminacion($archivos, $directorios, $tipo) {
    $eliminados = 0;
    $espacioLiberado = 0;
    $errores = [];
    
    // Eliminar archivos
    foreach ($archivos as $archivo) {
        if (file_exists($archivo)) {
            try {
                $size = filesize($archivo);
                if (unlink($archivo)) {
                    $eliminados++;
                    $espacioLiberado += $size;
                } else {
                    $errores[] = "No se pudo eliminar: $archivo";
                }
            } catch (Exception $e) {
                $errores[] = "Error eliminando $archivo: " . $e->getMessage();
            }
        }
    }
    
    // Eliminar directorios
    foreach ($directorios as $directorio) {
        if (is_dir($directorio)) {
            try {
                if (eliminarDirectorioRecursivo($directorio)) {
                    $eliminados++;
                } else {
                    $errores[] = "No se pudo eliminar directorio: $directorio";
                }
            } catch (Exception $e) {
                $errores[] = "Error eliminando directorio $directorio: " . $e->getMessage();
            }
        }
    }
    
    // Crear log de limpieza
    $logContent = "LIMPIEZA $tipo - " . date('Y-m-d H:i:s') . "\n";
    $logContent .= "==========================================\n";
    $logContent .= "Elementos eliminados: $eliminados\n";
    $logContent .= "Espacio liberado: " . formatBytes($espacioLiberado) . "\n";
    $logContent .= "Errores: " . count($errores) . "\n\n";
    
    if (!empty($errores)) {
        $logContent .= "ERRORES:\n";
        foreach ($errores as $error) {
            $logContent .= "- $error\n";
        }
    }
    
    $logContent .= "\nARCHIVOS ELIMINADOS:\n";
    foreach ($archivos as $archivo) {
        if (!file_exists($archivo)) {
            $logContent .= "✓ $archivo\n";
        }
    }
    
    $logContent .= "\nDIRECTORIOS ELIMINADOS:\n";
    foreach ($directorios as $directorio) {
        if (!is_dir($directorio)) {
            $logContent .= "✓ $directorio/\n";
        }
    }
    
    file_put_contents("limpieza-$tipo-" . date('Y-m-d-H-i') . ".log", $logContent);
    
    return [
        'success' => count($errores) === 0,
        'deleted_count' => $eliminados,
        'space_freed' => formatBytes($espacioLiberado),
        'errors' => $errores,
        'type' => $tipo,
        'message' => count($errores) === 0 ? 
            "Limpieza $tipo completada exitosamente" : 
            "Limpieza $tipo completada con algunos errores"
    ];
}

function eliminarDirectorioRecursivo($dir) {
    if (!is_dir($dir)) {
        return false;
    }
    
    $files = scandir($dir);
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            $fullPath = $dir . '/' . $file;
            if (is_dir($fullPath)) {
                eliminarDirectorioRecursivo($fullPath);
            } else {
                unlink($fullPath);
            }
        }
    }
    
    return rmdir($dir);
}

function formatBytes($size, $precision = 2) {
    if ($size === 0) return '0 B';
    
    $units = array('B', 'KB', 'MB', 'GB');
    
    for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
        $size /= 1024;
    }
    
    return round($size, $precision) . ' ' . $units[$i];
}
?>