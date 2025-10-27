<?php
/**
 * DIAGNÓSTICO DE CONECTIVIDAD - PINCHE SUPPLIES
 * 
 * Verifica la conexión a la base de datos y el estado del sistema
 */

echo "🔍 DIAGNÓSTICO DE CONECTIVIDAD\n";
echo "==============================\n\n";

// Paso 1: Verificar archivo de configuración
echo "📂 1. Verificando archivo de configuración...\n";
if (file_exists('config/database.php')) {
    echo "   ✅ config/database.php existe\n";
    require_once 'config/database.php';
} else {
    echo "   ❌ config/database.php NO ENCONTRADO\n";
    exit(1);
}

// Paso 2: Verificar variables de entorno
echo "\n🌍 2. Verificando variables de entorno...\n";
$host = $_ENV['DB_HOST'] ?? 'db';
$dbname = $_ENV['DB_NAME'] ?? 'pinche_supplies';
$username = $_ENV['DB_USER'] ?? 'root';
$password = $_ENV['DB_PASSWORD'] ?? 'pinche123';

echo "   • DB_HOST: $host\n";
echo "   • DB_NAME: $dbname\n";
echo "   • DB_USER: $username\n";
echo "   • DB_PASSWORD: " . (empty($password) ? '(vacío)' : str_repeat('*', strlen($password))) . "\n";

// Paso 3: Probar conectividad básica
echo "\n🔌 3. Probando conectividad básica...\n";

try {
    // Probar conexión sin base de datos específica
    echo "   • Conectando a MySQL servidor...\n";
    $pdo_test = new PDO("mysql:host=$host", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 5
    ]);
    echo "   ✅ Servidor MySQL accesible\n";
    
    // Verificar si la base de datos existe
    echo "   • Verificando base de datos '$dbname'...\n";
    $stmt = $pdo_test->query("SHOW DATABASES LIKE '$dbname'");
    if ($stmt->rowCount() > 0) {
        echo "   ✅ Base de datos '$dbname' existe\n";
        
        // Probar conexión a la base de datos específica
        $pdo_db = new PDO("mysql:host=$host;dbname=$dbname", $username, $password, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        echo "   ✅ Conexión a '$dbname' exitosa\n";
        
        // Verificar tabla de productos
        echo "   • Verificando tabla productos...\n";
        $stmt = $pdo_db->query("SHOW TABLES LIKE 'productos'");
        if ($stmt->rowCount() > 0) {
            $stmt = $pdo_db->query("SELECT COUNT(*) as count FROM productos");
            $count = $stmt->fetch()['count'];
            echo "   ✅ Tabla productos: $count productos\n";
        } else {
            echo "   ⚠️  Tabla productos no existe\n";
        }
        
        // Verificar tabla del carrito
        echo "   • Verificando tabla carrito_items...\n";
        $stmt = $pdo_db->query("SHOW TABLES LIKE 'carrito_items'");
        if ($stmt->rowCount() > 0) {
            echo "   ✅ Tabla carrito_items existe\n";
        } else {
            echo "   ❌ Tabla carrito_items NO EXISTE (esto causa el error)\n";
        }
        
    } else {
        echo "   ⚠️  Base de datos '$dbname' no existe\n";
    }
    
} catch (PDOException $e) {
    echo "   ❌ Error de conexión: " . $e->getMessage() . "\n";
    
    echo "\n🆘 POSIBLES SOLUCIONES:\n";
    echo "=====================\n";
    echo "1. Verificar que el contenedor MySQL esté ejecutándose:\n";
    echo "   docker-compose ps\n\n";
    echo "2. Si no está ejecutándose, iniciarlo:\n";
    echo "   docker-compose up -d\n\n";
    echo "3. Verificar logs del contenedor de base de datos:\n";
    echo "   docker-compose logs db\n\n";
    echo "4. Verificar el archivo docker-compose.yml:\n";
    echo "   - Servicio 'db' debe estar definido\n";
    echo "   - Variables de entorno deben coincidir\n\n";
    exit(1);
}

echo "\n🎉 DIAGNÓSTICO COMPLETADO\n";
echo "========================\n";

// Paso 4: Resumen y recomendaciones
echo "\n📋 RESUMEN:\n";
echo "===========\n";
$stmt = $pdo_db->query("SHOW TABLES");
$tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

if (in_array('carrito_items', $tables)) {
    echo "✅ Sistema listo - El carrito debería funcionar\n";
} else {
    echo "❌ Falta tabla carrito_items\n";
    echo "\n🔧 EJECUTA ESTO PARA ARREGLAR:\n";
    echo "   docker-compose exec web php crear-carrito-solo.php\n";
}

echo "\n💡 ARCHIVOS DE CONFIGURACIÓN DISPONIBLES:\n";
echo "   • configurar-base-datos.php (configuración completa)\n";
echo "   • crear-carrito-solo.php (solo tabla carrito)\n";
echo "   • diagnostico.php (este archivo)\n\n";

?>