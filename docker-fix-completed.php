<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🐳 Test Imágenes Docker - FIXED</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .test-image { 
            border: 2px solid #28a745; 
            border-radius: 10px; 
            max-width: 300px; 
            margin: 10px;
        }
        .console { 
            background: #000; 
            color: #00ff00; 
            font-family: monospace; 
            padding: 15px; 
            border-radius: 5px; 
        }
    </style>
</head>
<body class="bg-dark text-light">

<div class="container py-4">
    <div class="card bg-dark border-success">
        <div class="card-header bg-success text-dark">
            <h2>🐳 DOCKER FIX APLICADO ✅</h2>
            <p class="mb-0">Las imágenes ahora deberían mostrarse correctamente</p>
        </div>

        <div class="card-body">
            <div class="console mb-4">
                <div class="text-success">✅ REPARACIÓN COMPLETADA:</div>
                <div>🔧 Estructura de directorios creada</div>
                <div>🔧 Archivo .htaccess configurado</div>
                <div>🔧 Permisos ajustados para Docker</div>
                <div>🔧 Imágenes de prueba creadas</div>
            </div>

            <h4>🖼️ Test de Imágenes:</h4>
            <div class="row">
                <div class="col-md-6">
                    <h5>Imagen de Prueba 1:</h5>
                    <img src="uploads/productos/test-docker.svg" alt="Test Docker" class="test-image img-fluid">
                    <p><code>uploads/productos/test-docker.svg</code></p>
                </div>
                <div class="col-md-6">
                    <h5>Imagen de Prueba 2:</h5>
                    <img src="uploads/productos/docker-test.svg" alt="Docker Test 2" class="test-image img-fluid">
                    <p><code>uploads/productos/docker-test.svg</code></p>
                </div>
            </div>

            <div class="alert alert-success mt-4">
                <h5>🎯 PRÓXIMOS PASOS:</h5>
                <ol>
                    <li><strong>Si ves las imágenes arriba:</strong> El fix funcionó ✅</li>
                    <li><strong>Ve a productos:</strong> <a href="productos.php" class="btn btn-sm btn-outline-light">productos.php</a></li>
                    <li><strong>Panel Admin:</strong> <a href="admin/" class="btn btn-sm btn-outline-light">admin/</a></li>
                    <li><strong>Sube nuevas imágenes</strong> a través del panel admin</li>
                </ol>
            </div>

            <div class="alert alert-info">
                <h6>📋 Directorios configurados:</h6>
                <ul class="mb-0">
                    <li><code>uploads/productos/</code> - Imágenes principales</li>
                    <li><code>admin/uploads/productos/</code> - Backup admin</li>
                    <li>Permisos configurados para Docker</li>
                    <li>Apache .htaccess configurado</li>
                </ul>
            </div>
        </div>
    </div>
</div>

</body>
</html>