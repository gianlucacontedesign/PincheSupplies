<?php
echo "<!DOCTYPE html>";
echo "<html lang='es'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>🐳 Docker Diagnóstico - Imágenes</title>";
echo "<link href='https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css' rel='stylesheet'>";
echo "<link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css' rel='stylesheet'>";
echo "</head>";
echo "<body class='bg-light'>";

echo "<div class='container my-5'>";
echo "<div class='card shadow'>";
echo "<div class='card-header bg-danger text-white'>";
echo "<h2><i class='fas fa-bug me-2'></i>🐳 DIAGNÓSTICO DOCKER - Imágenes</h2>";
echo "</div>";
echo "<div class='card-body'>";

// Información del sistema
echo "<h4>🖥️ Información del Sistema</h4>";
echo "<div class='table-responsive'>";
echo "<table class='table table-bordered'>";
echo "<tr><th>PHP Version</th><td>" . phpversion() . "</td></tr>";
echo "<tr><th>Server Software</th><td>" . ($_SERVER['SERVER_SOFTWARE'] ?? 'No detectado') . "</td></tr>";
echo "<tr><th>Document Root</th><td>" . ($_SERVER['DOCUMENT_ROOT'] ?? 'No detectado') . "</td></tr>";
echo "<tr><th>Script Filename</th><td>" . (__FILE__ ?? 'No detectado') . "</td></tr>";
echo "<tr><th>Working Directory</th><td>" . getcwd() . "</td></tr>";
echo "<tr><th>User/Group</th><td>" . get_current_user() . " (UID: " . getmyuid() . ", GID: " . getmygid() . ")</td></tr>";
echo "</table>";
echo "</div>";

// Verificar estructura de directorios
echo "<h4>📁 Estructura de Directorios</h4>";
$directories = [
    'uploads' => 'uploads/',
    'uploads/productos' => 'uploads/productos/',
    'admin' => 'admin/',
    'admin/uploads' => 'admin/uploads/',
    'images' => 'images/',
    'images/products' => 'images/products/'
];

echo "<div class='table-responsive'>";
echo "<table class='table table-bordered'>";
echo "<thead><tr><th>Directorio</th><th>Existe</th><th>Escribible</th><th>Permisos</th><th>Propietario</th></tr></thead>";
echo "<tbody>";

foreach ($directories as $name => $path) {
    $exists = is_dir($path);
    $writable = $exists ? is_writable($path) : false;
    $perms = $exists ? substr(sprintf('%o', fileperms($path)), -4) : 'N/A';
    $owner = $exists ? (function_exists('posix_getpwuid') ? posix_getpwuid(fileowner($path))['name'] : fileowner($path)) : 'N/A';
    
    echo "<tr>";
    echo "<td><code>{$path}</code></td>";
    echo "<td>" . ($exists ? "✅ SÍ" : "❌ NO") . "</td>";
    echo "<td>" . ($writable ? "✅ SÍ" : "❌ NO") . "</td>";
    echo "<td>{$perms}</td>";
    echo "<td>{$owner}</td>";
    echo "</tr>";
}

echo "</tbody>";
echo "</table>";
echo "</div>";

// Test de escritura
echo "<h4>✍️ Test de Escritura</h4>";
$test_results = [];

// Test 1: uploads/productos/
$test_file1 = 'uploads/productos/test_docker.txt';
$test1_success = false;
if (!is_dir('uploads/productos/')) {
    mkdir('uploads/productos/', 0777, true);
}
if (file_put_contents($test_file1, 'Test Docker - ' . date('Y-m-d H:i:s'))) {
    $test1_success = true;
    unlink($test_file1);
}

// Test 2: admin/uploads/
$test_file2 = 'admin/uploads/test_docker.txt';
$test2_success = false;
if (!is_dir('admin/uploads/')) {
    mkdir('admin/uploads/', 0777, true);
}
if (file_put_contents($test_file2, 'Test Docker - ' . date('Y-m-d H:i:s'))) {
    $test2_success = true;
    unlink($test_file2);
}

