<?php
require_once 'config/database.php';

echo "🔍 VERIFICANDO TABLAS PARA CHECKOUT\n";
echo "==================================\n\n";

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    // Verificar qué tablas existen
    $tables_needed = ['pedidos', 'pedido_detalles', 'carrito_items', 'productos'];
    
    foreach ($tables_needed as $table) {
        try {
            $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
            if ($stmt->rowCount() > 0) {
                echo "✅ Tabla '$table' existe\n";
                
                // Mostrar estructura de la tabla
                $stmt = $pdo->query("DESCRIBE $table");
                $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
                echo "   Columnas:\n";
                foreach ($columns as $column) {
                    echo "   - {$column['Field']} ({$column['Type']})\n";
                }
                echo "\n";
            } else {
                echo "❌ Tabla '$table' NO existe\n\n";
            }
        } catch (Exception $e) {
            echo "❌ Error verificando tabla '$table': " . $e->getMessage() . "\n\n";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "\n";
}
?>