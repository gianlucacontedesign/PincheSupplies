<?php
// Demo del nuevo diseño de categorías estilo RosaMonkey
$page_title = "Demo - Nuevo Diseño de Categorías";

// Datos de ejemplo que simulan la estructura de RosaMonkey
$categorias_demo = [
    [
        'id' => 1,
        'nombre' => 'Máquinas',
        'descripcion' => 'Equipos de tatuaje profesionales',
        'parent_id' => null,
        'activo' => 1,
        'total_productos' => 45,
        'subcategorias' => [
            [
                'id' => 11,
                'nombre' => 'Pen inalámbricas',
                'descripcion' => 'Máquinas pen sin cables para mayor libertad',
                'parent_id' => 1,
                'activo' => 1,
                'total_productos' => 12
            ],
            [
                'id' => 12,
                'nombre' => 'Rotativas',
                'descripcion' => 'Máquinas rotativas tradicionales',
                'parent_id' => 1,
                'activo' => 1,
                'total_productos' => 18
            ],
            [
                'id' => 13,
                'nombre' => 'Electromagnéticas',
                'descripcion' => 'Máquinas electromagnéticas clásicas',
                'parent_id' => 1,
                'activo' => 1,
                'total_productos' => 15
            ]
        ]
    ],
    [
        'id' => 2,
        'nombre' => 'Equipamiento',
        'descripcion' => 'Accesorios y equipamiento para estudios',
        'parent_id' => null,
        'activo' => 1,
        'total_productos' => 32,
        'subcategorias' => [
            [
                'id' => 21,
                'nombre' => 'Fuentes, Cables y Pedales',
                'descripcion' => 'Equipamiento eléctrico esencial',
                'parent_id' => 2,
                'activo' => 1,
                'total_productos' => 20
            ],
            [
                'id' => 22,
                'nombre' => 'Termo Copiadoras',
                'descripcion' => 'Equipos para transferir diseños',
                'parent_id' => 2,
                'activo' => 1,
                'total_productos' => 8
            ],
            [
                'id' => 23,
                'nombre' => 'Mobiliario y Luces',
                'descripcion' => 'Mobiliario profesional para estudios',
                'parent_id' => 2,
                'activo' => 1,
                'total_productos' => 4
            ]
        ]
    ],
    [
        'id' => 3,
        'nombre' => 'Agujas y Cartuchos',
        'descripcion' => 'Agujas y cartuchos de alta calidad',
        'parent_id' => null,
        'activo' => 1,
        'total_productos' => 78,
        'subcategorias' => [
            [
                'id' => 31,
                'nombre' => 'Agujas',
                'descripcion' => 'Agujas sueltas de diversos tipos',
                'parent_id' => 3,
                'activo' => 1,
                'total_productos' => 35
            ],
            [
                'id' => 32,
                'nombre' => 'Cartuchos',
                'descripcion' => 'Cartuchos desechables premium',
                'parent_id' => 3,
                'activo' => 1,
                'total_productos' => 28
            ],
            [
                'id' => 33,
                'nombre' => 'Punteras, Grips y Tips',
                'descripcion' => 'Accesorios para agujas y cartuchos',
                'parent_id' => 3,
                'activo' => 1,
                'total_productos' => 15
            ]
        ]
    ],
    [
        'id' => 4,
        'nombre' => 'Tintas y Pigmentos',
        'descripcion' => 'Tintas profesionales de alta calidad',
        'parent_id' => null,
        'activo' => 1,
        'total_productos' => 120,
        'subcategorias' => []
    ],
    [
        'id' => 5,
        'nombre' => 'Kits',
        'descripcion' => 'Kits completos para iniciar',
        'parent_id' => null,
        'activo' => 1,
        'total_productos' => 15,
        'subcategorias' => []
    ]
];

// Función para organizar categorías en árbol (igual que en el admin)
function organizarEnArbol($categorias) {
    $arbol = [];
    foreach ($categorias as $categoria) {
        if ($categoria['parent_id'] === null) {
            $arbol[] = $categoria;
        }
    }
    return $arbol;
}

