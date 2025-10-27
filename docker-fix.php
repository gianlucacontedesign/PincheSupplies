<?php
// 🐳 DOCKER FIX - Solución automática para imágenes
set_time_limit(0);

echo "<!DOCTYPE html>";
echo "<html lang='es'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>🐳 Docker Fix - Imágenes</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<style>
.console { background: #000; color: #00ff00; font-family: monospace; padding: 15px; border-radius: 5px; }
.success { color: #28a745; }
.error { color: #dc3545; }
.warning { color: #ffc107; }
</style>";
echo "</head>";
echo "<body class='bg-dark text-light'>";

echo "<div class='container py-4'>";
echo "<div class='card bg-dark border-success'>";
echo "<div class='card-header bg-success text-dark'>";
echo "<h2><i class='fas fa-tools'></i> 🐳 DOCKER FIX - Solución Automática</h2>";
echo "</div>";

echo "<div class='card-body'>";
echo "<div class='console'>";

function logMessage($message, $type = 'info') {
    $icons = ['info' => '🔧', 'success' => '✅', 'error' => '❌', 'warning' => '⚠️'];
    $icon = $icons[$type] ?? '📝';
    echo "<div class='{$type}'>{$icon} {$message}</div>";
    flush();
    ob_flush();
}

logMessage("INICIANDO REPARACIÓN DOCKER...", 'info');
logMessage("=================================", 'info');

// 1. Crear directorios
logMessage("1. Creando estructura de directorios...", 'info');
$directories = [
    'uploads',
    'uploads/productos', 
    'admin/uploads',
    'admin/uploads/productos',
    'images',
    'images/products'
];

foreach ($directories as $dir) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0755, true)) {
            logMessage("   ✓ Creado: {$dir}", 'success');
        } else {
            logMessage("   ✗ Error creando: {$dir}", 'error');
        }
    } else {
        logMessage("   → Ya existe: {$dir}", 'warning');
    }
}

// 2. Crear .htaccess para uploads
logMessage("2. Configurando .htaccess...", 'info');
$htaccess_content = '# Permitir acceso a imágenes
<Files "*.jpg">
    Require all granted
</Files>
<Files "*.jpeg">
    Require all granted
</Files>
<Files "*.png">
    Require all granted
</Files>
<Files "*.gif">
    Require all granted
</Files>
<Files "*.webp">
    Require all granted
</Files>

# Denegar otros archivos
<Files "*">
    Require all denied
</Files>
<FilesMatch "\.(jpg|jpeg|png|gif|webp)$">
    Require all granted
</FilesMatch>';

if (file_put_contents('uploads/.htaccess', $htaccess_content)) {
    logMessage("   ✓ .htaccess creado en uploads/", 'success');
} else {
    logMessage("   ✗ Error creando .htaccess", 'error');
}

// 3. Crear imagen de prueba
logMessage("3. Creando imagen de prueba SVG...", 'info');
$test_svg = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="300" height="200" xmlns="http://www.w3.org/2000/svg">
  <rect width="100%" height="100%" fill="#e9ecef"/>
  <circle cx="150" cy="100" r="50" fill="#007bff"/>
  <text x="150" y="110" font-family="Arial" font-size="14" fill="white" text-anchor="middle">TEST DOCKER</text>
  <text x="150" y="175" font-family="Arial" font-size="12" fill="#666" text-anchor="middle">Imagen de prueba</text>
</svg>';

if (file_put_contents('uploads/productos/test-docker.svg', $test_svg)) {
    logMessage("   ✓ Imagen de prueba creada: uploads/productos/test-docker.svg", 'success');
} else {
    logMessage("   ✗ Error creando imagen de prueba", 'error');
}

