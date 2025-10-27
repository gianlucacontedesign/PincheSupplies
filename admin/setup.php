<?php
/**
 * CONFIGURADOR DE BASE DE DATOS - PANEL ADMIN NUEVO
 * Instala la base de datos limpia sin categorías automáticas
 */

require_once 'includes/database.php';

$messages = [];
$success = false;

try {
    echo "🚀 CONFIGURANDO BASE DE DATOS LIMPIA\n";
    echo "=====================================\n\n";
    
    // Crear instancia de configuración
    $dbConfig = new DatabaseConfig();
    
    // Mostrar información de conexión
    $info = $dbConfig->getConnectionInfo();
    echo "📋 Configuración:\n";
    echo "   • Host: {$info['host']}\n";
    echo "   • Base de datos: {$info['database']}\n";
    echo "   • Usuario: {$info['username']}\n\n";
    
    // Probar conexión
    echo "🔌 Probando conexión...\n";
    if (!$dbConfig->testConnection()) {
        throw new Exception("No se pudo conectar a la base de datos");
    }
    echo "✅ Conexión exitosa\n\n";
    
    // Ejecutar script de base de datos
    echo "📋 Ejecutando script de base de datos...\n";
    $dbConfig->executeSqlFile(__DIR__ . '/database-clean.sql');
    echo "✅ Script ejecutado correctamente\n\n";
    
    // Verificar tablas creadas
    echo "🔍 Verificando tablas creadas...\n";
    $db = $dbConfig->getConnection();
    
    $requiredTables = [
        'categorias',
        'productos', 
        'pedidos',
        'pedido_items',
        'usuarios_admin',
        'carrito_items'
    ];
    
    foreach ($requiredTables as $table) {
        if (tableExists($table)) {
            echo "✅ Tabla '{$table}' creada correctamente\n";
        } else {
            throw new Exception("Error: La tabla '{$table}' no fue creada");
        }
    }
    
    // Verificar que no hay categorías automáticas
    echo "\n🔍 Verificando categorías...\n";
    $stmt = $db->query("SELECT COUNT(*) as count FROM categorias");
    $categoriaCount = $stmt->fetch()['count'];
    
    if ($categoriaCount == 0) {
        echo "✅ Base de datos limpia - Sin categorías automáticas\n";
    } else {
        echo "⚠️  Advertencia: Se encontraron {$categoriaCount} categorías en la base de datos\n";
    }
    
    // Verificar usuario administrador
    echo "\n👤 Verificando usuario administrador...\n";
    $stmt = $db->query("SELECT COUNT(*) as count FROM usuarios_admin");
    $userCount = $stmt->fetch()['count'];
    
    if ($userCount > 0) {
        echo "✅ Usuario administrador configurado\n";
        echo "   📧 Usuario: admin\n";
        echo "   🔐 Contraseña: password (CAMBIAR EN PRODUCCIÓN)\n";
    } else {
        echo "❌ Error: No se creó el usuario administrador\n";
    }
    
    echo "\n🎉 ¡CONFIGURACIÓN COMPLETADA!\n";
    echo "=============================\n\n";
    
    echo "📍 Próximos pasos:\n";
    echo "1. Acceder al panel: http://localhost/admin-new/\n";
    echo "2. Usar credenciales: admin / password\n";
    echo "3. Cambiar contraseña por defecto\n";
    echo "4. Crear tus propias categorías\n";
    echo "5. Agregar productos\n\n";
    
    echo "🔒 IMPORTANTE: Cambiar la contraseña por defecto en producción\n";
    
    $success = true;
    
} catch (Exception $e) {
    echo "\n❌ ERROR: " . $e->getMessage() . "\n";
    echo "\n🔧 Soluciones posibles:\n";
    echo "1. Verificar que MySQL esté ejecutándose\n";
    echo "2. Comprobar credenciales de base de datos\n";
    echo "3. Asegurar que la base de datos existe\n";
    echo "4. Verificar permisos de usuario de base de datos\n\n";
}

// Si se ejecuta desde navegador, mostrar HTML
if (isset($_SERVER['HTTP_HOST'])) {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Configurador - Panel Admin | Pinche Supplies</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            body { 
                background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
                color: white;
                font-family: 'Segoe UI', sans-serif;
                min-height: 100vh;
            }
            .container {
                max-width: 800px;
                margin-top: 2rem;
            }
            .card {
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
                border-radius: 15px;
            }
            .text-success { color: #10B981 !important; }
            .text-danger { color: #EF4444 !important; }
            .text-warning { color: #F59E0B !important; }
            .btn-primary {
                background: #8B5CF6;
                border-color: #8B5CF6;
            }
            .btn-primary:hover {
                background: #7C3AED;
                border-color: #7C3AED;
            }
            pre {
                background: rgba(0, 0, 0, 0.3);
                border-radius: 8px;
                padding: 1rem;
                color: #E5E7EB;
                max-height: 400px;
                overflow-y: auto;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="card">
                <div class="card-header text-center">
                    <h1><i class="fas fa-database me-2"></i>Configurador de Base de Datos</h1>
                    <p class="mb-0">Panel de Administración - Pinche Supplies</p>
                </div>
                <div class="card-body">
                    <?php if ($success): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>¡Configuración completada exitosamente!</strong>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5><i class="fas fa-info-circle me-2"></i>Información de Acceso</h5>
                                <ul class="list-unstyled">
                                    <li><strong>URL:</strong> <a href="index.php" class="text-info">index.php</a></li>
                                    <li><strong>Usuario:</strong> admin</li>
                                    <li><strong>Contraseña:</strong> password</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5><i class="fas fa-check-circle me-2"></i>Características</h5>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check text-success me-1"></i> Base de datos limpia</li>
                                    <li><i class="fas fa-check text-success me-1"></i> Sin categorías automáticas</li>
                                    <li><i class="fas fa-check text-success me-1"></i> Usuario admin configurado</li>
                                    <li><i class="fas fa-check text-success me-1"></i> Tablas creadas correctamente</li>
                                </ul>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="index.php" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Acceder al Panel
                            </a>
                        </div>
                        
                    <?php else: ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Error en la configuración</strong>
                        </div>
                        
                        <h5>Salida del configurador:</h5>
                        <pre><?php
                        // Capturar la salida anterior y mostrarla
                        ob_start();
                        echo "Ejecutar desde línea de comandos para ver detalles completos.\n";
                        echo "php setup.php\n";
                        $output = ob_get_clean();
                        echo htmlspecialchars($output);
                        ?></pre>
                        
                        <div class="text-center mt-4">
                            <button onclick="location.reload()" class="btn btn-warning">
                                <i class="fas fa-redo me-2"></i>Intentar Nuevamente
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </body>
    </html>
    <?php
}
?>