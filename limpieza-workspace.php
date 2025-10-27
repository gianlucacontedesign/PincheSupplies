<?php
/**
 * Limpieza Inteligente del Workspace
 * Analiza y elimina archivos innecesarios de forma segura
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
        case 'analyze':
            $result = analizarArchivos();
            break;
        case 'delete_category':
            $result = eliminarCategoria($data['category'], $data['files']);
            break;
        case 'clean_all':
            $result = limpiezaCompleta($data['categories']);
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

function analizarArchivos() {
    $categories = [
        'obsolete' => [],
        'duplicate' => [],
        'debug' => [],
        'empty' => []
    ];
    
    $totalFiles = 0;
    
    // Archivos obsoletos del logo (ya no necesarios)
    $obsoletePatterns = [
        'ajustar-logo.html' => 'Herramienta antigua del logo',
        'apply-logo.php' => 'Script obsoleto del logo',
        'diagnostico-logo.php' => 'Diagnóstico innecesario',
        'instalar-logos.php' => 'Instalador obsoleto',
        'logo-styles.css' => 'CSS obsoleto del logo',
        'manual-logo.html' => 'Manual innecesario',
        'replace-logo.php' => 'Script reemplazado',
        'subir-logo.html' => 'Uploader obsoleto',
        'subir-logo-simple.html' => 'Uploader obsoleto',
        'upload-logo.php' => 'Script obsoleto',
        'upload-logo-simple.php' => 'Script obsoleto',
        'resize-logo.php' => 'Redimensionador obsoleto'
    ];
    
    // Archivos duplicados/documentación redundante
    $duplicatePatterns = [
        'productos-old.php' => 'Backup innecesario',
        'ADMIN-ROSAMONKEY-RENOVADO.md' => 'Documentación duplicada',
        'CAMBIOS-ROSA-MONKEY-ACTUALIZADOS.md' => 'Documentación duplicada',
        'DOCUMENTACION-PAGINAS-PRINCIPALES.md' => 'Documentación duplicada',
        'PAGINAS-CORREGIDAS-ESTILOS-IDENTICOS.md' => 'Documentación duplicada',
        'ROSA-MONKEY-FINAL.md' => 'Documentación duplicada',
        'ROSA-MONKEY-STYLE-GUIDE.md' => 'Documentación duplicada',
        'CONFIGURACION-MERCADOPAGO.md' => 'Documentación duplicada',
        'SISTEMA-COMPRAS-FUNCIONAL.md' => 'Documentación duplicada',
        'UPLOAD-IMAGES-GUIDE.md' => 'Documentación duplicada'
    ];
    
    // Archivos de debug/test
    $debugPatterns = [
        'docker-debug.php' => 'Archivo de debug',
        'docker-test.php' => 'Archivo de test',
        'diagnostico-carrito.php' => 'Diagnóstico innecesario',
        'test-carrito.js' => 'Test innecesario'
    ];
    
    // Analizar archivos en el directorio raíz
    $files = scandir('.');
    foreach ($files as $file) {
        if ($file === '.' || $file === '..') continue;
        
        $totalFiles++;
        
        // Verificar obsoletos
        if (isset($obsoletePatterns[$file])) {
            $categories['obsolete'][] = [
                'path' => $file,
                'reason' => $obsoletePatterns[$file],
                'size' => is_file($file) ? filesize($file) : 0
            ];
        }
        // Verificar duplicados
        elseif (isset($duplicatePatterns[$file])) {
            $categories['duplicate'][] = [
                'path' => $file,
                'reason' => $duplicatePatterns[$file],
                'size' => is_file($file) ? filesize($file) : 0
            ];
        }
        // Verificar debug
        elseif (isset($debugPatterns[$file])) {
            $categories['debug'][] = [
                'path' => $file,
                'reason' => $debugPatterns[$file],
                'size' => is_file($file) ? filesize($file) : 0
            ];
        }
    }
    
    // Verificar directorios vacíos
    $emptyDirs = verificarDirectoriosVacios();
    $categories['empty'] = $emptyDirs;
    
    // Archivos adicionales específicos que pueden estar en subdirectorios
    $additionalObsolete = [
        'browser/global_browser.py' => 'Script de browser innecesario',
        'browser/browser_extension/' => 'Extensión innecesaria',
        'extract/' => 'Directorio temporal vacío',
        'imgs/' => 'Directorio de imágenes vacío',
        'tmp/' => 'Directorio temporal'
    ];
    
    foreach ($additionalObsolete as $path => $reason) {
        if (file_exists($path)) {
            if (is_dir($path)) {
                if (isDirEmpty($path)) {
                    $categories['empty'][] = [
                        'path' => $path,
                        'reason' => $reason,
                        'size' => 0
                    ];
                }
            } else {
                $categories['obsolete'][] = [
                    'path' => $path,
                    'reason' => $reason,
                    'size' => filesize($path)
                ];
            }
        }
    }
    
    return [
        'success' => true,
        'total_files' => $totalFiles,
        'categories' => $categories,
        'summary' => generarResumen($categories)
    ];
}

function verificarDirectoriosVacios() {
    $emptyDirs = [];
    $dirsToCheck = ['extract', 'imgs', 'tmp', 'browser/browser_extension'];
    
    foreach ($dirsToCheck as $dir) {
        if (is_dir($dir) && isDirEmpty($dir)) {
            $emptyDirs[] = [
                'path' => $dir,
                'reason' => 'Directorio vacío',
                'size' => 0
            ];
        }
    }
    
    return $emptyDirs;
}

function isDirEmpty($dir) {
    if (!is_dir($dir)) return false;
    
    $files = scandir($dir);
    return count($files) <= 2; // Solo . y ..
}

function eliminarCategoria($category, $files) {
    $deletedCount = 0;
    $errors = [];
    
    foreach ($files as $fileInfo) {
        $path = $fileInfo['path'];
        
        try {
            if (is_dir($path)) {
                if (rmdir($path)) {
                    $deletedCount++;
                } else {
                    $errors[] = "No se pudo eliminar directorio: $path";
                }
            } else {
                if (unlink($path)) {
                    $deletedCount++;
                } else {
                    $errors[] = "No se pudo eliminar archivo: $path";
                }
            }
        } catch (Exception $e) {
            $errors[] = "Error eliminando $path: " . $e->getMessage();
        }
    }
    
    return [
        'success' => count($errors) === 0,
        'deleted_count' => $deletedCount,
        'errors' => $errors,
        'message' => count($errors) > 0 ? 'Algunos archivos no pudieron eliminarse' : 'Categoría eliminada exitosamente'
    ];
}

function limpiezaCompleta($categories) {
    $totalDeleted = 0;
    $totalSpaceFreed = 0;
    $allErrors = [];
    
    foreach ($categories as $categoryName => $files) {
        if (empty($files)) continue;
        
        $result = eliminarCategoria($categoryName, $files);
        $totalDeleted += $result['deleted_count'];
        
        if (!empty($result['errors'])) {
            $allErrors = array_merge($allErrors, $result['errors']);
        }
        
        // Calcular espacio liberado
        foreach ($files as $fileInfo) {
            $totalSpaceFreed += $fileInfo['size'] ?? 0;
        }
    }
    
    // Crear log de limpieza
    $logContent = "LIMPIEZA DEL WORKSPACE - " . date('Y-m-d H:i:s') . "\n";
    $logContent .= "==========================================\n";
    $logContent .= "Archivos eliminados: $totalDeleted\n";
    $logContent .= "Espacio liberado: " . formatBytes($totalSpaceFreed) . "\n";
    $logContent .= "Errores: " . count($allErrors) . "\n\n";
    
    if (!empty($allErrors)) {
        $logContent .= "ERRORES:\n";
        foreach ($allErrors as $error) {
            $logContent .= "- $error\n";
        }
    }
    
    file_put_contents('limpieza-log.txt', $logContent);
    
    return [
        'success' => count($allErrors) === 0,
        'total_deleted' => $totalDeleted,
        'space_freed' => formatBytes($totalSpaceFreed),
        'errors' => $allErrors,
        'summary' => "Se eliminaron $totalDeleted archivos, liberando " . formatBytes($totalSpaceFreed),
        'log_file' => 'limpieza-log.txt'
    ];
}

function generarResumen($categories) {
    $total = 0;
    foreach ($categories as $files) {
        $total += count($files);
    }
    
    if ($total === 0) {
        return "✅ El workspace está limpio. No se encontraron archivos innecesarios.";
    }
    
    return "🧹 Se encontraron $total archivos que pueden eliminarse para limpiar el workspace.";
}

function formatBytes($size, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB');
    
    for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
        $size /= 1024;
    }
    
    return round($size, $precision) . ' ' . $units[$i];
}
?>