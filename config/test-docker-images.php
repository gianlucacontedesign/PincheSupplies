<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🐳 Test Imágenes Docker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .image-test { border: 2px dashed #ddd; padding: 20px; margin: 10px 0; }
        .success { border-color: #28a745; background: #d4edda; }
        .error { border-color: #dc3545; background: #f8d7da; }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h2>🐳 Test de Imágenes Docker</h2>
                <p class="mb-0">Verificando que las imágenes se cargan correctamente desde Docker</p>
            </div>
            <div class="card-body">
                
                <!-- Test 1: Imagen SVG de prueba -->
                <div class="image-test">
                    <h5>🖼️ Test 1: Imagen SVG de Prueba</h5>
                    <p><strong>Ruta:</strong> <code>uploads/productos/docker-test.svg</code></p>
                    <div class="text-center">
                        <img src="uploads/productos/docker-test.svg" alt="Test Docker" style="max-width: 300px; max-height: 200px;" 
                             onload="this.parentElement.parentElement.classList.add('success')" 
                             onerror="this.parentElement.parentElement.classList.add('error'); this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzAwIiBoZWlnaHQ9IjIwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwJSIgaGVpZ2h0PSIxMDAlIiBmaWxsPSIjZmY2NjY2Ii8+PHRleHQgeD0iMTUwIiB5PSIxMTAiIGZvbnQtZmFtaWx5PSJBcmlhbCIgZm9udC1zaXplPSIxNCIgZmlsbD0id2hpdGUiIHRleHQtYW5jaG9yPSJtaWRkbGUiPkVSUk9SPC90ZXh0Pjwvc3ZnPg=='">
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">Si ves la imagen con ✅, Docker está funcionando correctamente</small>
                    </div>
                </div>

                <!-- Test 2: Verificar ruta directa -->
                <div class="image-test">
                    <h5>🔗 Test 2: Acceso Directo</h5>
                    <p><strong>Enlace directo:</strong> <a href="uploads/productos/docker-test.svg" target="_blank" class="btn btn-sm btn-outline-primary">Abrir imagen</a></p>
                    <p><small class="text-muted">Haz clic para abrir la imagen en una nueva pestaña</small></p>
                </div>

                <!-- Test 3: Estado de directorios -->
                <div class="image-test">
                    <h5>📁 Test 3: Estado de Directorios</h5>
                    <?php
                    $checks = [
                        'uploads/' => is_dir('uploads/'),
                        'uploads/productos/' => is_dir('uploads/productos/'),
                        'uploads/productos/docker-test.svg' => file_exists('uploads/productos/docker-test.svg'),
                        'uploads/.htaccess' => file_exists('uploads/.htaccess')
                    ];
                    
                    foreach ($checks as $path => $exists) {
                        $icon = $exists ? '✅' : '❌';
                        $class = $exists ? 'text-success' : 'text-danger';
                        echo "<div class='{$class}'>{$icon} <code>{$path}</code></div>";
                    }
                    ?>
                </div>

                <!-- Test 4: Upload de prueba -->
                <div class="image-test">
                    <h5>📤 Test 4: Upload Manual</h5>
                    <form action="test-upload.php" method="post" enctype="multipart/form-data" style="display: inline-block;">
                        <div class="mb-3">
                            <label for="test-image" class="form-label">Sube una imagen de prueba:</label>
                            <input type="file" class="form-control" id="test-image" name="test_image" accept="image/*">
                        </div>
                        <button type="submit" class="btn btn-primary">Subir Test</button>
                    </form>
                    <p><small class="text-muted">Esto probará si los uploads funcionan correctamente</small></p>
                </div>

                <!-- Enlaces útiles -->
                <div class="mt-4">
                    <h5>🔗 Enlaces Útiles</h5>
                    <div class="btn-group" role="group">
                        <a href="admin/" class="btn btn-outline-primary">Panel Admin</a>
                        <a href="productos.php" class="btn btn-outline-success">Ver Productos</a>
                        <a href="docker-fix.php" class="btn btn-outline-warning">Docker Fix</a>
                        <a href="docker-diagnostico.php" class="btn btn-outline-info">Diagnóstico</a>
                    </div>
                </div>

                <!-- Instrucciones -->
                <div class="alert alert-info mt-4">
                    <h6>📋 Instrucciones:</h6>
                    <ol>
                        <li><strong>Si Test 1 muestra ✅:</strong> Las imágenes funcionan correctamente</li>
                        <li><strong>Si Test 1 muestra ❌:</strong> Ejecuta <a href="docker-fix.php">docker-fix.php</a></li>
                        <li><strong>Para subir productos:</strong> Ve al <a href="admin/">Panel Admin</a></li>
                        <li><strong>Para verificar:</strong> Ve a <a href="productos.php">productos.php</a></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-refresh para verificar cambios
        setTimeout(function() {
            document.querySelectorAll('img').forEach(function(img) {
                if (!img.complete || img.naturalHeight === 0) {
                    img.parentElement.parentElement.classList.add('error');
                    console.log('Error cargando imagen:', img.src);
                } else {
                    img.parentElement.parentElement.classList.add('success');
                    console.log('Imagen cargada correctamente:', img.src);
                }
            });
        }, 1000);
    </script>
</body>
</html>