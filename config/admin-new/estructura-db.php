<?php
/**
 * VERIFICADOR DE ESTRUCTURA DE BASE DE DATOS
 * Muestra las columnas reales de cada tabla
 */

require_once 'includes/database.php';

echo "🔍 VERIFICANDO ESTRUCTURA DE BASE DE DATOS\n";
echo "==========================================\n\n";

try {
    $db = getDB();
    
    // Listar todas las tablas
    echo "📋 Tablas en la base de datos:\n";
    $stmt = $db->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    foreach ($tables as $table) {
        echo "\n🔸 TABLA: {$table}\n";
        echo str_repeat("-", strlen($table) + 10) . "\n";
        
        try {
            $stmt = $db->query("DESCRIBE {$table}");
            $columns = $stmt->fetchAll();
            
            foreach ($columns as $column) {
                $nullable = $column['Null'] === 'YES' ? 'NULL' : 'NOT NULL';
                $default = $column['Default'] ? "DEFAULT: {$column['Default']}" : '';
                echo "   {$column['Field']} | {$column['Type']} | {$nullable} {$default}\n";
            }
            
            // Mostrar algunos datos de ejemplo si la tabla tiene datos
            $countStmt = $db->query("SELECT COUNT(*) as count FROM {$table}");
            $count = $countStmt->fetch()['count'];
            echo "   📊 Registros: {$count}\n";
            
        } catch (Exception $e) {
            echo "   ❌ Error describiendo tabla: " . $e->getMessage() . "\n";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "\n";
}

// Si se ejecuta desde navegador
if (isset($_SERVER['HTTP_HOST'])) {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Estructura de Base de Datos</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body { background: #f8f9fa; font-family: monospace; }
            pre { background: #1a1a1a; color: #00ff00; border-radius: 10px; padding: 1.5rem; }
        </style>
    </head>
    <body>
        <div class="container mt-4">
            <div class="card">
                <div class="card-header">
                    <h3>Estructura de Base de Datos</h3>
                </div>
                <div class="card-body">
                    <pre><?php
                    // La salida ya se mostró arriba
                    ?></pre>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>