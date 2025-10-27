<?php
/**
 * CREAR SOLO TABLAS DEL CARRITO
 * 
 * Script rápido para crear únicamente las tablas necesarias
 * para el carrito de compras sin afectar productos existentes
 */

require_once 'config/database.php';

echo "🛒 CREANDO TABLAS DEL CARRITO\n";
echo "=============================\n\n";

try {
    // Usar la configuración de la clase Database
    $host = $_ENV['DB_HOST'] ?? 'db';
    $dbname = $_ENV['DB_NAME'] ?? 'pinche_supplies';
    $username = $_ENV['DB_USER'] ?? 'root';
    $password = $_ENV['DB_PASSWORD'] ?? 'pinche123';
    
    echo "📋 Configuración detectada:\n";
    echo "   • Host: $host\n";
    echo "   • Base de datos: $dbname\n";
    echo "   • Usuario: $username\n\n";
    
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    echo "✅ Conectado a la base de datos: $dbname\n\n";

    // Leer y ejecutar el script SQL simplificado
    $sql = file_get_contents('crear-solo-carrito.sql');
    
    if ($sql === false) {
        throw new Exception("No se pudo leer el archivo crear-solo-carrito.sql");
    }

    echo "📋 Creando tablas del carrito...\n";
    
    // Ejecutar el script
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        function($stmt) {
            return !empty($stmt) && !preg_match('/^\s*--/', $stmt);
        }
    );

    foreach ($statements as $statement) {
        if (trim($statement)) {
            try {
                $pdo->exec($statement);
                echo "✅ Ejecutado correctamente\n";
            } catch (PDOException $e) {
                if (strpos($e->getMessage(), 'already exists') !== false) {
                    echo "✅ Tabla ya existe (OK)\n";
                } else {
                    echo "⚠️  Advertencia: " . $e->getMessage() . "\n";
                }
            }
        }
    }

    // Verificar que la tabla principal se creó
    $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
    $stmt->execute(['carrito_items']);
    if ($stmt->rowCount() > 0) {
        echo "\n🎉 ¡TABLA 'carrito_items' CREADA EXITOSAMENTE!\n";
        echo "✅ El carrito ya debe funcionar\n\n";
    } else {
        echo "\n❌ Error: No se pudo crear la tabla 'carrito_items'\n";
    }
    $stmt->closeCursor();

    // Verificar estructura de la tabla productos
    echo "🔍 Verificando tabla de productos...\n";
    $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
    $stmt->execute(['productos']);
    if ($stmt->rowCount() > 0) {
        $stmt2 = $pdo->query("SELECT COUNT(*) as count FROM productos");
        $count = $stmt2->fetch()['count'];
        $stmt2->closeCursor();
        echo "✅ Tabla productos: $count productos encontrados\n";
    } else {
        echo "⚠️  Tabla productos no encontrada\n";
        echo "💡 Ejecuta 'configurar-base-datos.php' para crear todo\n";
    }
    $stmt->closeCursor();

    echo "\n🚀 ¡LISTO PARA PROBAR!\n";
    echo "====================\n";
    echo "   • Ve a productos.php\n";
    echo "   • Haz clic en 'Agregar al Carrito'\n";
    echo "   • ¡Debería funcionar! 🛒\n\n";

} catch (PDOException $e) {
    echo "❌ Error de base de datos: " . $e->getMessage() . "\n";
    echo "\n💡 VERIFICACIONES:\n";
    echo "   • ¿Está ejecutándose tu contenedor de MySQL?\n";
    echo "   • ¿Son correctos los datos en config/database.php?\n";
    echo "   • Prueba ejecutar: docker-compose ps\n\n";
    exit(1);
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>