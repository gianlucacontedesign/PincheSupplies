<?php
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Verificar si existe la tabla pedidos
    $stmt = $db->query("SHOW TABLES LIKE 'pedidos'");
    $table_exists = $stmt->fetch();

    if (!$table_exists) {
        // Crear tabla de pedidos
        $sql = "CREATE TABLE pedidos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT,
            fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            estado ENUM('pendiente', 'procesando', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
            total DECIMAL(10,2) NOT NULL,
            direccion_envio TEXT,
            telefono VARCHAR(20),
            email VARCHAR(100),
            notas TEXT,
            metodo_pago VARCHAR(50),
            fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX idx_usuario (usuario_id),
            INDEX idx_fecha (fecha_pedido),
            INDEX idx_estado (estado)
        )";
        
        $db->exec($sql);
        
        // Crear tabla de detalles de pedidos
        $sql = "CREATE TABLE pedido_detalles (
            id INT AUTO_INCREMENT PRIMARY KEY,
            pedido_id INT NOT NULL,
            producto_id INT NOT NULL,
            cantidad INT NOT NULL,
            precio_unitario DECIMAL(10,2) NOT NULL,
            subtotal DECIMAL(10,2) NOT NULL,
            FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
            FOREIGN KEY (producto_id) REFERENCES productos(id),
            INDEX idx_pedido (pedido_id),
            INDEX idx_producto (producto_id)
        )";
        
        $db->exec($sql);
        
        // Insertar algunos pedidos de ejemplo
        $pedidos_ejemplo = [
            ['total' => 150.00, 'estado' => 'entregado', 'email' => 'cliente1@example.com'],
            ['total' => 89.50, 'estado' => 'enviado', 'email' => 'cliente2@example.com'],
            ['total' => 230.75, 'estado' => 'procesando', 'email' => 'cliente3@example.com'],
            ['total' => 65.00, 'estado' => 'pendiente', 'email' => 'cliente4@example.com'],
            ['total' => 445.20, 'estado' => 'entregado', 'email' => 'cliente5@example.com']
        ];
        
        foreach ($pedidos_ejemplo as $pedido) {
            $stmt = $db->prepare("INSERT INTO pedidos (total, estado, email, direccion_envio, telefono) VALUES (?, ?, ?, 'Dirección de ejemplo', '1234567890')");
            $stmt->execute([$pedido['total'], $pedido['estado'], $pedido['email']]);
        }
        
        echo "✅ Tablas de pedidos creadas exitosamente con datos de ejemplo.\n";
    } else {
        echo "✅ La tabla de pedidos ya existe.\n";
    }
    
    // Verificar si existe la tabla usuarios
    $stmt = $db->query("SHOW TABLES LIKE 'usuarios'");
    $table_exists = $stmt->fetch();

    if (!$table_exists) {
        // Crear tabla de usuarios
        $sql = "CREATE TABLE usuarios (
            id INT AUTO_INCREMENT PRIMARY KEY,
            nombre VARCHAR(100) NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            telefono VARCHAR(20),
            direccion TEXT,
            fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            activo BOOLEAN DEFAULT TRUE,
            rol ENUM('cliente', 'admin') DEFAULT 'cliente',
            INDEX idx_email (email)
        )";
        
        $db->exec($sql);
        
        // Insertar usuario admin
        $admin_password = password_hash('pinche123', PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES ('Administrador', 'admin@pinchesupplies.com', ?, 'admin')");
        $stmt->execute([$admin_password]);
        
        echo "✅ Tabla de usuarios creada con usuario administrador.\n";
    } else {
        echo "✅ La tabla de usuarios ya existe.\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>