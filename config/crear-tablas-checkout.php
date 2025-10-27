<?php
require_once 'config/database.php';

echo "🚀 CREANDO TABLAS PARA SISTEMA DE CHECKOUT\n";
echo "=========================================\n\n";

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    // Configurar PDO para consultas múltiples
    $pdo->setAttribute(PDO::MYSQL_ATTR_USE_BUFFERED_QUERY, true);
    
    echo "✅ Conexión a MySQL establecida\n\n";
    
    // Leer el archivo SQL
    $sql_content = file_get_contents(__DIR__ . '/crear-tablas-checkout.sql');
    
    if (!$sql_content) {
        throw new Exception('No se pudo leer el archivo SQL');
    }
    
    // Dividir en consultas individuales
    $queries = array_filter(array_map('trim', explode(';', $sql_content)));
    
    echo "📋 Ejecutando consultas SQL...\n";
    
    $success_count = 0;
    foreach ($queries as $index => $query) {
        if (empty($query)) continue;
        
        try {
            $pdo->exec($query);
            $success_count++;
            echo "   ✅ Consulta " . ($index + 1) . " ejecutada\n";
        } catch (Exception $e) {
            echo "   ❌ Error en consulta " . ($index + 1) . ": " . $e->getMessage() . "\n";
        }
    }
    
    echo "\n✅ Proceso completado: {$success_count}/" . count($queries) . " consultas ejecutadas\n\n";
    
    // Verificar las tablas creadas
    echo "🔍 Verificando tablas creadas:\n";
    $tables_check = ['pedidos', 'pedido_detalles'];
    
    foreach ($tables_check as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "   ✅ Tabla '$table' creada correctamente\n";
            
            // Contar registros
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
            $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            echo "      📊 Registros: $count\n";
        } else {
            echo "   ❌ Tabla '$table' no se pudo crear\n";
        }
    }
    
    echo "\n🎉 ¡Sistema de checkout listo para funcionar!\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>