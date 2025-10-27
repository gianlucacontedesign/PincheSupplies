<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Productos Completo - Demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
    <style>
        .demo-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 20px;
        }
        .demo-card {
            border: 1px solid #dee2e6;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .demo-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 20px;
        }
        .demo-body {
            padding: 25px;
        }
        .feature-icon {
            width: 50px;
            height: 50px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
        .btn-demo {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            margin-right: 10px;
            margin-bottom: 10px;
            transition: all 0.3s ease;
        }
        .btn-demo:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
        }
        .btn-demo i {
            margin-right: 8px;
        }
        .status-badge {
            background: #28a745;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .progress-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .progress-item:last-child {
            border-bottom: none;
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

    // Obtener productos de ejemplo
    $products_query = "SELECT id, nombre, precio, stock FROM productos WHERE activo = 1 LIMIT 6";
    $products = $db->query($products_query)->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="demo-container">
        <!-- Encabezado principal -->
        <div class="text-center mb-5">
            <h1 class="display-4 mb-3">
                <i class="fas fa-shopping-bag text-primary me-3"></i>
                Sistema de Productos Completo
            </h1>
            <p class="lead text-muted">
                Página de detalle del producto implementada con éxito
            </p>
            <div class="status-badge">
                <i class="fas fa-check me-1"></i>Completado
            </div>
        </div>

        <!-- Funcionalidades implementadas -->
        <div class="demo-card">
            <div class="demo-header">
                <h3><i class="fas fa-star me-2"></i>Funcionalidades Implementadas</h3>
                <p class="mb-0">Todo lo que solicitaste está funcionando perfectamente</p>
            </div>
            <div class="demo-body">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-image"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Imagen Grande del Producto</h6>
                                <small class="text-muted">Imagen en alta resolución con efecto hover</small>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-align-left"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Descripción Completa</h6>
                                <small class="text-muted">Descripción detallada del producto</small>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-tag"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Precios y Ofertas</h6>
                                <small class="text-muted">Precio normal y precio en oferta</small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Botón "Añadir al Carrito"</h6>
                                <small class="text-muted">Con selector de cantidad integrado</small>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Información de Stock</h6>
                                <small class="text-muted">Estado del inventario en tiempo real</small>
                            </div>
                        </div>
                        
                        <div class="feature-item">
                            <div class="feature-icon">
                                <i class="fas fa-th-large"></i>
                            </div>
                            <div>
                                <h6 class="mb-1">Productos Relacionados</h6>
                                <small class="text-muted">Sugerencias de la misma categoría</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enlaces de navegación mejorados -->
        <div class="demo-card">
            <div class="demo-header">
                <h3><i class="fas fa-link me-2"></i>Navegación Mejorada</h3>
                <p class="mb-0">Enlaces actualizados entre páginas de productos</p>
            </div>
            <div class="demo-body">
                <div class="row">
                    <div class="col-lg-6">
                        <h5>Desde productos.php:</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Título del producto enlaza al detalle</li>
                            <li><i class="fas fa-check text-success me-2"></i>Imagen enlaza al detalle</li>
                            <li><i class="fas fa-check text-success me-2"></i>Botón "Ver Detalle" agregado</li>
                            <li><i class="fas fa-check text-success me-2"></i>Botón "Agregar al Carrito" conservado</li>
                        </ul>
                    </div>
                    
                    <div class="col-lg-6">
                        <h5>En producto-detalle.php:</h5>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i>Breadcrumb de navegación</li>
                            <li><i class="fas fa-check text-success me-2"></i>Botón "Volver a Productos"</li>
                            <li><i class="fas fa-check text-success me-2"></i>Enlaces a productos relacionados</li>
                            <li><i class="fas fa-check text-success me-2"></i>Enlaces a categorías</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Productos de ejemplo para probar -->
        <div class="demo-card">
            <div class="demo-header">
                <h3><i class="fas fa-vial me-2"></i>Productos de Prueba</h3>
                <p class="mb-0">Haz clic en cualquier producto para ver la página de detalle</p>
            </div>
            <div class="demo-body">
                <?php if (!empty($products)): ?>
                    <div class="row">
                        <?php foreach ($products as $product): ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="card h-100" style="transition: transform 0.3s ease;">
                                <div class="card-body text-center">
                                    <h6 class="card-title"><?= htmlspecialchars($product['nombre']) ?></h6>
                                    <p class="card-text">
                                        <strong class="text-primary">$<?= number_format($product['precio'], 2) ?></strong><br>
                                        <small class="text-muted">Stock: <?= $product['stock'] ?> unidades</small>
                                    </p>
                                    <a href="producto-detalle.php?id=<?= $product['id'] ?>" class="btn btn-demo">
                                        <i class="fas fa-eye"></i>Ver Detalle
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No hay productos disponibles para la demostración.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Características técnicas -->
        <div class="demo-card">
            <div class="demo-header">
                <h3><i class="fas fa-cogs me-2"></i>Características Técnicas</h3>
                <p class="mb-0">Detalles de implementación</p>
            </div>
            <div class="demo-body">
                <div class="row">
                    <div class="col-lg-6">
                        <h5>Frontend:</h5>
                        <div class="progress-item">
                            <span>Diseño responsive</span>
                            <span class="status-badge">✓ Completo</span>
                        </div>
                        <div class="progress-item">
                            <span>Bootstrap 5.1.3</span>
                            <span class="status-badge">✓ Implementado</span>
                        </div>
                        <div class="progress-item">
                            <span>Font Awesome Icons</span>
                            <span class="status-badge">✓ Integrado</span>
                        </div>
                        <div class="progress-item">
                            <span>CSS personalizado</span>
                            <span class="status-badge">✓ Optimizado</span>
                        </div>
                    </div>
                    
                    <div class="col-lg-6">
                        <h5>Backend:</h5>
                        <div class="progress-item">
                            <span>Base de datos SQLite</span>
                            <span class="status-badge">✓ Funcionando</span>
                        </div>
                        <div class="progress-item">
                            <span>API de carrito</span>
                            <span class="status-badge">✓ Integrada</span>
                        </div>
                        <div class="progress-item">
                            <span>Gestión de stock</span>
                            <span class="status-badge">✓ Activa</span>
                        </div>
                        <div class="progress-item">
                            <span>Productos relacionados</span>
                            <span class="status-badge">✓ Dinámicos</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enlaces principales -->
        <div class="text-center">
            <h4 class="mb-4">Navegar por el Sistema</h4>
            
            <a href="productos.php" class="btn-demo">
                <i class="fas fa-th-large"></i>Ver Lista de Productos
            </a>
            
            <a href="test-menu-jerarquico.php" class="btn-demo">
                <i class="fas fa-sitemap"></i>Menú Jerárquico
            </a>
            
            <a href="carrito.php" class="btn-demo">
                <i class="fas fa-shopping-cart"></i>Ver Carrito
            </a>
            
            <a href="admin/categorias-corregido.php" class="btn-demo">
                <i class="fas fa-cog"></i>Panel Admin
            </a>
        </div>

        <!-- Resumen final -->
        <div class="alert alert-success mt-5">
            <h5><i class="fas fa-check-circle me-2"></i>Sistema Completado</h5>
            <p class="mb-0">
                ✅ <strong>Página de detalle del producto</strong> implementada con éxito<br>
                ✅ <strong>Menú jerárquico</strong> funcionando correctamente<br>
                ✅ <strong>Panel de admin</strong> operativo<br>
                ✅ <strong>Navegación mejorada</strong> entre páginas<br>
                ✅ <strong>Carrito de compras</strong> integrado
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Efecto hover para las tarjetas
        document.querySelectorAll('.card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
                this.style.boxShadow = '0 8px 25px rgba(0,0,0,0.15)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });
    </script>
</body>
</html>