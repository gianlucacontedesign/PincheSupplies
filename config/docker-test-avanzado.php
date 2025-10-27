<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🐳 DOCKER FIX AVANZADO - Test Completo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .test-section { 
            border: 2px solid #17a2b8; 
            border-radius: 10px; 
            padding: 20px; 
            margin: 15px 0;
        }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        .test-image { 
            max-width: 200px; 
            border: 1px solid #ccc; 
            margin: 10px;
        }
    </style>
</head>
<body class="bg-dark text-light">

<div class="container py-4">
    <div class="card bg-dark border-info">
        <div class="card-header bg-info text-dark">
            <h2>🐳 DOCKER FIX AVANZADO - Diagnóstico Completo</h2>
        </div>

        <div class="card-body">
            
            <!-- Test 1: Imagen Base64 Embebida -->
            <div class="test-section">
                <h4>📋 Test 1: Imagen Base64 (siempre funciona)</h4>
                <img src="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjAwIiBoZWlnaHQ9IjEwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KICA8cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjMjhhNzQ1Ii8+CiAgPHRleHQgeD0iMTAwIiB5PSI1NSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjE2IiBmaWxsPSJ3aGl0ZSIgdGV4dC1hbmNob3I9Im1pZGRsZSI+QkFTRTY0IE9LPC90ZXh0Pgo8L3N2Zz4=" alt="Base64 Test" class="test-image">
                <p class="success">✅ Si ves la imagen verde arriba, tu navegador funciona correctamente</p>
            </div>

            <!-- Test 2: Imagen PHP Dinámica -->
            <div class="test-section">
                <h4>📋 Test 2: Imagen PHP Dinámica</h4>
                <img src="uploads/productos/test-dynamic.php" alt="PHP Dynamic" class="test-image" onerror="this.style.border='2px solid red'; this.nextElementSibling.innerHTML='❌ Error: No se puede acceder a PHP';">
                <p class="text-info">⏳ Cargando imagen PHP dinámica...</p>
                <p><code>uploads/productos/test-dynamic.php</code></p>
            </div>

            <!-- Test 3: Imagen SVG estática -->
            <div class="test-section">
                <h4>📋 Test 3: Imagen SVG Estática</h4>
                <img src="uploads/productos/test-docker.svg" alt="SVG Static" class="test-image" onerror="this.style.border='2px solid red'; this.nextElementSibling.innerHTML='❌ Error 403: Problema de permisos Apache';">
                <p class="text-warning">⏳ Cargando SVG estático...</p>
                <p><code>uploads/productos/test-docker.svg</code></p>
            </div>

            <!-- Test 4: Imagen SVG 2 -->
            <div class="test-section">
                <h4>📋 Test 4: Imagen SVG 2</h4>
                <img src="uploads/productos/docker-test.svg" alt="SVG Static 2" class="test-image" onerror="this.style.border='2px solid red'; this.nextElementSibling.innerHTML='❌ Error 403: Problema de permisos Apache';">
                <p class="text-warning">⏳ Cargando segundo SVG...</p>
                <p><code>uploads/productos/docker-test.svg</code></p>
            </div>

            <!-- Diagnóstico -->
            <div class="test-section">
                <h4>🔍 Diagnóstico de Permisos</h4>
                <?php
                $checks = [
                    'uploads existe' => is_dir('uploads'),
                    'uploads/productos existe' => is_dir('uploads/productos'),
                    'test-docker.svg existe' => file_exists('uploads/productos/test-docker.svg'),
                    'docker-test.svg existe' => file_exists('uploads/productos/docker-test.svg'),
                    'uploads es escribible' => is_writable('uploads'),
                    'productos es escribible' => is_writable('uploads/productos'),
                ];

                foreach ($checks as $test => $result) {
                    $status = $result ? '✅' : '❌';
                    $class = $result ? 'success' : 'error';
                    echo "<div class='{$class}'>{$status} {$test}</div>";
                }

                // Info del servidor
                echo "<div class='mt-3'>";
                echo "<small>";
                echo "Usuario PHP: " . get_current_user() . " (UID: " . getmyuid() . ")<br>";
                echo "Directorio actual: " . getcwd() . "<br>";
                echo "PHP Version: " . phpversion() . "<br>";
                if (file_exists('uploads/productos/test-docker.svg')) {
                    $perms = substr(sprintf('%o', fileperms('uploads/productos/test-docker.svg')), -4);
                    $owner = fileowner('uploads/productos/test-docker.svg');
                    echo "Permisos test-docker.svg: {$perms} (owner: {$owner})<br>";
                }
                echo "</small>";
                echo "</div>";
                ?>
            </div>

            <!-- Soluciones -->
            <div class="alert alert-warning">
                <h5>🛠️ Si las imágenes estáticas fallan (Test 3 y 4):</h5>
                <ol>
                    <li><strong>Reinicia el contenedor Docker:</strong><br>
                        <code>docker-compose restart</code></li>
                    
                    <li><strong>Ejecuta desde tu host (fuera del contenedor):</strong><br>
                        <code>sudo chmod -R 755 ./uploads/</code><br>
                        <code>sudo chown -R 33:33 ./uploads/</code> (33 = www-data)</li>
                    
                    <li><strong>O ejecuta desde dentro del contenedor:</strong><br>
                        <code>docker exec -it [nombre_contenedor] chown -R www-data:www-data /var/www/html/uploads</code></li>
                    
                    <li><strong>Verifica tu docker-compose.yml:</strong><br>
                        Asegúrate que <code>uploads</code> esté montado correctamente</li>
                </ol>
            </div>

            <div class="alert alert-success">
                <h5>✅ Si el Test 2 (PHP) funciona:</h5>
                <p>Puedes usar imágenes generadas dinámicamente como solución temporal. 
                El problema es específico de permisos de archivos estáticos en Apache.</p>
            </div>

            <div class="mt-4">
                <a href="admin/" class="btn btn-primary">📊 Panel Admin</a>
                <a href="productos.php" class="btn btn-success">🛍️ Ver Productos</a>
                <a href="uploads/productos/test-dynamic.php" target="_blank" class="btn btn-info">🖼️ Test PHP</a>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-refresh para ver cambios en tiempo real
setTimeout(() => {
    const images = document.querySelectorAll('img[src*="uploads"]');
    images.forEach(img => {
        const originalSrc = img.src;
        img.src = '';
        setTimeout(() => img.src = originalSrc + '?t=' + Date.now(), 100);
    });
}, 2000);
</script>

</body>
</html>