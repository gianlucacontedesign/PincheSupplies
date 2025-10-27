<?php
// Verificación del menú jerárquico
require_once 'includes/database.php';
require_once 'includes/functions.php';

$page_title = "Verificación - Menú Jerárquico";

try {
    $db = getDB();
    
    // Verificar si tenemos categorías en la base de datos
    $stmt = $db->query("SELECT COUNT(*) as total FROM categorias");
    $total_categorias = $stmt->fetch()['total'];
    
    // Obtener categorías usando la nueva función
    $categorias = getCategorias($db);
    $arbol_categorias = organizarCategoriasEnArbol($categorias);
    
    // Generar el HTML del menú
    $menu_html = generateCategoriesMenu($db);
    
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4">
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h1 class="h4 mb-0">
                            <i class="fas fa-check-circle"></i> Verificación del Menú Jerárquico
                        </h1>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i> 
                                <strong>Error:</strong> <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php else: ?>
                            
                            <!-- Estadísticas -->
                            <div class="row mb-4">
                                <div class="col-md-4">
                                    <div class="card text-center border-primary">
                                        <div class="card-body">
                                            <i class="fas fa-database fa-2x text-primary mb-2"></i>
                                            <h5><?php echo $total_categorias; ?></h5>
                                            <small class="text-muted">Total en BD</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card text-center border-success">
                                        <div class="card-body">
                                            <i class="fas fa-layer-group fa-2x text-success mb-2"></i>
                                            <h5><?php echo count($arbol_categorias); ?></h5>
                                            <small class="text-muted">Categorías Principales</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="card text-center border-info">
                                        <div class="card-body">
                                            <i class="fas fa-tags fa-2x text-info mb-2"></i>
                                            <h5><?php echo array_sum(array_map(function($c) { return count($c['subcategorias'] ?? []); }, $arbol_categorias)); ?></h5>
                                            <small class="text-muted">Subcategorías</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Estado de las funciones -->
                            <div class="row mb-4">
                                <div class="col-12">
                                    <h5><i class="fas fa-cogs"></i> Estado de las Funciones</h5>
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <tbody>
                                                <tr>
                                                    <td><i class="fas fa-check text-success"></i> <code>getCategorias()</code></td>
                                                    <td>Funciona correctamente</td>
                                                    <td><span class="badge bg-success"><?php echo count($categorias); ?> categorías</span></td>
                                                </tr>
                                                <tr>
                                                    <td><i class="fas fa-check text-success"></i> <code>organizarCategoriasEnArbol()</code></td>
                                                    <td>Estructura jerárquica creada</td>
                                                    <td><span class="badge bg-info"><?php echo count($arbol_categorias); ?> ramas</span></td>
                                                </tr>
                                                <tr>
                                                    <td><i class="fas fa-check text-success"></i> <code>generateCategoriesMenu()</code></td>
                                                    <td>HTML generado correctamente</td>
                                                    <td><span class="badge bg-primary"><?php echo strlen($menu_html); ?> caracteres</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Vista previa del menú generado -->
                            <?php if (!empty($menu_html)): ?>
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <h5><i class="fas fa-code"></i> HTML del Menú Generado</h5>
                                        <div class="bg-light p-3 rounded">
                                            <code style="white-space: pre-wrap; font-size: 0.8rem;"><?php echo htmlspecialchars($menu_html); ?></code>
                                        </div>
                                    </div>
                                </div>

                                <!-- Vista del menú renderizado -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <h5><i class="fas fa-eye"></i> Menú Renderizado (Prueba Visual)</h5>
                                        <div class="border rounded p-3 bg-white">
                                            <nav class="main-navigation" style="position: relative; border: none;">
                                                <ul class="nav-menu" style="justify-content: flex-start;">
                                                    <li>
                                                        <a href="#productos">Productos</a>
                                                        <div class="dropdown-menu" style="position: relative; display: block; box-shadow: none; border: 1px dashed #dee2e6;">
                                                            <?php echo $menu_html; ?>
                                                            <a href="productos.php">Ver todos los productos</a>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </nav>
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle"></i> 
                                            Esta es una vista estática. El menú real se desplegará con hover.
                                        </small>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <!-- Estructura de categorías -->
                            <?php if (!empty($arbol_categorias)): ?>
                                <div class="row">
                                    <div class="col-12">
                                        <h5><i class="fas fa-sitemap"></i> Estructura de Categorías Detectada</h5>
                                        <div class="bg-white border rounded p-3">
                                            <?php foreach ($arbol_categorias as $categoria): ?>
                                                <div class="mb-2">
                                                    <strong>
                                                        <i class="fas fa-layer-group text-primary"></i> 
                                                        <?php echo htmlspecialchars($categoria['nombre']); ?>
                                                    </strong>
                                                    <?php if (!empty($categoria['subcategorias'])): ?>
                                                        <ul class="list-unstyled ms-3 mt-1">
                                                            <?php foreach ($categoria['subcategorias'] as $sub): ?>
                                                                <li class="text-muted">
                                                                    <i class="fas fa-tag text-success"></i> 
                                                                    <?php echo htmlspecialchars($sub['nombre']); ?>
                                                                </li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle"></i> 
                                    <strong>No hay categorías:</strong> Crea algunas categorías en el admin para ver el menú jerárquico.
                                </div>
                            <?php endif; ?>

                        <?php endif; ?>

                        <!-- Acciones -->
                        <hr class="my-4">
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="demo-menu-jerarquico.php" class="btn btn-primary">
                                <i class="fas fa-eye"></i> Ver Demo del Menú
                            </a>
                            <a href="admin/categorias.php" class="btn btn-success">
                                <i class="fas fa-cog"></i> Gestionar Categorías
                            </a>
                            <a href="index.php" class="btn btn-outline-secondary">
                                <i class="fas fa-home"></i> Ir al Sitio
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>