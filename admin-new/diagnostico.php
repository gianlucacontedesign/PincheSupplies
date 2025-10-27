<?php
/**
 * DIAGNÓSTICO DE CONEXIÓN - PANEL ADMIN NUEVO
 * Te dice exactamente qué está pasando con tu Docker/MySQL
 */

echo "🔍 DIAGNÓSTICO DE CONEXIÓN\n";
echo "==========================\n\n";

// Configuraciones a probar
$configs = [
    ['host' => 'db', 'user' => 'root', 'pass' => 'pinche123', 'name' => 'Configuración Docker (pinche123)'],
    ['host' => 'db', 'user' => 'root', 'pass' => '', 'name' => 'Configuración Docker (sin password)'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => '', 'name' => 'Configuración local'],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => '', 'name' => 'Configuración IP local']
];

foreach ($configs as $config) {
    echo "🔌 Probando: {$config['name']}\n";
    echo "   Host: {$config['host']}\n";
    echo "   User: {$config['user']}\n";
    echo "   Pass: " . ($config['pass'] ? '***' : '(vacío)') . "\n";
    
    try {
        $pdo = new PDO(
            "mysql:host={$config['host']};charset=utf8",
            $config['user'],
            $config['pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        echo "   ✅ CONEXIÓN EXITOSA\n";
        
        // Verificar base de datos
        try {
            $pdo->exec("USE pinche_supplies");
            echo "   ✅ Base de datos 'pinche_supplies' existe\n";
            
            // Verificar tablas
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            echo "   📋 Tablas encontradas: " . count($tables) . "\n";
            
            if (in_array('categorias', $tables)) {
                $stmt = $pdo->query("SELECT COUNT(*) as count FROM categorias");
                $count = $stmt->fetch()['count'];
                echo "   📁 Categorías: {$count}\n";
            }
            
            echo "   🎯 USAR ESTA CONFIGURACIÓN\n\n";
            
            // Guardar configuración que funciona
            file_put_contents(__DIR__ . '/config-working.txt', json_encode($config));
            break;
            
        } catch (PDOException $e) {
            echo "   ⚠️  Servidor conecta pero base de datos no existe\n";
            echo "      Error: " . $e->getMessage() . "\n";
        }
        
    } catch (PDOException $e) {
        echo "   ❌ Error: " . $e->getMessage() . "\n";
    }
    echo "\n";
}

echo "📋 COMANDOS ÚTILES DE DOCKER:\n";
echo "=============================\n";
echo "Ver contenedores: docker ps -a\n";
echo "Ver logs MySQL: docker logs NOMBRE_CONTENEDOR_MYSQL\n";
echo "Reiniciar: docker-compose restart\n";
echo "Iniciar: docker-compose up -d\n\n";

echo "🎯 Si encontraste una configuración que funciona,\n";
echo "   ejecuta: php admin-new/setup-simple.php\n";
?>