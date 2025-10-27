<?php
require_once 'config/database.php';

echo "🔧 CORRIGIENDO ESTRUCTURA DE TABLAS PARA CHECKOUT\n";
echo "===============================================\n\n";

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    echo "✅ Conexión establecida\n\n";
    
    // Primero, hacer backup de datos existentes si hay alguno
    echo "💾 Verificando datos existentes...\n";
    
    $backup_needed = false;
    $existing_orders = [];
    
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as count FROM pedidos");
        $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        if ($count > 0) {
            echo "⚠️  Encontrados $count pedidos existentes\n";
            $backup_needed = true;
            
            // Hacer backup simple
            $stmt = $pdo->query("SELECT * FROM pedidos");
            $existing_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo "✅ Backup de pedidos realizado\n";
        }
    } catch (Exception $e) {
        echo "ℹ️  No hay tabla pedidos o está vacía\n";
    }
    
    echo "\n🗑️  Eliminando tablas existentes...\n";
    
    // Eliminar tablas en orden correcto (por las foreign keys)
    try {
        $pdo->exec("DROP TABLE IF EXISTS pedido_detalles");
        echo "✅ Tabla pedido_detalles eliminada\n";
    } catch (Exception $e) {
        echo "ℹ️  pedido_detalles no existía\n";
    }
    
    try {
        $pdo->exec("DROP TABLE IF EXISTS pedidos");
        echo "✅ Tabla pedidos eliminada\n";
    } catch (Exception $e) {
        echo "ℹ️  pedidos no existía\n";
    }
    
    echo "\n🏗️  Creando tablas con estructura correcta...\n";
    
    // Crear tabla pedidos con estructura correcta
    $sql_pedidos = "
    CREATE TABLE pedidos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        codigo_pedido VARCHAR(50) UNIQUE NOT NULL,
        usuario_id INT DEFAULT NULL,
        nombre_cliente VARCHAR(100) NOT NULL,
        apellido_cliente VARCHAR(100) NOT NULL,
        email_cliente VARCHAR(255) NOT NULL,
        telefono_cliente VARCHAR(20) NOT NULL,
        direccion_envio TEXT NOT NULL,
        ciudad_envio VARCHAR(100) NOT NULL,
        provincia_envio VARCHAR(100) NOT NULL,
        codigo_postal_envio VARCHAR(10) DEFAULT NULL,
        subtotal DECIMAL(10,2) NOT NULL,
        costo_envio DECIMAL(10,2) NOT NULL,
        total DECIMAL(10,2) NOT NULL,
        metodo_pago VARCHAR(50) NOT NULL,
        estado ENUM('pendiente', 'confirmado', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql_pedidos);
    echo "✅ Tabla pedidos creada\n";
    
    // Crear tabla pedido_detalles
    $sql_detalles = "
    CREATE TABLE pedido_detalles (
        id INT AUTO_INCREMENT PRIMARY KEY,
        pedido_id INT NOT NULL,
        producto_id INT NOT NULL,
        nombre_producto VARCHAR(255) NOT NULL,
        precio_unitario DECIMAL(10,2) NOT NULL,
        cantidad INT NOT NULL,
        subtotal DECIMAL(10,2) NOT NULL,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE
    )";
    
    $pdo->exec($sql_detalles);
    echo "✅ Tabla pedido_detalles creada\n";
    
    // Crear índices
    echo "\n📊 Creando índices...\n";
    
    $indices = [
        "CREATE INDEX idx_pedidos_codigo ON pedidos(codigo_pedido)",
        "CREATE INDEX idx_pedidos_email ON pedidos(email_cliente)",
        "CREATE INDEX idx_pedidos_estado ON pedidos(estado)",
        "CREATE INDEX idx_pedido_detalles_pedido ON pedido_detalles(pedido_id)",
        "CREATE INDEX idx_pedido_detalles_producto ON pedido_detalles(producto_id)"
    ];
    
    foreach ($indices as $index_sql) {
        try {
            $pdo->exec($index_sql);
            echo "✅ Índice creado\n";
        } catch (Exception $e) {
            echo "⚠️  Error creando índice: " . $e->getMessage() . "\n";
        }
    }
    
    // Restaurar datos si había backup
    if ($backup_needed && !empty($existing_orders)) {
        echo "\n🔄 Intentando restaurar pedidos existentes...\n";
        echo "⚠️  Nota: Algunos campos pueden perderse si no eran compatibles\n";
        
        foreach ($existing_orders as $order) {
            try {
                // Intentar mapear campos existentes a la nueva estructura
                $stmt = $pdo->prepare("
                    INSERT INTO pedidos (codigo_pedido, usuario_id, nombre_cliente, apellido_cliente, 
                                       email_cliente, telefono_cliente, direccion_envio, ciudad_envio, 
                                       provincia_envio, codigo_postal_envio, subtotal, costo_envio, 
                                       total, metodo_pago, estado, fecha_creacion) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                
                $stmt->execute([
                    $order['codigo_pedido'] ?? 'MIGRADO-' . time(),
                    $order['usuario_id'] ?? null,
                    $order['nombre_cliente'] ?? $order['nombre'] ?? 'Sin nombre',
                    $order['apellido_cliente'] ?? $order['apellido'] ?? 'Sin apellido', 
                    $order['email_cliente'] ?? $order['email'] ?? 'sin@email.com',
                    $order['telefono_cliente'] ?? $order['telefono'] ?? 'Sin teléfono',
                    $order['direccion_envio'] ?? $order['direccion'] ?? 'Sin dirección',
                    $order['ciudad_envio'] ?? $order['ciudad'] ?? 'Sin ciudad',
                    $order['provincia_envio'] ?? $order['provincia'] ?? 'Sin provincia',
                    $order['codigo_postal_envio'] ?? $order['codigo_postal'] ?? null,
                    $order['subtotal'] ?? $order['total'] ?? 0,
                    $order['costo_envio'] ?? 0,
                    $order['total'] ?? 0,
                    $order['metodo_pago'] ?? 'efectivo',
                    $order['estado'] ?? 'pendiente',
                    $order['fecha_creacion'] ?? date('Y-m-d H:i:s')
                ]);
                
                echo "✅ Pedido migrado\n";
            } catch (Exception $e) {
                echo "⚠️  Error migrando pedido: " . $e->getMessage() . "\n";
            }
        }
    }
    
    echo "\n🎉 ¡Estructura de base de datos corregida!\n";
    echo "✅ Sistema de checkout listo para funcionar\n\n";
    
    // Verificación final
    echo "🔍 Verificación final:\n";
    $stmt = $pdo->query("DESCRIBE pedidos");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "📋 Tabla pedidos tiene " . count($columns) . " columnas\n";
    
    $stmt = $pdo->query("DESCRIBE pedido_detalles");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "📋 Tabla pedido_detalles tiene " . count($columns) . " columnas\n";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>