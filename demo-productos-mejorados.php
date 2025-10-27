<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Inicializar base de datos
$database = new Database();
$db = $database->getConnection();

// Obtener productos para demostración
$products_query = "SELECT p.*, 
                          c.nombre as categoria_nombre,
                          c.parent_id,
                          cp.nombre as categoria_padre_nombre,
                          CASE 
                              WHEN c.parent_id IS NULL THEN c.nombre
                              ELSE CONCAT(cp.nombre, ' > ', c.nombre)
                          END as categoria_completa
                   FROM productos p 
                   LEFT JOIN categorias c ON p.categoria_id = c.id 
                   LEFT JOIN categorias cp ON c.parent_id = cp.id
                   WHERE p.activo = 1
                   ORDER BY p.destacado DESC, p.id DESC
                   LIMIT 6";

$stmt = $db->prepare($products_query);
$stmt->execute();
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo - Productos Mejorados - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
    <style>
        .demo-banner {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 20px 0;
            text-align: center;
            margin-bottom: 30px;
        }
        .demo-banner h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
        }
        .demo-banner p {
            margin: 10px 0 0 0;
            opacity: 0.9;
        }
        .demo-nav {
            background: white;
            padding: 15px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .demo-nav .nav-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
        }
        .demo-nav a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        .demo-nav a:hover {
            background: var(--primary-color);
            color: white;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Banner Demo -->
    <div class="demo-banner">
        <div class="container">
            <h1><i class="fas fa-magic"></i> Demo - Productos Mejorados</h1>
            <p>Nuevos diseños de tarjetas de productos y menú desplegable mejorado</p>
        </div>
    </div>

    <!-- Navigation Demo -->
    <div class="demo-nav">
        <div class="container">
            <div class="nav-links">
                <a href="#productos-demo"><i class="fas fa-th-large"></i> Ver Productos</a>
                <a href="productos.php"><i class="fas fa-shopping-bag"></i> Página Completa</a>
                <a href="admin/"><i class="fas fa-cog"></i> Panel Admin</a>
                <a href="index.php"><i class="fas fa-home"></i> Inicio</a>
            </div>
        </div>
    </div>

    <!-- Instrucciones -->
    <section class="container mb-5">
        <div class="row">
            <div class="col-12">
                <div class="alert alert-info">
                    <h4><i class="fas fa-info-circle"></i> Mejoras Implementadas</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <h6><i class="fas fa-star text-warning"></i> Nuevas Tarjetas de Productos:</h6>
                            <ul>
                                <li>Diseño moderno con efectos de hover</li>
                                <li>Badges visuales para stock y productos destacados</li>
                                <li>Overlay con acciones rápidas</li>
                                <li>Mejor distribución de información</li>
                                <li>Completamente responsive</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="fas fa-bars text-primary"></i> Menú Desplegable Mejorado:</h6>
                            <ul>
                                <li>Header y footer informativos</li>
                                <li>Mejor organización de categorías</li>
                                <li>Efectos de animación suaves</li>
                                <li>Indicadores visuales mejorados</li>
                                <li>Diseño más intuitivo</li>
                            </ul>
                        </div>
                    </div>
                    <hr>
                    <p class="mb-0"><strong>Prueba:</strong> Pasa el mouse sobre el menú "Productos" en la navegación superior y sobre las tarjetas de productos a continuación.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Demo de Productos -->
    <section class="container mb-5" id="productos-demo">
        <div class="text-center mb-4">
            <h2 class="mb-3">Nuevas Tarjetas de Productos</h2>
            <p class="text-muted">Pasa el mouse sobre las tarjetas para ver los efectos interactivos</p>
        </div>

        <div class="row">
            <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No hay productos para mostrar</h5>
                <p class="text-muted">Agrega algunos productos desde el panel de administración para ver la demo.</p>
                <a href="admin/" class="btn btn-pinche mt-3">
                    <i class="fas fa-plus me-2"></i>Ir al Panel Admin
                </a>
            </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4 product-item">
                    <div class="product-card-modern">
                        <!-- Badges y etiquetas -->
                        <div class="product-badges">
                            <?php if ($product['destacado']): ?>
                                <span class="badge-destacado">
                                    <i class="fas fa-star"></i> Destacado
                                </span>
                            <?php endif; ?>
                            
                            <?php if ($product['stock'] <= 0): ?>
                                <span class="badge-stock badge-sin-stock">Sin Stock</span>
                            <?php elseif ($product['stock'] <= 5): ?>
                                <span class="badge-stock badge-pocas-unidades">Últimas <?= $product['stock'] ?></span>
                            <?php endif; ?>
                        </div>

                        <!-- Imagen del producto -->
                        <div class="product-image-container">
                            <a href="producto-detalle.php?id=<?= $product['id'] ?>" class="product-image-link">
                                <?php if ($product['imagen'] && file_exists($product['imagen'])): ?>
                                    <img src="mostrar-imagen.php?file=<?= urlencode(basename($product['imagen'])) ?>" 
                                         alt="<?= htmlspecialchars($product['nombre']) ?>" 
                                         class="product-image"
                                         onerror="this.src='mostrar-imagen.php?file=placeholder.jpg'">
                                <?php else: ?>
                                    <div class="product-placeholder">
                                        <i class="fas fa-box"></i>
                                    </div>
                                <?php endif; ?>
                            </a>
                            
                            <!-- Overlay con acciones rápidas -->
                            <div class="product-overlay">
                                <div class="quick-actions">
                                    <button class="btn-quick-view" onclick="window.location.href='producto-detalle.php?id=<?= $product['id'] ?>'">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <?php if ($product['stock'] > 0): ?>
                                        <button class="btn-quick-cart" onclick="addToCart(<?= $product['id'] ?>)">
                                            <i class="fas fa-shopping-cart"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Información del producto -->
                        <div class="product-info">
                            <?php if ($product['categoria_completa']): ?>
                            <div class="product-category">
                                <i class="fas fa-tag"></i>
                                <span><?= htmlspecialchars($product['categoria_completa']) ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <h3 class="product-title">
                                <a href="producto-detalle.php?id=<?= $product['id'] ?>">
                                    <?= htmlspecialchars($product['nombre']) ?>
                                </a>
                            </h3>
                            
                            <p class="product-description">
                                <?= htmlspecialchars(substr($product['descripcion'] ?? 'Producto de calidad premium', 0, 80)) ?>
                                <?= strlen($product['descripcion'] ?? '') > 80 ? '...' : '' ?>
                            </p>
                            
                            <div class="product-price-section">
                                <div class="price-wrapper">
                                    <span class="price-current">$<?= number_format($product['precio'], 2) ?></span>
                                    <?php if ($product['stock'] > 0): ?>
                                        <span class="stock-info">
                                            <i class="fas fa-check-circle"></i> 
                                            <?= $product['stock'] ?> disponibles
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <!-- Botones de acción -->
                            <div class="product-actions">
                                <?php if ($product['stock'] > 0): ?>
                                    <button class="btn-add-cart" onclick="addToCart(<?= $product['id'] ?>)">
                                        <i class="fas fa-shopping-cart"></i>
                                        <span>Agregar al Carrito</span>
                                    </button>
                                    <a href="producto-detalle.php?id=<?= $product['id'] ?>" class="btn-view-detail">
                                        Ver Detalle
                                    </a>
                                <?php else: ?>
                                    <button class="btn-out-stock" disabled>
                                        <i class="fas fa-times"></i>
                                        <span>Sin Stock</span>
                                    </button>
                                    <a href="producto-detalle.php?id=<?= $product['id'] ?>" class="btn-view-detail">
                                        Ver Detalle
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Botón para ver más -->
        <div class="text-center mt-4">
            <a href="productos.php" class="btn btn-pinche btn-lg">
                <i class="fas fa-shopping-bag me-2"></i>Ver Todos los Productos
            </a>
        </div>
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/dropdown.js"></script>
    <script>        
        // Función para agregar productos al carrito
        function addToCart(productId, quantity = 1) {
            // Simulación del agregado al carrito
            alert('Producto agregado al carrito (Demo)\nID: ' + productId);
        }

        // Smooth scroll para navegación interna
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>
