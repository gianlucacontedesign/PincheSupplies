<?php
// Instalador automático para Docker
echo "<h2>🐳 Instalador Pinche Supplies - Docker</h2>";

try {
    // Conexión usando variables de entorno de Docker
    $host = 'db';
    $dbname = 'pinche_supplies';
    $username = 'root';
    $password = 'pinche123';
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "✅ Conexión exitosa a la base de datos<br><br>";
    
    // Crear tablas manualmente
    echo "<h3>Creando tablas...</h3>";
    
    $tables = [
        "CREATE TABLE IF NOT EXISTS `categories` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(100) NOT NULL,
            `description` text,
            `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",
        
        "CREATE TABLE IF NOT EXISTS `products` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `name` varchar(200) NOT NULL,
            `description` text,
            `price` decimal(10,2) NOT NULL,
            `category_id` int(11) DEFAULT NULL,
            `image_url` varchar(500) DEFAULT NULL,
            `stock` int(11) DEFAULT '0',
            `featured` tinyint(1) DEFAULT '0',
            `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `fk_category` (`category_id`),
            CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",
        
        "CREATE TABLE IF NOT EXISTS `cart_items` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `session_id` varchar(100) NOT NULL,
            `product_id` int(11) NOT NULL,
            `quantity` int(11) NOT NULL DEFAULT '1',
            `added_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `fk_product` (`product_id`),
            CONSTRAINT `fk_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
    ];
    
    foreach ($tables as $table_sql) {
        try {
            $pdo->exec($table_sql);
            if (preg_match('/CREATE TABLE.*?`(\w+)`/i', $table_sql, $matches)) {
                echo "✅ Tabla '{$matches[1]}' creada<br>";
            }
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'already exists') !== false) {
                if (preg_match('/CREATE TABLE.*?`(\w+)`/i', $table_sql, $matches)) {
                    echo "⚠️ Tabla '{$matches[1]}' ya existe<br>";
                }
            } else {
                echo "❌ Error: " . $e->getMessage() . "<br>";
            }
        }
    }
    
    // Insertar categorías de ejemplo
    echo "<br><h3>Agregando datos de ejemplo...</h3>";
    
    $sample_data = [
        "INSERT IGNORE INTO categories (id, name, description) VALUES 
            (1, 'Herramientas Eléctricas', 'Taladros, sierras, pulidoras y más'),
            (2, 'Herramientas Manuales', 'Martillos, destornilladores, llaves'),
            (3, 'Ferretería', 'Tornillos, clavos, adhesivos'),
            (4, 'Medición', 'Niveles, cintas métricas, escuadras'),
            (5, 'Organización', 'Cajas de herramientas, estantes');",
        
        "INSERT IGNORE INTO products (name, description, price, category_id, image_url, stock, featured) VALUES 
            ('Taladro Profesional', 'Taladro percutor de 650W con mandril de 13mm', 89.99, 1, 'images/taladro.jpg', 15, 1),
            ('Martillo de Carpintero', 'Martillo con mango ergonómico de fibra de vidrio', 24.50, 2, 'images/martillo.jpg', 30, 0),
            ('Set Destornilladores', 'Set de 12 destornilladores de precisión', 34.90, 2, 'images/destornilladores.jpg', 20, 1),
            ('Sierra Circular', 'Sierra circular eléctrica de 1400W', 145.00, 1, 'images/sierra.jpg', 8, 1),
            ('Nivel Laser', 'Nivel láser verde de 3 líneas', 78.90, 4, 'images/nivel.jpg', 6, 1),
            ('Llaves Inglesas Set', 'Juego de 3 llaves inglesas', 42.75, 2, 'images/llaves.jpg', 12, 0),
            ('Caja Herramientas', 'Caja metálica con 3 niveles', 55.60, 5, 'images/caja.jpg', 10, 0),
            ('Taladro Inalámbrico', 'Taladro 20V con batería de litio', 120.00, 1, 'images/taladro-inalambrico.jpg', 18, 1);"
    ];
    
    foreach ($sample_data as $data_sql) {
        try {
            $pdo->exec($data_sql);
            echo "✅ Datos de ejemplo agregados<br>";
        } catch (PDOException $e) {
            echo "⚠️ Algunos datos ya existen<br>";
        }
    }
    
    echo "<br><h3>🎉 ¡Instalación completada exitosamente!</h3>";
    echo "<div style='background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<strong>✅ Base de datos configurada correctamente</strong><br>";
    echo "• Tablas creadas: categories, products, cart_items<br>";
    echo "• Categorías agregadas: 5<br>";
    echo "• Productos de ejemplo: 8<br>";
    echo "</div>";
    
    echo "<div style='text-align: center; margin: 30px 0;'>";
    echo "<a href='../admin/' style='background: #dc2626; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-right: 10px;'>🛠️ Ir al Panel Admin</a>";
    echo " <a href='../' style='background: #1a1a1a; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;'>🌐 Ver Sitio Web</a>";
    echo "</div>";
    
    echo "<div style='background: #f8f9fa; border: 1px solid #dee2e6; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
    echo "<h4>📋 Credenciales de acceso:</h4>";
    echo "<strong>Panel Admin:</strong> http://localhost:8080/admin/<br>";
    echo "<strong>Usuario:</strong> admin<br>";
    echo "<strong>Contraseña:</strong> pinche123<br><br>";
    echo "<strong>phpMyAdmin:</strong> http://localhost:8081<br>";
    echo "<strong>Usuario:</strong> root<br>";
    echo "<strong>Contraseña:</strong> pinche123";
    echo "</div>";
    
} catch (PDOException $e) {
    echo "❌ Error de conexión: " . $e->getMessage();
    echo "<br><br>Verifica que Docker esté corriendo: <code>docker-compose ps</code>";
    echo "<br><br><a href='../' style='background: #6c757d; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Volver al Inicio</a>";
}
?>

<style>
body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background: #f8f9fa;
}
h2, h3 {
    color: #343a40;
    margin-bottom: 20px;
}
h2 {
    text-align: center;
    margin-bottom: 30px;
}
</style>