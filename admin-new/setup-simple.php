<?php
/**
 * CONFIGURADOR SIMPLE - PANEL ADMIN NUEVO
 * Versión simplificada que debe funcionar con tu Docker
 */

echo "🚀 CONFIGURADOR SIMPLE - PANEL ADMIN NUEVO\n";
echo "==========================================\n\n";

// Configuración de conexión (igual que tu config original)
$host = 'db';
$dbname = 'pinche_supplies';
$username = 'root';
$password = 'pinche123';

echo "📋 Configuración:\n";
echo "   • Host: {$host}\n";
echo "   • Base de datos: {$dbname}\n";
echo "   • Usuario: {$username}\n\n";

// Paso 1: Probar conexión básica
echo "🔌 Paso 1: Probando conexión...\n";
try {
    $pdo = new PDO("mysql:host={$host};charset=utf8", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    echo "✅ Conexión al servidor MySQL exitosa\n\n";
} catch (PDOException $e) {
    echo "❌ Error conectando al servidor: " . $e->getMessage() . "\n";
    echo "🔧 Soluciones:\n";
    echo "   1. Verificar que Docker esté ejecutándose\n";
    echo "   2. Ejecutar: docker-compose up -d\n";
    echo "   3. Esperar que MySQL esté listo\n";
    exit(1);
}

// Paso 2: Verificar/crear base de datos
echo "🔌 Paso 2: Verificando base de datos...\n";
try {
    $pdo->exec("CREATE DATABASE IF NOT EXISTS {$dbname} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE {$dbname}");
    echo "✅ Base de datos '{$dbname}' lista\n\n";
} catch (PDOException $e) {
    echo "❌ Error con base de datos: " . $e->getMessage() . "\n";
    exit(1);
}

// Paso 3: Crear tabla de usuarios admin si no existe
echo "👤 Paso 3: Configurando tabla de usuarios admin...\n";
try {
    $sql = "CREATE TABLE IF NOT EXISTS usuarios_admin (
        id INT AUTO_INCREMENT PRIMARY KEY,
        usuario VARCHAR(50) UNIQUE NOT NULL,
        password_hash VARCHAR(255) NOT NULL,
        nombre_completo VARCHAR(255) NOT NULL,
        email VARCHAR(255) UNIQUE NOT NULL,
        activo BOOLEAN DEFAULT TRUE,
        ultimo_acceso TIMESTAMP NULL,
        fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
    
    $pdo->exec($sql);
    echo "✅ Tabla usuarios_admin creada/verificada\n";
} catch (PDOException $e) {
    echo "❌ Error creando tabla usuarios_admin: " . $e->getMessage() . "\n";
    exit(1);
}

// Paso 4: Crear usuario administrador
echo "🔐 Paso 4: Configurando usuario administrador...\n";
try {
    $passwordHash = password_hash('password', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO usuarios_admin (usuario, password_hash, nombre_completo, email) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash)");
    $stmt->execute(['admin', $passwordHash, 'Administrador', 'admin@pinchesupplies.com']);
    echo "✅ Usuario administrador configurado\n";
    echo "   📧 Usuario: admin\n";
    echo "   🔐 Contraseña: password\n\n";
} catch (PDOException $e) {
    echo "❌ Error configurando usuario: " . $e->getMessage() . "\n";
    exit(1);
}

// Paso 5: Verificar problema de categorías
echo "🔍 Paso 5: Verificando categorías automáticas...\n";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM categorias");
    $categoriaCount = $stmt->fetch()['count'];
    
    if ($categoriaCount > 0) {
        echo "⚠️  Encontradas {$categoriaCount} categorías en la base de datos\n";
        echo "❓ ¿Quieres eliminar las categorías automáticas? (s/n): ";
        
        if (php_sapi_name() === 'cli') {
            $input = trim(fgets(STDIN));
            if (strtolower($input) === 's' || strtolower($input) === 'y') {
                $pdo->exec("DELETE FROM categorias");
                echo "✅ Categorías automáticas eliminadas\n";
            }
        } else {
            echo "\n   Para limpiar categorías, ejecuta: DELETE FROM categorias;\n";
        }
    } else {
        echo "✅ Sin categorías automáticas - Base de datos limpia\n";
    }
} catch (PDOException $e) {
    echo "ℹ️  Tabla categorias no existe aún (normal si es primera instalación)\n";
}

echo "\n🎉 ¡CONFIGURACIÓN COMPLETADA!\n";
echo "=============================\n\n";

echo "📍 Próximos pasos:\n";
echo "1. Acceder al panel: http://localhost/admin-new/\n";
echo "2. Login: admin / password\n";
echo "3. ¡Listo para usar!\n\n";

echo "🔒 IMPORTANTE: Cambiar contraseña 'password' en producción\n";

// Si se ejecuta desde navegador, redirigir
if (isset($_SERVER['HTTP_HOST'])) {
    echo "<script>setTimeout(() => window.location.href = 'index.php', 3000);</script>";
}
?>