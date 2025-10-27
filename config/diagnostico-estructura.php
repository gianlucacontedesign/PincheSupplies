<?php
require_once 'config/database.php';

echo "🔍 DIAGNÓSTICO DE ESTRUCTURA DE TABLAS\n";
echo "====================================\n\n";

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    echo "✅ Conexión establecida\n\n";
    
    // Verificar si existe la tabla pedidos
    $stmt = $pdo->query("SHOW TABLES LIKE 'pedidos'");
    if ($stmt->rowCount() > 0) {
        echo "📋 ESTRUCTURA ACTUAL DE LA TABLA 'pedidos':\n";
        echo "==========================================\n";
        
        $stmt = $pdo->query("DESCRIBE pedidos");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($columns as $column) {
            echo "- {$column['Field']} | {$column['Type']} | {$column['Null']} | {$column['Key']} | {$column['Default']}\n";
        }
        
        echo "\n📋 COLUMNAS REQUERIDAS POR EL CÓDIGO:\n";
        echo "====================================\n";
        $required_columns = [
            'codigo_pedido', 'usuario_id', 'nombre_cliente', 'apellido_cliente', 
            'email_cliente', 'telefono_cliente', 'direccion_envio', 'ciudad_envio', 
            'provincia_envio', 'codigo_postal_envio', 'subtotal', 'costo_envio', 
            'total', 'metodo_pago', 'estado'
        ];
        
        $existing_columns = array_column($columns, 'Field');
        
        foreach ($required_columns as $req_col) {
            if (in_array($req_col, $existing_columns)) {
                echo "✅ $req_col (existe)\n";
            } else {
                echo "❌ $req_col (FALTA)\n";
            }
        }
        
    } else {
        echo "❌ La tabla 'pedidos' NO existe\n";
    }
    
    echo "\n";
    
    // Verificar tabla pedido_detalles
    $stmt = $pdo->query("SHOW TABLES LIKE 'pedido_detalles'");
    if ($stmt->rowCount() > 0) {
        echo "📋 ESTRUCTURA ACTUAL DE LA TABLA 'pedido_detalles':\n";
        echo "===============================================\n";
        
        $stmt = $pdo->query("DESCRIBE pedido_detalles");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($columns as $column) {
            echo "- {$column['Field']} | {$column['Type']} | {$column['Null']} | {$column['Key']} | {$column['Default']}\n";
        }
    } else {
        echo "❌ La tabla 'pedido_detalles' NO existe\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>