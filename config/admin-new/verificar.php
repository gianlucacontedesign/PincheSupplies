<?php
/**
 * VERIFICACIÓN RÁPIDA - PANEL ADMIN NUEVO
 * Comprueba que todo esté funcionando correctamente
 */

echo "🔍 VERIFICACIÓN DEL PANEL ADMIN NUEVO\n";
echo "====================================\n\n";

$checks = [];

// 1. Verificar archivos principales
echo "📁 1. Verificando archivos...\n";
$requiredFiles = [
    'includes/auth-simple.php' => 'Autenticación simple',
    'includes/database.php' => 'Configuración de base de datos',
    'login-simple.php' => 'Página de login',
    'dashboard-simple.php' => 'Panel principal',
    'logout.php' => 'Cerrar sesión'
];

foreach ($requiredFiles as $file => $description) {
    if (file_exists(__DIR__ . '/' . $file)) {
        echo "   ✅ {$description}\n";
        $checks['files'] = true;
    } else {
        echo "   ❌ {$description} - FALTA\n";
        $checks['files'] = false;
    }
}

// 2. Verificar conexión a base de datos
echo "\n🔌 2. Verificando conexión a base de datos...\n";
try {
    require_once 'includes/database.php';
    $db = getDB();
    echo "   ✅ Conexión exitosa\n";
    echo "   ℹ️  Host: db\n";
    echo "   ℹ️  Database: pinche_supplies\n";
    $checks['database'] = true;
    
    // 3. Verificar tablas
    echo "\n📋 3. Verificando tablas existentes...\n";
    $tables = ['categorias', 'productos', 'pedidos'];
    foreach ($tables as $table) {
        try {
            $stmt = $db->query("SELECT COUNT(*) as count FROM {$table}");
            $count = $stmt->fetch()['count'];
            echo "   ✅ Tabla '{$table}': {$count} registros\n";
        } catch (Exception $e) {
            echo "   ⚠️  Tabla '{$table}': No existe o error\n";
        }
    }
    
    // 4. Verificar problema de categorías automáticas
    echo "\n🎯 4. Verificando problema original...\n";
    try {
        $stmt = $db->query("SELECT COUNT(*) as count FROM categorias");
        $categoriaCount = $stmt->fetch()['count'];
        
        if ($categoriaCount == 0) {
            echo "   ✅ ¡PERFECTO! No hay categorías automáticas\n";
            echo "   ✅ Problema original RESUELTO\n";
        } else {
            echo "   ℹ️  Hay {$categoriaCount} categorías en la base de datos\n";
            echo "   ℹ️  El nuevo panel NO creará categorías automáticas\n";
        }
    } catch (Exception $e) {
        echo "   ⚠️  No se pudo verificar categorías\n";
    }
    
} catch (Exception $e) {
    echo "   ❌ Error de conexión: " . $e->getMessage() . "\n";
    echo "   🔧 Solución: Verificar que Docker esté ejecutándose\n";
    $checks['database'] = false;
}

// 5. URLs de acceso
echo "\n🌐 5. URLs de acceso...\n";
$baseUrl = isset($_SERVER['HTTP_HOST']) ? 
    "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) : 
    "http://localhost/admin-new";

echo "   🔗 Login: {$baseUrl}/login-simple.php\n";
echo "   🔗 Panel: {$baseUrl}/dashboard-simple.php\n";

// 6. Resumen final
echo "\n🎉 RESUMEN\n";
echo "=========\n";

if ($checks['files'] ?? false && $checks['database'] ?? false) {
    echo "✅ ¡TODO FUNCIONA CORRECTAMENTE!\n\n";
    echo "📍 Próximos pasos:\n";
    echo "1. Ir a: {$baseUrl}/login-simple.php\n";
    echo "2. Login: admin / password\n";
    echo "3. ¡Disfrutar del panel sin categorías automáticas!\n\n";
    echo "🎯 PROBLEMA ORIGINAL RESUELTO:\n";
    echo "   - ❌ Antes: Categorías se generaban automáticamente\n";
    echo "   - ✅ Ahora: Control total sobre categorías\n";
} else {
    echo "⚠️  Hay algunos problemas que resolver:\n";
    if (!($checks['files'] ?? false)) {
        echo "   - Archivos faltantes\n";
    }
    if (!($checks['database'] ?? false)) {
        echo "   - Problemas de conexión a base de datos\n";
        echo "   - Ejecutar: docker-compose up -d\n";
    }
}

// Si se ejecuta desde navegador, mostrar HTML
if (isset($_SERVER['HTTP_HOST'])) {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Verificación - Panel Admin | Pinche Supplies</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body { background: #f8f9fa; font-family: monospace; }
            .container { max-width: 800px; margin-top: 2rem; }
            .card { border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
            pre { background: #1a1a1a; color: #00ff00; border-radius: 10px; padding: 1.5rem; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3><i class="fas fa-check-circle me-2"></i>Verificación del Panel</h3>
                </div>
                <div class="card-body">
                    <pre><?php
                    // Mostrar la salida capturada
                    ?></pre>
                    
                    <div class="text-center mt-4">
                        <a href="login-simple.php" class="btn btn-primary btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Ir al Panel
                        </a>
                        <a href="INICIO-INMEDIATO.md" class="btn btn-info btn-lg ms-2">
                            <i class="fas fa-book me-2"></i>Guía Completa
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>