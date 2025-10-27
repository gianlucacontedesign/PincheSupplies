<?php
// Completar base de datos SQLite con todas las tablas necesarias

try {
    // Crear conexión SQLite
    $db = new PDO('sqlite:/workspace/database.sqlite');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "🔧 Completando base de datos SQLite...\n";
    
    // Crear tabla productos si no existe
    $db->exec("
        CREATE TABLE IF NOT EXISTS productos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nombre TEXT NOT NULL,
            descripcion TEXT,
            precio DECIMAL(10,2) NOT NULL,
            precio_oferta DECIMAL(10,2),
            en_oferta INTEGER DEFAULT 0,
            categoria_id INTEGER,
            imagen TEXT,
            stock INTEGER DEFAULT 0,
            activo INTEGER DEFAULT 1,
            creado_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (categoria_id) REFERENCES categorias (id)
        )
    ");
    
    // Crear tabla usuarios si no existe
    $db->exec("
        CREATE TABLE IF NOT EXISTS usuarios (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nombre TEXT NOT NULL,
            email TEXT UNIQUE NOT NULL,
            password TEXT NOT NULL,
            rol TEXT DEFAULT 'user',
            activo INTEGER DEFAULT 1,
            creado_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // Crear usuario admin por defecto
    $admin_exists = $db->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'admin'")->fetchColumn();
    if ($admin_exists == 0) {
        $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
        $db->exec("INSERT INTO usuarios (nombre, email, password, rol) VALUES ('Admin', 'admin@pinchesupplies.com', '$admin_password', 'admin')");
        echo "✅ Usuario admin creado (email: admin@pinchesupplies.com, password: admin123)\n";
    }
    
    // Insertar algunos productos de ejemplo si la tabla está vacía
    $productos_count = $db->query("SELECT COUNT(*) FROM productos")->fetchColumn();
    if ($productos_count == 0) {
        $productos_ejemplo = [
            ['Máquina Rotativa Pro', 'Máquina profesional para todo tipo de tatuajes', 299.99, 1, 'maquina-rotativa-pro.jpg'],
            ['Tinta Negra Kuro Sumi', 'Tinta premium de máxima calidad', 15.99, 2, 'tinta-negra-kuro.jpg'],
            ['Agujas Liner 3RL', 'Pack de 50 agujas liner profesionales', 12.50, 3, 'agujas-liner-3rl.jpg'],
            ['Cartuchos Cheyenne 5M1', 'Pack de 20 cartuchos magnum', 22.99, 4, 'cartuchos-cheyenne-5m1.jpg'],
            ['Grip Ergonómico', 'Grip de aluminio ergonómico 25mm', 8.99, 5, 'grip-ergonomico.jpg'],
            ['Crema Aftercare Premium', 'Crema para cuidado posterior del tatuaje', 13.50, 6, 'crema-aftercare.jpg']
        ];
        
        $stmt = $db->prepare("INSERT INTO productos (nombre, descripcion, precio, categoria_id, imagen, stock, activo) VALUES (?, ?, ?, ?, ?, 50, 1)");
        
        foreach ($productos_ejemplo as $producto) {
            $stmt->execute($producto);
        }
        
        echo "✅ " . count($productos_ejemplo) . " productos de ejemplo agregados\n";
    }
    
    echo "✅ Base de datos SQLite completada exitosamente!\n";
    
    // Mostrar estadísticas
    $stats = [
        'categorias' => $db->query("SELECT COUNT(*) FROM categorias")->fetchColumn(),
        'productos' => $db->query("SELECT COUNT(*) FROM productos")->fetchColumn(),
        'usuarios' => $db->query("SELECT COUNT(*) FROM usuarios")->fetchColumn()
    ];
    
    echo "\n📊 Estadísticas de la base de datos:\n";
    foreach ($stats as $tabla => $count) {
        echo "- $tabla: $count registros\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
?>