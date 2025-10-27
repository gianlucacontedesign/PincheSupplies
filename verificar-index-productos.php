<?php
require_once 'config/database.php';

// Configurar headers
header('Content-Type: text/html; charset=UTF-8');

// Inicializar base de datos
$database = new Database();
$db = $database->getConnection();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación Index - Productos Destacados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 20px; }
        .test-card { margin-bottom: 20px; border: 1px solid #ddd; padding: 15px; border-radius: 8px; }
        .success { border-color: #28a745; background-color: #d4edda; }
        .error { border-color: #dc3545; background-color: #f8d7da; }
        .info { border-color: #17a2b8; background-color: #d1ecf1; }
        img { max-width: 200px; height: auto; margin: 10px 0; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 20px; }
        .product-item { border: 1px solid #ccc; padding: 15px; border-radius: 8px; text-align: center; }
        .status { font-weight: bold; padding: 5px 10px; border-radius: 4px; margin-top: 10px; }
        .status.loading { background: #ffc107; color: white; }
        .status.success { background: #28a745; color: white; }
        .status.error { background: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔍 Verificación de Productos Destacados en Index</h1>
        <p class="text-muted">Esta página verifica que los productos destacados se muestren correctamente en el index.php usando el nuevo sistema de proxy de imágenes.</p>
        
        <!-- Test 1: Verificar API -->
        <div class="test-card info">
            <h3>📡 Test 1: API de productos destacados</h3>
            <p>Verificando la respuesta de <code>api/featured-products.php</code></p>
            <div id="api-test">
                <div class="status loading">Cargando...</div>
            </div>
        </div>

        <!-- Test 2: Productos destacados visual -->
        <div class="test-card info">
            <h3>🖼️ Test 2: Visualización de productos destacados</h3>
            <p>Los productos deben cargarse con imágenes funcionando a través del proxy</p>
            <div id="products-display">
                <div class="status loading">Cargando productos...</div>
            </div>
        </div>

        <!-- Test 3: Proxy directo -->
        <div class="test-card info">
            <h3>🔗 Test 3: Proxy de imágenes directo</h3>
            <p>Probando algunas imágenes directamente con el proxy</p>
            <div id="proxy-test">
                <?php
                // Buscar algunas imágenes en assets/productos
                $imageDir = 'assets/productos/';
                $images = [];
                if (is_dir($imageDir)) {
                    $files = scandir($imageDir);
                    foreach ($files as $file) {
                        if (in_array(strtolower(pathinfo($file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                            $images[] = $file;
                            if (count($images) >= 3) break; // Solo mostrar 3 imágenes de prueba
                        }
                    }
                }
                
                if (empty($images)) {
                    echo '<p class="text-warning">No se encontraron imágenes en assets/productos/ para probar el proxy.</p>';
                } else {
                    echo '<div class="row">';
                    foreach ($images as $image) {
                        echo '<div class="col-md-4 text-center">';
                        echo '<p><strong>' . htmlspecialchars($image) . '</strong></p>';
                        echo '<img src="mostrar-imagen.php?file=' . urlencode($image) . '" alt="' . htmlspecialchars($image) . '" class="img-thumbnail" style="max-width: 150px;">';
                        echo '</div>';
                    }
                    echo '</div>';
                }
                ?>
            </div>
        </div>

        <div class="alert alert-info mt-4">
            <strong>✅ Si todo funciona correctamente:</strong>
            <ul>
                <li>La API debe devolver productos con URLs de proxy</li>
                <li>Las imágenes deben cargar sin errores 403</li>
                <li>El proxy directo debe mostrar las imágenes correctamente</li>
            </ul>
        </div>

        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-primary btn-lg">🏠 Ver Index Principal</a>
            <a href="docker-fix-completado-final.php" class="btn btn-secondary">🔧 Verificación Anterior</a>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Test 1: Verificar API
        fetch('api/featured-products.php')
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('api-test');
                if (Array.isArray(data) && data.length > 0) {
                    let html = '<div class="status success">✅ API funcionando correctamente</div>';
                    html += '<p><strong>Productos encontrados:</strong> ' + data.length + '</p>';
                    html += '<details><summary>Ver respuesta JSON (click para expandir)</summary>';
                    html += '<pre style="background: #f8f9fa; padding: 10px; border-radius: 4px; margin-top: 10px;">';
                    html += JSON.stringify(data, null, 2);
                    html += '</pre></details>';
                    container.innerHTML = html;
                    
                    // Test 2: Mostrar productos
                    loadProductsDisplay(data);
                } else {
                    container.innerHTML = '<div class="status error">❌ No se encontraron productos destacados</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('api-test').innerHTML = 
                    '<div class="status error">❌ Error en la API: ' + error.message + '</div>';
            });
    });

    function loadProductsDisplay(products) {
        const container = document.getElementById('products-display');
        if (products.length > 0) {
            let html = '<div class="status success">✅ Mostrando ' + products.length + ' productos</div>';
            html += '<div class="product-grid">';
            
            products.forEach(product => {
                html += '<div class="product-item">';
                html += '<h5>' + (product.name || 'Sin nombre') + '</h5>';
                html += '<p><small>Categoría: ' + (product.category_name || 'Sin categoría') + '</small></p>';
                if (product.image_url) {
                    html += '<img src="' + product.image_url + '" alt="' + (product.name || 'Producto') + '" ';
                    html += 'onerror="this.style.border=\'2px solid red\'; this.alt=\'❌ Error 403\'" ';
                    html += 'onload="this.style.border=\'2px solid green\'" class="img-thumbnail">';
                    html += '<p><small>URL: <code>' + product.image_url + '</code></small></p>';
                } else {
                    html += '<p class="text-muted">Sin imagen</p>';
                }
                html += '<p><strong>$' + (product.price || '0') + '</strong></p>';
                html += '</div>';
            });
            
            html += '</div>';
            container.innerHTML = html;
        } else {
            container.innerHTML = '<div class="status error">❌ No hay productos para mostrar</div>';
        }
    }
    </script>
</body>
</html>