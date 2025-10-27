<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🐳 DOCKER SOLUTION - Test Ubicaciones Alternativas</title>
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
            border: 2px solid #ccc; 
            margin: 10px;
            transition: border-color 0.3s;
        }
        .test-image.success { border-color: #28a745; }
        .test-image.error { border-color: #dc3545; }
    </style>
</head>
<body class="bg-dark text-light">

<div class="container py-4">
    <div class="card bg-dark border-warning">
        <div class="card-header bg-warning text-dark">
            <h2>🐳 DOCKER SOLUTION - Ubicaciones Alternativas</h2>
            <p class="mb-0">Probando directorios que Apache SÍ puede servir</p>
        </div>

        <div class="card-body">
            
            <!-- Test de ubicaciones -->
            <div class="alert alert-info">
                <h5>📋 Diagnóstico:</h5>
                <p><strong>Problema identificado:</strong> Apache bloquea completamente el acceso a <code>uploads/</code></p>
                <p><strong>Solución:</strong> Usar ubicaciones alternativas + proxy PHP</p>
            </div>

            <!-- Test 1: Imagen en directorio raíz -->
            <div class="test-section">
                <h4>🎯 Test 1: Directorio Raíz (directo)</h4>
                <img src="test-root-direct.svg" alt="Root Direct" class="test-image" 
                     onload="this.classList.add('success'); this.nextElementSibling.innerHTML='✅ ¡FUNCIONA! Directorio raíz accesible';"
                     onerror="this.classList.add('error'); this.nextElementSibling.innerHTML='❌ Incluso el directorio raíz está bloqueado';">
                <p class="text-info">⏳ Cargando desde directorio raíz...</p>
                <p><code>test-root-direct.svg</code></p>
            </div>

            <!-- Test 2: Assets directory -->
            <div class="test-section">
                <h4>🎯 Test 2: Directorio Assets</h4>
                <img src="assets/productos/test-assets.svg" alt="Assets" class="test-image"
                     onload="this.classList.add('success'); this.nextElementSibling.innerHTML='✅ ¡FUNCIONA! Assets accesible';"
                     onerror="this.classList.add('error'); this.nextElementSibling.innerHTML='❌ Assets también bloqueado';">
                <p class="text-info">⏳ Cargando desde assets/productos/...</p>
                <p><code>assets/productos/test-assets.svg</code></p>
            </div>

            <!-- Test 3: Proxy PHP (SIEMPRE debería funcionar) -->
            <div class="test-section">
                <h4>🎯 Test 3: Proxy PHP (SOLUCIÓN UNIVERSAL)</h4>
                <img src="mostrar-imagen.php?file=test-assets.svg" alt="PHP Proxy" class="test-image"
                     onload="this.classList.add('success'); this.nextElementSibling.innerHTML='✅ ¡FUNCIONA! Proxy PHP operativo';"
                     onerror="this.classList.add('error'); this.nextElementSibling.innerHTML='❌ Error grave - PHP no funciona';">
                <p class="text-info">⏳ Cargando via mostrar-imagen.php...</p>
                <p><code>mostrar-imagen.php?file=test-assets.svg</code></p>
            </div>

            <!-- Test 4: Imagen inexistente (test de error) -->
            <div class="test-section">
                <h4>🎯 Test 4: Manejo de Errores</h4>
                <img src="mostrar-imagen.php?file=inexistente.jpg" alt="Error Test" class="test-image"
                     onload="this.classList.add('success'); this.nextElementSibling.innerHTML='✅ Sistema de errores funcionando';"
                     onerror="this.classList.add('error'); this.nextElementSibling.innerHTML='❌ Error en manejo de errores';">
                <p class="text-info">⏳ Test de imagen inexistente...</p>
                <p><code>mostrar-imagen.php?file=inexistente.jpg</code></p>
            </div>

            <!-- Solución implementada -->
            <div class="alert alert-success">
                <h5>✅ SOLUCIÓN IMPLEMENTADA:</h5>
                <ol>
                    <li><strong>Proxy PHP Universal:</strong> <code>mostrar-imagen.php</code></li>
                    <li><strong>Ubicaciones alternativas:</strong> <code>assets/productos/</code></li>
                    <li><strong>Fallback automático:</strong> Busca en múltiples directorios</li>
                    <li><strong>Manejo de errores:</strong> Genera imagen de error si no encuentra</li>
                </ol>
            </div>

            <!-- Instrucciones de uso -->
            <div class="alert alert-warning">
                <h5>🛠️ CÓMO USAR EN TU CÓDIGO:</h5>
                <p><strong>En lugar de:</strong></p>
                <code>&lt;img src="uploads/productos/imagen.jpg"&gt;</code>
                
                <p class="mt-2"><strong>Usar:</strong></p>
                <code>&lt;img src="mostrar-imagen.php?file=imagen.jpg"&gt;</code>
                
                <p class="mt-3"><strong>Para subir imágenes:</strong> Guárdalas en <code>assets/productos/</code> en lugar de <code>uploads/productos/</code></p>
            </div>

            <!-- Información del servidor -->
            <div class="test-section">
                <h4>🔍 Info del Servidor</h4>
                <?php
                echo "<div class='small'>";
                echo "<strong>Usuario PHP:</strong> " . get_current_user() . " (UID: " . getmyuid() . ")<br>";
                echo "<strong>Directorio actual:</strong> " . getcwd() . "<br>";
                echo "<strong>Versión PHP:</strong> " . phpversion() . "<br>";
                
                // Verificar directorios
                $dirs = ['uploads', 'uploads/productos', 'assets', 'assets/productos', 'images'];
                echo "<strong>Directorios:</strong><br>";
                foreach ($dirs as $dir) {
                    $exists = is_dir($dir) ? '✅' : '❌';
                    $writable = is_writable($dir) ? '(W)' : '(R)';
                    echo "&nbsp;&nbsp;{$exists} {$dir} {$writable}<br>";
                }
                
                echo "</div>";
                ?>
            </div>

            <!-- Botones de navegación -->
            <div class="mt-4">
                <a href="admin/" class="btn btn-primary">📊 Panel Admin</a>
                <a href="productos.php" class="btn btn-success">🛍️ Ver Productos</a>
                <a href="mostrar-imagen.php?file=test-assets.svg" target="_blank" class="btn btn-info">🖼️ Test Proxy</a>
                <a href="test-root-direct.svg" target="_blank" class="btn btn-warning">📁 Test Directo</a>
            </div>
        </div>
    </div>
</div>

<script>
// Añadir listeners para marcar éxito/error visualmente
document.addEventListener('DOMContentLoaded', function() {
    const images = document.querySelectorAll('.test-image');
    let successCount = 0;
    let totalTests = images.length;
    
    setTimeout(() => {
        images.forEach(img => {
            if (img.classList.contains('success')) {
                successCount++;
            }
        });
        
        if (successCount > 0) {
            console.log(`🎉 ${successCount}/${totalTests} tests pasaron!`);
        } else {
            console.log('❌ Todos los tests fallaron - problema grave de configuración Docker');
        }
    }, 3000);
});
</script>

</body>
</html>