// 4. Crear producto de prueba en BD
logMessage("4. Creando producto de prueba en BD...", 'info');
try {
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    // Verificar si ya existe
    $check = $db->prepare("SELECT id FROM productos WHERE nombre = ?");
    $check->execute(['DOCKER TEST - Imagen de Prueba']);
    
    if (!$check->fetch()) {
        $stmt = $db->prepare("INSERT INTO productos (nombre, descripcion, precio, imagen, activo) VALUES (?, ?, ?, ?, ?)");
        $result = $stmt->execute([
            'DOCKER TEST - Imagen de Prueba',
            'Producto de prueba para verificar que las imágenes funcionan en Docker',
            1.00,
            'uploads/productos/test-docker.svg',
            1
        ]);
        
        if ($result) {
            logMessage("   ✓ Producto de prueba creado en BD", 'success');
        } else {
            logMessage("   ✗ Error creando producto de prueba", 'error');
        }
    } else {
        logMessage("   → Producto de prueba ya existe", 'warning');
    }
    
} catch (Exception $e) {
    logMessage("   ✗ Error BD: " . $e->getMessage(), 'error');
}

// 5. Verificar permisos
logMessage("5. Verificando permisos...", 'info');
$test_file = 'uploads/productos/test-write-' . time() . '.txt';
if (file_put_contents($test_file, 'Test write permission')) {
    logMessage("   ✓ Permisos de escritura: OK", 'success');
    unlink($test_file);
} else {
    logMessage("   ✗ Permisos de escritura: FALLO", 'error');
}

// 6. Información del servidor
logMessage("6. Información del servidor...", 'info');
logMessage("   → Usuario PHP: " . get_current_user() . " (UID: " . getmyuid() . ")", 'info');
logMessage("   → Directorio actual: " . getcwd(), 'info');
logMessage("   → PHP Version: " . phpversion(), 'info');

// 7. Verificar productos existentes
logMessage("7. Verificando productos con imágenes...", 'info');
try {
    $stmt = $db->query("SELECT nombre, imagen FROM productos WHERE imagen IS NOT NULL AND imagen != ''");
    $productos = $stmt->fetchAll();
    
    if ($productos) {
        foreach ($productos as $producto) {
            $existe = file_exists($producto['imagen']);
            $status = $existe ? 'success' : 'error';
            $icon = $existe ? '✓' : '✗';
            logMessage("   {$icon} {$producto['nombre']}: {$producto['imagen']} " . ($existe ? "(EXISTE)" : "(NO EXISTE)"), $status);
        }
    } else {
        logMessage("   → No hay productos con imágenes", 'warning');
    }
} catch (Exception $e) {
    logMessage("   ✗ Error verificando productos: " . $e->getMessage(), 'error');
}

echo "</div>";

// Botones de acción
echo "<div class='mt-4'>";
echo "<div class='row'>";
echo "<div class='col-md-3'>";
echo "<a href='productos.php' class='btn btn-success w-100'>";
echo "<i class='fas fa-box'></i> Ver Productos";
echo "</a>";
echo "</div>";
echo "<div class='col-md-3'>";
echo "<a href='admin/' class='btn btn-primary w-100'>";
echo "<i class='fas fa-cog'></i> Panel Admin";
echo "</a>";
echo "</div>";
echo "<div class='col-md-3'>";
echo "<a href='docker-diagnostico.php' class='btn btn-info w-100'>";
echo "<i class='fas fa-stethoscope'></i> Diagnóstico";
echo "</a>";
echo "</div>";
echo "<div class='col-md-3'>";
echo "<a href='uploads/productos/test-docker.svg' target='_blank' class='btn btn-warning w-100'>";
echo "<i class='fas fa-image'></i> Test Imagen";
echo "</a>";
echo "</div>";
echo "</div>";
echo "</div>";

echo "<div class='mt-4 alert alert-info'>";
echo "<h5>🎯 PRÓXIMOS PASOS:</h5>";
echo "<ol>";
echo "<li><strong>Verifica la imagen de prueba:</strong> <a href='uploads/productos/test-docker.svg' target='_blank' class='btn btn-sm btn-outline-primary'>Ver imagen</a></li>";
echo "<li><strong>Ve a productos:</strong> <a href='productos.php' class='btn btn-sm btn-outline-success'>productos.php</a> y busca 'DOCKER TEST'</li>";
echo "<li><strong>Sube una imagen real:</strong> <a href='admin/' class='btn btn-sm btn-outline-primary'>Panel Admin</a></li>";
echo "<li><strong>Si no funciona:</strong> Revisa la configuración Docker y reinicia el contenedor</li>";
echo "</ol>";
echo "</div>";

echo "</div>";
echo "</div>";
echo "</div>";

echo "</body>";
echo "</html>";
?>