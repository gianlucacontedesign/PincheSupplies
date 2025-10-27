<?php
/**
 * CONFIGURAR BASE DE DATOS - PINCHE SUPPLIES
 * 
 * Este script crea todas las tablas necesarias para el funcionamiento
 * completo del carrito de compras y tienda online.
 */

require_once 'config/database.php';

echo "🚀 CONFIGURANDO BASE DE DATOS PARA PINCHE SUPPLIES\n";
echo "=================================================\n\n";

try {
    // Usar la configuración de la clase Database
    $database = new Database();
    
    // Extraer configuración de la clase (usando variables de entorno)
    $host = $_ENV['DB_HOST'] ?? 'db';
    $dbname = $_ENV['DB_NAME'] ?? 'pinche_supplies';
    $username = $_ENV['DB_USER'] ?? 'root';
    $password = $_ENV['DB_PASSWORD'] ?? 'pinche123';
    
    echo "📋 Configuración detectada:\n";
    echo "   • Host: $host\n";
    echo "   • Base de datos: $dbname\n";
    echo "   • Usuario: $username\n\n";
    
    // Conectar sin especificar base de datos para poder crearla
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_USE_BUFFERED_QUERY => true,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    echo "✅ Conexión a MySQL establecida\n\n";

    // Leer y ejecutar el script SQL
    $sql = file_get_contents('crear-base-datos.sql');
    
    if ($sql === false) {
        throw new Exception("No se pudo leer el archivo crear-base-datos.sql");
    }

    echo "📋 Ejecutando script de creación de base de datos...\n";
    
    // Dividir el SQL en statements individuales
    $statements = array_filter(
        array_map('trim', explode(';', $sql)),
        function($stmt) {
            return !empty($stmt) && !preg_match('/^\s*--/', $stmt);
        }
    );

    $successful = 0;
    $total = count($statements);

    foreach ($statements as $statement) {
        if (trim($statement)) {
            try {
                $pdo->exec($statement);
                $successful++;
            } catch (PDOException $e) {
                // Ignorar errores de "ya existe" pero mostrar otros
                if (strpos($e->getMessage(), 'already exists') === false && 
                    strpos($e->getMessage(), 'Duplicate entry') === false) {
                    echo "⚠️  Advertencia: " . $e->getMessage() . "\n";
                }
            }
        }
    }

    echo "✅ Scripts ejecutados: $successful/$total\n\n";

    // Verificar que las tablas se crearon correctamente
    $pdo->exec("USE $dbname");
    
    echo "📊 TABLAS CREADAS EN LA BASE DE DATOS:\n";
    echo "====================================\n";
    
    $required_tables = [
        'productos' => '🛍️  Productos del catálogo',
        'categorias' => '📂 Categorías de productos',
        'carrito_items' => '🛒 Items del carrito (temporal)',
        'pedidos' => '📋 Pedidos realizados',
        'pedido_items' => '📄 Detalles de pedidos',
        'usuarios' => '👤 Usuarios del sistema',
        'configuracion' => '⚙️  Configuración general'
    ];

    foreach ($required_tables as $table => $desc) {
        $stmt = $pdo->prepare("SHOW TABLES LIKE ?");
        $stmt->execute([$table]);
        if ($stmt->rowCount() > 0) {
            echo "   ✅ $table - $desc\n";
        } else {
            echo "   ❌ $table - $desc (FALTA)\n";
        }
        $stmt->closeCursor(); // Liberar el statement
    }

    // Verificar datos de ejemplo
    echo "\n📦 DATOS DE EJEMPLO:\n";
    echo "==================\n";
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM productos");
    $product_count = $stmt->fetch()['count'];
    $stmt->closeCursor();
    echo "   • Productos: $product_count\n";
    
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categorias");
    $category_count = $stmt->fetch()['count'];
    $stmt->closeCursor();
    echo "   • Categorías: $category_count\n";

    echo "\n🎉 ¡BASE DE DATOS CONFIGURADA EXITOSAMENTE!\n";
    echo "==========================================\n\n";

    echo "🛒 EL CARRITO YA DEBE FUNCIONAR CORRECTAMENTE\n";
    echo "✅ Puedes agregar productos al carrito\n";
    echo "✅ El checkout está listo para funcionar\n";
    echo "✅ Los pedidos se guardarán en la base de datos\n\n";

    if ($product_count > 0) {
        echo "💡 PRODUCTOS DE EJEMPLO INCLUIDOS:\n";
        echo "   • Ve a productos.php para ver los productos de ejemplo\n";
        echo "   • Puedes editar o eliminar estos productos\n";
        echo "   • O agregar tus propios productos reales\n\n";
    }

    echo "🔧 PRÓXIMOS PASOS:\n";
    echo "   1. Configurar tokens de MercadoPago en config/mercadopago.php\n";
    echo "   2. Personalizar productos y categorías\n";
    echo "   3. ¡Empezar a vender! 🚀\n\n";

} catch (PDOException $e) {
    echo "❌ Error de base de datos: " . $e->getMessage() . "\n";
    echo "\n💡 VERIFICACIONES:\n";
    echo "   • ¿Está ejecutándose tu contenedor de MySQL?\n";
    echo "   • ¿Son correctos los datos en config/database.php?\n";
    echo "   • ¿Tienes permisos para crear bases de datos?\n\n";
    exit(1);
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>