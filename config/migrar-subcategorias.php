<?php
/**
 * MIGRACIÓN: Sistema de Subcategorías
 * Este script actualiza la base de datos para soportar subcategorías jerárquicas
 */

// Configuración
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Headers para mostrar como HTML
header('Content-Type: text/html; charset=UTF-8');

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Migración: Sistema de Subcategorías</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .log-success { color: #28a745; }
        .log-error { color: #dc3545; }
        .log-warning { color: #ffc107; }
        .log-info { color: #17a2b8; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 8px; max-height: 300px; overflow-y: auto; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <h1>🔄 Migración: Sistema de Subcategorías</h1>
        <p class="text-muted">Actualizando la base de datos para soportar categorías jerárquicas</p>
        
        <div class="alert alert-info">
            <strong>ℹ️ Esta migración realizará los siguientes cambios:</strong>
            <ul>
                <li>Agregará el campo <code>parent_id</code> a la tabla categorías</li>
                <li>Creará categorías principales y subcategorías</li>
                <li>Actualizará la tabla productos para usar <code>categoria_id</code></li>
                <li>Creará una vista para mostrar la jerarquía completa</li>
            </ul>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5>📝 Progreso de la Migración</h5>
                    </div>
                    <div class="card-body">
                        <pre id="log"><?php

try {
    echo "<span class='log-info'>🔍 Verificando conexión a base de datos...</span>\n";
    
    // Incluir configuración de base de datos
    require_once 'config/database.php';
    
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        throw new Exception("No se pudo conectar a la base de datos");
    }
    
    echo "<span class='log-success'>✅ Conexión exitosa</span>\n\n";
    
    // Leer el archivo SQL de migración
    echo "<span class='log-info'>📖 Leyendo archivo de migración...</span>\n";
    $sqlFile = 'migracion-subcategorias.sql';
    
    if (!file_exists($sqlFile)) {
        throw new Exception("No se encontró el archivo de migración: $sqlFile");
    }
    
    $sql = file_get_contents($sqlFile);
    echo "<span class='log-success'>✅ Archivo leído correctamente</span>\n\n";
    
    // Dividir en statements individuales
    echo "<span class='log-info'>🔨 Ejecutando migración...</span>\n";
    
    // Remover comentarios y dividir por punto y coma
    $sql = preg_replace('/--.*$/m', '', $sql); // Remover comentarios de línea
    $sql = preg_replace('/\/\*.*?\*\//s', '', $sql); // Remover comentarios de bloque
    
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        function($stmt) { return !empty($stmt) && !preg_match('/^\s*$/', $stmt); }
    );
    
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (empty($statement)) continue;
        
        // Mostrar qué se está ejecutando (solo primeras palabras)
        $preview = substr($statement, 0, 60) . (strlen($statement) > 60 ? '...' : '');
        echo "<span class='log-info'>  ⚡ Ejecutando: " . htmlspecialchars($preview) . "</span>\n";
        
        try {
            $db->exec($statement);
            $successCount++;
            echo "<span class='log-success'>     ✅ OK</span>\n";
        } catch (Exception $e) {
            $errorCount++;
            echo "<span class='log-error'>     ❌ Error: " . htmlspecialchars($e->getMessage()) . "</span>\n";
            
            // No detener la ejecución por errores menores (como "column already exists")
            if (strpos($e->getMessage(), 'Duplicate column name') !== false ||
                strpos($e->getMessage(), 'already exists') !== false) {
                echo "<span class='log-warning'>     ⚠️  Este error es esperado si ya se ejecutó la migración antes</span>\n";
            }
        }
    }
    
    echo "\n<span class='log-info'>📊 Resumen de la migración:</span>\n";
    echo "<span class='log-success'>✅ Statements exitosos: $successCount</span>\n";
    echo "<span class='log-error'>❌ Errores: $errorCount</span>\n\n";
    
    // Verificar que la migración fue exitosa
    echo "<span class='log-info'>🔍 Verificando migración...</span>\n";
    
    // Verificar columna parent_id
    try {
        $result = $db->query("SHOW COLUMNS FROM categorias LIKE 'parent_id'");
        if ($result->rowCount() > 0) {
            echo "<span class='log-success'>✅ Campo parent_id agregado correctamente</span>\n";
        } else {
            echo "<span class='log-error'>❌ Campo parent_id no encontrado</span>\n";
        }
    } catch (Exception $e) {
        echo "<span class='log-error'>❌ Error verificando parent_id: " . $e->getMessage() . "</span>\n";
    }
    
    // Verificar categorías
    try {
        $stmt = $db->query("SELECT COUNT(*) as total FROM categorias");
        $total = $stmt->fetch()['total'];
        echo "<span class='log-success'>✅ Total de categorías en la base: $total</span>\n";
        
        $stmt = $db->query("SELECT COUNT(*) as total FROM categorias WHERE parent_id IS NULL");
        $principales = $stmt->fetch()['total'];
        echo "<span class='log-success'>✅ Categorías principales: $principales</span>\n";
        
        $stmt = $db->query("SELECT COUNT(*) as total FROM categorias WHERE parent_id IS NOT NULL");
        $subcategorias = $stmt->fetch()['total'];
        echo "<span class='log-success'>✅ Subcategorías: $subcategorias</span>\n";
        
    } catch (Exception $e) {
        echo "<span class='log-error'>❌ Error verificando categorías: " . $e->getMessage() . "</span>\n";
    }
    
    // Verificar vista
    try {
        $stmt = $db->query("SELECT COUNT(*) as total FROM vista_categorias_completa");
        $vista_total = $stmt->fetch()['total'];
        echo "<span class='log-success'>✅ Vista vista_categorias_completa creada correctamente ($vista_total registros)</span>\n";
    } catch (Exception $e) {
        echo "<span class='log-error'>❌ Error verificando vista: " . $e->getMessage() . "</span>\n";
    }
    
    echo "\n<span class='log-success'>🎉 ¡MIGRACIÓN COMPLETADA!</span>\n";
    echo "<span class='log-info'>➡️  Ahora puedes usar el sistema de subcategorías en el panel de administración</span>\n";
    
} catch (Exception $e) {
    echo "<span class='log-error'>💥 ERROR CRÍTICO: " . htmlspecialchars($e->getMessage()) . "</span>\n";
    echo "<span class='log-error'>📍 Archivo: " . $e->getFile() . " - Línea: " . $e->getLine() . "</span>\n";
}

                        ?></pre>
                    </div>
                </div>
                
                <div class="text-center mt-4">
                    <a href="admin/categorias.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-tags"></i> Ir a Gestión de Categorías
                    </a>
                    <a href="admin/dashboard-simple.php" class="btn btn-secondary">
                        <i class="fas fa-tachometer-alt"></i> Dashboard Admin
                    </a>
                    <button onclick="location.reload()" class="btn btn-outline-primary">
                        <i class="fas fa-redo"></i> Ejecutar de Nuevo
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>