echo "<div class='table-responsive'>";
echo "<table class='table table-bordered'>";
echo "<thead><tr><th>Ubicación</th><th>Resultado</th><th>Mensaje</th></tr></thead>";
echo "<tbody>";
echo "<tr>";
echo "<td><code>uploads/productos/</code></td>";
echo "<td>" . ($test1_success ? "✅ OK" : "❌ FALLO") . "</td>";
echo "<td>" . ($test1_success ? "Escritura exitosa" : "No se puede escribir") . "</td>";
echo "</tr>";
echo "<tr>";
echo "<td><code>admin/uploads/</code></td>";
echo "<td>" . ($test2_success ? "✅ OK" : "❌ FALLO") . "</td>";
echo "<td>" . ($test2_success ? "Escritura exitosa" : "No se puede escribir") . "</td>";
echo "</tr>";
echo "</tbody>";
echo "</table>";
echo "</div>";

// Verificar productos en BD
echo "<h4>📦 Productos en Base de Datos</h4>";
try {
    require_once 'config/database.php';
    $database = new Database();
    $db = $database->getConnection();
    
    $stmt = $db->query("SELECT id, nombre, imagen, created_at FROM productos ORDER BY id DESC LIMIT 10");
    $productos = $stmt->fetchAll();
    
    if ($productos) {
        echo "<div class='table-responsive'>";
        echo "<table class='table table-bordered'>";
        echo "<thead><tr><th>ID</th><th>Nombre</th><th>Imagen (BD)</th><th>Archivo Existe</th><th>Creado</th></tr></thead>";
        echo "<tbody>";
        
        foreach ($productos as $producto) {
            $imagen_existe = false;
            if ($producto['imagen']) {
                $imagen_existe = file_exists($producto['imagen']);
            }
            
            echo "<tr>";
            echo "<td>{$producto['id']}</td>";
            echo "<td>" . htmlspecialchars($producto['nombre']) . "</td>";
            echo "<td><code>" . htmlspecialchars($producto['imagen'] ?: 'Sin imagen') . "</code></td>";
            echo "<td>" . ($imagen_existe ? "✅ SÍ" : "❌ NO") . "</td>";
            echo "<td>" . ($producto['created_at'] ?? 'N/A') . "</td>";
            echo "</tr>";
        }
        
        echo "</tbody>";
        echo "</table>";
        echo "</div>";
    } else {
        echo "<div class='alert alert-info'>No hay productos en la base de datos</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>Error BD: " . $e->getMessage() . "</div>";
}

// Variables de entorno de Docker
echo "<h4>🐳 Variables de Entorno Docker</h4>";
$docker_vars = [
    'APACHE_RUN_USER',
    'APACHE_RUN_GROUP', 
    'APACHE_LOG_DIR',
    'APACHE_LOCK_DIR',
    'APACHE_PID_FILE',
    'PWD',
    'HOME',
    'USER'
];

echo "<div class='table-responsive'>";
echo "<table class='table table-bordered'>";
echo "<thead><tr><th>Variable</th><th>Valor</th></tr></thead>";
echo "<tbody>";

foreach ($docker_vars as $var) {
    $value = getenv($var) ?: $_ENV[$var] ?? 'No definida';
    echo "<tr><td><code>{$var}</code></td><td><code>{$value}</code></td></tr>";
}

echo "</tbody>";
echo "</table>";
echo "</div>";

// Recomendaciones específicas para Docker
echo "<h4>🔧 Soluciones Docker</h4>";
echo "<div class='alert alert-warning'>";
echo "<h5>🎯 Problemas Comunes en Docker:</h5>";
echo "<ol>";
echo "<li><strong>Volúmenes no montados:</strong> Los archivos se pierden al reiniciar el contenedor</li>";
echo "<li><strong>Permisos incorrectos:</strong> El usuario del contenedor no puede escribir</li>";
echo "<li><strong>Paths absolutos vs relativos:</strong> Las rutas cambian entre contenedor y host</li>";
echo "</ol>";
echo "</div>";

echo "<div class='alert alert-success'>";
echo "<h5>✅ Soluciones Recomendadas:</h5>";
echo "<ol>";
echo "<li><strong>Montar volumen:</strong> <code>docker run -v \$(pwd)/uploads:/var/www/html/uploads</code></li>";
echo "<li><strong>Corregir permisos:</strong> <code>chmod -R 755 uploads/ && chown -R www-data:www-data uploads/</code></li>";
echo "<li><strong>Usar docker-compose:</strong> Configurar volúmenes persistentes</li>";
echo "</ol>";
echo "</div>";

echo "</div>";
echo "</div>";
echo "</div>";

echo "</body>";
echo "</html>";
?>