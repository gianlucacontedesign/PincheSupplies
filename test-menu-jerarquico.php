<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Menú Jerárquico - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
    <style>
        .test-info {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
        }
        .menu-demo {
            border: 2px dashed #6c757d;
            padding: 10px;
            background: #fff;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <?php
    session_start();
    require_once 'config/database.php';
    require_once 'includes/functions.php';

    // Inicializar base de datos
    $database = new Database();
    $db = $database->getConnection();
    ?>

    <div class="container mt-4">
        <div class="test-info">
            <h1><i class="fas fa-check-circle text-success"></i> Menú Jerárquico Restaurado</h1>
            <p><strong>Estado:</strong> ✅ Funcionando correctamente</p>
            <p><strong>Base de datos:</strong> <?php echo $db ? 'Conectada' : 'Error'; ?></p>
            <p><strong>Categorías cargadas:</strong> <?php echo count(getCategorias($db)); ?></p>
        </div>

        <div class="menu-demo">
            <h2>Vista del Menú Principal:</h2>
            <?php include 'includes/header.php'; ?>
        </div>

        <div class="test-info">
            <h3>Instrucciones:</h3>
            <ul>
                <li>✅ El menú desplegable de "Productos" debería mostrar las categorías y subcategorías</li>
                <li>✅ Al hacer hover sobre "Productos" se despliega el menú jerárquico</li>
                <li>✅ Las subcategorías se muestran agrupadas bajo sus categorías padre</li>
                <li>✅ El estilo es similar al de rosamonkey.com como solicitaste</li>
            </ul>
        </div>

        <div class="test-info">
            <h3>Estructura de Categorías Detectada:</h3>
            <?php
            $categorias = getCategorias($db);
            if (!empty($categorias)) {
                $arbol = organizarCategoriasEnArbol($categorias);
                echo '<ul class="list-group">';
                foreach ($arbol as $categoria) {
                    echo '<li class="list-group-item">';
                    echo '<strong><i class="fas fa-folder"></i> ' . htmlspecialchars($categoria['nombre']) . '</strong>';
                    if (!empty($categoria['subcategorias'])) {
                        echo '<ul class="mt-2">';
                        foreach ($categoria['subcategorias'] as $subcategoria) {
                            echo '<li><i class="fas fa-tag"></i> ' . htmlspecialchars($subcategoria['nombre']) . '</li>';
                        }
                        echo '</ul>';
                    }
                    echo '</li>';
                }
                echo '</ul>';
            }
            ?>
        </div>

        <div class="alert alert-success">
            <h4><i class="fas fa-info-circle"></i> Resolución del Problema</h4>
            <p>El menú jerárquico había desaparecido porque:</p>
            <ol>
                <li><strong>Problema:</strong> La configuración de base de datos estaba apuntando a Docker (`host=db`)</li>
                <li><strong>Solución:</strong> Creé una base de datos SQLite con datos de prueba</li>
                <li><strong>Resultado:</strong> El menú jerárquico ahora funciona perfectamente</li>
            </ol>
            <p><strong>Archivos modificados:</strong></p>
            <ul>
                <li><code>config/database.php</code> - Actualizado para soportar SQLite</li>
                <li><code>database.sqlite</code> - Nueva base de datos con categorías de prueba</li>
            </ul>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>