$arbol_categorias = organizarEnArbol($categorias_demo);
$editando = null; // Para la demo no hay edición
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- Estilos del nuevo diseño -->
    <style>
    .categoria-principal { 
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-left: 5px solid #007bff; 
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin-bottom: 15px;
    }
    .subcategoria { 
        background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
        border-left: 4px solid #28a745; 
        margin-left: 30px;
        margin-top: 8px;
        border-radius: 6px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .tree-view {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    .tree-item {
        padding: 12px 16px;
        border-radius: 8px;
        margin: 4px 0;
        transition: all 0.3s ease;
    }
    .tree-item:hover {
        transform: translateX(3px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
    }
    .badge-productos {
        font-size: 0.75em;
        padding: 4px 8px;
    }
    .categoria-title {
        font-size: 1.1em;
        font-weight: 600;
        color: #343a40;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .subcategoria-title {
        font-size: 0.95em;
        font-weight: 500;
        color: #495057;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .categoria-icon {
        width: 20px;
        height: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #007bff;
        color: white;
        border-radius: 4px;
        font-size: 0.8em;
    }
    .subcategoria-icon {
        width: 18px;
        height: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #28a745;
        color: white;
        border-radius: 3px;
        font-size: 0.7em;
    }
    .menu-structure {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        padding: 0;
        overflow: hidden;
    }
    .breadcrumb-style {
        color: #6c757d;
        font-size: 0.85em;
        margin-top: 4px;
    }
    .category-stats {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid py-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h1 class="h3 mb-1">
                            <i class="fas fa-sitemap text-primary"></i> 
                            Demo - Nuevo Diseño de Categorías
                        </h1>
                        <p class="text-muted mb-0">
                            Vista previa del nuevo diseño estilo RosaMonkey para el admin de categorías
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas rápidas -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-layer-group fa-2x text-primary mb-2"></i>
                        <h5 class="card-title"><?php echo count(array_filter($categorias_demo, function($c) { return $c['parent_id'] === null; })); ?></h5>
                        <p class="card-text text-muted">Categorías Principales</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-tags fa-2x text-success mb-2"></i>
                        <h5 class="card-title"><?php echo array_sum(array_map(function($c) { return count($c['subcategorias']); }, $categorias_demo)); ?></h5>
                        <p class="card-text text-muted">Subcategorías</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-boxes fa-2x text-warning mb-2"></i>
                        <h5 class="card-title"><?php echo array_sum(array_column($categorias_demo, 'total_productos')); ?></h5>
                        <p class="card-text text-muted">Total Productos</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-chart-line fa-2x text-info mb-2"></i>
                        <h5 class="card-title"><?php echo count($categorias_demo); ?></h5>
                        <p class="card-text text-muted">Total Categorías</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Vista Jerárquica -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-sitemap"></i> Vista Jerárquica Estilo RosaMonkey
                        </h5>
                        <span class="badge bg-primary"><?php echo count($categorias_demo); ?> categorías</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="menu-structure">
                            <?php foreach ($arbol_categorias as $index => $categoria): ?>
                                <div class="tree-item categoria-principal">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="categoria-title">
                                                <div class="categoria-icon">
                                                    <i class="fas fa-layer-group"></i>
                                                </div>
                                                <span><?php echo htmlspecialchars($categoria['nombre']); ?></span>
                                            </div>
                                            
                                            <?php if ($categoria['descripcion']): ?>
                                                <div class="breadcrumb-style mt-1">
                                                    <i class="fas fa-info-circle"></i> <?php echo htmlspecialchars($categoria['descripcion']); ?>
                                                </div>
                                            <?php endif; ?>
                                            
                                            <div class="category-stats mt-2">
                                                <?php if ($categoria['total_productos'] > 0): ?>
                                                    <span class="badge bg-primary badge-productos">
                                                        <i class="fas fa-box"></i> <?php echo $categoria['total_productos']; ?> productos
                                                    </span>
                                                <?php endif; ?>
                                                
                                                <?php if (!empty($categoria['subcategorias'])): ?>
                                                    <span class="badge bg-info badge-productos">
                                                        <i class="fas fa-sitemap"></i> <?php echo count($categoria['subcategorias']); ?> subcategorías
                                                    </span>
                                                <?php endif; ?>
                                                
                                                <span class="badge bg-success">Activa</span>
                                            </div>
                                        </div>
                                        <div class="btn-group btn-group-sm">
                                            <button class="btn btn-outline-primary" title="Editar Categoría">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-outline-danger" title="Eliminar Categoría">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Subcategorías estilo menú -->
                                    <?php if (!empty($categoria['subcategorias'])): ?>
                                        <div class="mt-3">
                                            <div class="breadcrumb-style mb-2">
                                                <i class="fas fa-angle-right"></i> Subcategorías de <strong><?php echo htmlspecialchars($categoria['nombre']); ?></strong>
                                            </div>
                                            <?php foreach ($categoria['subcategorias'] as $subcategoria): ?>
                                                <div class="tree-item subcategoria">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div class="flex-grow-1">
                                                            <div class="subcategoria-title">
                                                                <div class="subcategoria-icon">
                                                                    <i class="fas fa-tag"></i>
                                                                </div>
                                                                <span><?php echo htmlspecialchars($subcategoria['nombre']); ?></span>
                                                            </div>
                                                            
                                                            <?php if ($subcategoria['descripcion']): ?>
                                                                <div class="breadcrumb-style mt-1">
                                                                    <?php echo htmlspecialchars($subcategoria['descripcion']); ?>
                                                                </div>
                                                            <?php endif; ?>
                                                            
                                                            <div class="breadcrumb-style mt-1">
                                                                <i class="fas fa-home"></i> <?php echo htmlspecialchars($categoria['nombre']); ?> 
                                                                <i class="fas fa-angle-right mx-1"></i> 
                                                                <strong><?php echo htmlspecialchars($subcategoria['nombre']); ?></strong>
                                                            </div>
                                                            
                                                            <div class="category-stats mt-2">
                                                                <?php if ($subcategoria['total_productos'] > 0): ?>
                                                                    <span class="badge bg-success badge-productos">
                                                                        <i class="fas fa-box"></i> <?php echo $subcategoria['total_productos']; ?> productos
                                                                    </span>
                                                                <?php endif; ?>
                                                                
                                                                <span class="badge bg-success">Activa</span>
                                                            </div>
                                                        </div>
                                                        <div class="btn-group btn-group-sm">
                                                            <button class="btn btn-outline-primary" title="Editar Subcategoría">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <button class="btn btn-outline-danger" title="Eliminar Subcategoría">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <?php if ($index < count($arbol_categorias) - 1): ?>
                                    <hr class="my-0" style="border-color: #dee2e6;">
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información adicional -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="alert alert-success border-0">
                    <h5 class="alert-heading">
                        <i class="fas fa-check-circle"></i> ¡Nuevo Diseño Implementado!
                    </h5>
                    <p class="mb-2">
                        El diseño de categorías ahora sigue el estilo de RosaMonkey con mejor organización visual:
                    </p>
                    <ul class="mb-2">
                        <li><strong>Vista jerárquica clara:</strong> Categorías principales con sus subcategorías organizadas</li>
                        <li><strong>Navegación tipo breadcrumb:</strong> Muestra la ruta completa de cada subcategoría</li>
                        <li><strong>Estadísticas visuales:</strong> Contador de productos y subcategorías</li>
                        <li><strong>Diseño moderno:</strong> Gradientes, sombras y animaciones sutiles</li>
                        <li><strong>Iconografía consistente:</strong> Iconos distintivos para cada tipo de categoría</li>
                    </ul>
                    <hr>
                    <p class="mb-0">
                        <strong>Próximo paso:</strong> Prueba el nuevo <code>admin/categorias.php</code> para crear y gestionar tus categorías con este diseño mejorado.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>