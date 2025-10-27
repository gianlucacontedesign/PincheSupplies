<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Inicializar base de datos
$database = new Database();
$db = $database->getConnection();

// Obtener filtros
$categoria_filter = isset($_GET['categoria']) ? (int)$_GET['categoria'] : 0;
$subcategoria_filter = isset($_GET['subcategoria']) ? (int)$_GET['subcategoria'] : 0;

// Consultar categorías y subcategorías usando la vista jerárquica
$categories_query = "SELECT * FROM vista_categorias_completa WHERE activo = 1 ORDER BY COALESCE(parent_id, id), orden, nombre";
$categories = $db->query($categories_query)->fetchAll();

// Organizar categorías principales y subcategorías
$categorias_principales = [];
$subcategorias_por_categoria = [];

foreach ($categories as $category) {
    if ($category['parent_id'] === null) {
        $categorias_principales[] = $category;
    } else {
        if (!isset($subcategorias_por_categoria[$category['parent_id']])) {
            $subcategorias_por_categoria[$category['parent_id']] = [];
        }
        $subcategorias_por_categoria[$category['parent_id']][] = $category;
    }
}

// Construir consulta de productos con jerarquía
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
                   WHERE p.activo = 1";

$params = [];

// Aplicar filtros
if ($subcategoria_filter > 0) {
    $products_query .= " AND p.categoria_id = ?";
    $params[] = $subcategoria_filter;
} elseif ($categoria_filter > 0) {
    $products_query .= " AND (p.categoria_id = ? OR c.parent_id = ?)";
    $params[] = $categoria_filter;
    $params[] = $categoria_filter;
}

$products_query .= " ORDER BY p.destacado DESC, p.id DESC";

$stmt = $db->prepare($products_query);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Determinar título de página según filtros
$page_title = "Todos los Productos";
if ($subcategoria_filter > 0) {
    $subcategoria_actual = array_filter($categories, function($c) use ($subcategoria_filter) {
        return $c['id'] == $subcategoria_filter;
    });
    if (!empty($subcategoria_actual)) {
        $subcategoria_actual = array_values($subcategoria_actual)[0];
        $page_title = $subcategoria_actual['nombre_completo'];
    }
} elseif ($categoria_filter > 0) {
    $categoria_actual = array_filter($categorias_principales, function($c) use ($categoria_filter) {
        return $c['id'] == $categoria_filter;
    });
    if (!empty($categoria_actual)) {
        $categoria_actual = array_values($categoria_actual)[0];
        $page_title = $categoria_actual['nombre'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - Pinche Supplies</title>
    <meta name="description" content="Catálogo completo de insumos profesionales para tatuajes. Máquinas, tintas, agujas, cartuchos y todo lo que necesitas.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="hero-title"><?= htmlspecialchars($page_title) ?></h1>
            <p class="hero-subtitle">
                <?php if ($categoria_filter || $subcategoria_filter): ?>
                    <a href="productos.php" class="text-light"><i class="fas fa-arrow-left"></i> Ver todos los productos</a>
                <?php else: ?>
                    Descubre nuestra amplia gama de productos de calidad premium diseñados especialmente para ti
                <?php endif; ?>
            </p>
        </div>
    </section>

    <!-- Products Section -->
    <section class="container my-5">
        <!-- Filter Buttons - Categorías Principales -->
        <div class="text-center mb-4">
            <h5 class="mb-3">Categorías Principales</h5>
            <button class="btn btn-pinche mx-1 mb-2 filter-btn <?= $categoria_filter == 0 && $subcategoria_filter == 0 ? 'active' : '' ?>" 
                    onclick="window.location.href='productos.php'">
                <i class="fas fa-th-large"></i> Todos
            </button>
            <?php foreach ($categorias_principales as $categoria): ?>
            <button class="btn btn-outline-pinche mx-1 mb-2 filter-btn <?= $categoria_filter == $categoria['id'] ? 'active' : '' ?>" 
                    onclick="window.location.href='productos.php?categoria=<?= $categoria['id'] ?>'">
                <i class="fas fa-folder"></i> <?= htmlspecialchars($categoria['nombre']) ?>
                <span class="badge bg-light text-dark ms-1"><?= $categoria['total_productos'] ?></span>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Filter Buttons - Subcategorías (si hay una categoría seleccionada) -->
        <?php if ($categoria_filter > 0 && isset($subcategorias_por_categoria[$categoria_filter])): ?>
        <div class="text-center mb-4">
            <h6 class="mb-3 text-muted">Subcategorías</h6>
            <button class="btn btn-outline-secondary btn-sm mx-1 mb-2 <?= $subcategoria_filter == 0 ? 'active' : '' ?>" 
                    onclick="window.location.href='productos.php?categoria=<?= $categoria_filter ?>'">
                <i class="fas fa-list"></i> Todas las subcategorías
            </button>
            <?php foreach ($subcategorias_por_categoria[$categoria_filter] as $subcategoria): ?>
            <button class="btn btn-outline-info btn-sm mx-1 mb-2 <?= $subcategoria_filter == $subcategoria['id'] ? 'active' : '' ?>" 
                    onclick="window.location.href='productos.php?subcategoria=<?= $subcategoria['id'] ?>'">
                <i class="fas fa-folder-open"></i> <?= htmlspecialchars($subcategoria['nombre']) ?>
                <span class="badge bg-light text-dark ms-1"><?= $subcategoria['total_productos'] ?></span>
            </button>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Breadcrumb -->
        <?php if ($categoria_filter || $subcategoria_filter): ?>
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="productos.php">Productos</a></li>
                <?php if ($categoria_filter): ?>
                    <?php 
                    $categoria_actual = array_filter($categorias_principales, function($c) use ($categoria_filter) {
                        return $c['id'] == $categoria_filter;
                    });
                    if (!empty($categoria_actual)) {
                        $categoria_actual = array_values($categoria_actual)[0];
                    ?>
                    <li class="breadcrumb-item <?= $subcategoria_filter ? '' : 'active' ?>">
                        <?php if ($subcategoria_filter): ?>
                            <a href="productos.php?categoria=<?= $categoria_filter ?>"><?= htmlspecialchars($categoria_actual['nombre']) ?></a>
                        <?php else: ?>
                            <?= htmlspecialchars($categoria_actual['nombre']) ?>
                        <?php endif; ?>
                    </li>
                    <?php } ?>
                <?php endif; ?>
                <?php if ($subcategoria_filter): ?>
                    <?php 
                    $subcategoria_actual = array_filter($categories, function($c) use ($subcategoria_filter) {
                        return $c['id'] == $subcategoria_filter;
                    });
                    if (!empty($subcategoria_actual)) {
                        $subcategoria_actual = array_values($subcategoria_actual)[0];
                    ?>
                    <li class="breadcrumb-item active"><?= htmlspecialchars($subcategoria_actual['nombre']) ?></li>
                    <?php } ?>
                <?php endif; ?>
            </ol>
        </nav>
        <?php endif; ?>

        <!-- Products Grid -->
        <div class="row" id="products-grid">
            <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No hay productos disponibles</h5>
                <p class="text-muted">Los productos aparecerán aquí cuando sean agregados desde el panel de administración.</p>
                <a href="admin/" class="btn btn-pinche mt-3">
                    <i class="fas fa-plus me-2"></i>Agregar Productos
                </a>
            </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                <div class="col-lg-4 col-md-6 col-sm-12 mb-4 product-item" data-category="categoria<?= $product['categoria_id'] ?>">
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
    </section>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/dropdown.js"></script>
    <script>        
        // Función para agregar productos al carrito
        function addToCart(productId, quantity = 1) {
            fetch('api/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'add',
                    product_id: productId,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ Producto agregado al carrito');
                    updateCartCounter();
                } else {
                    alert('❌ Error: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Error al agregar producto al carrito');
            });
        }
        
        // Función para actualizar contador del carrito
        function updateCartCounter() {
            fetch('api/cart.php')
                .then(response => response.json())
                .then(data => {
                    const counter = document.querySelector('.cart-counter');
                    if (counter) {
                        counter.textContent = data.summary.items_count;
                        counter.style.display = data.summary.items_count > 0 ? 'inline' : 'none';
                    }
                })
                .catch(error => console.error('Error updating cart counter:', error));
        }
        
        // Inicializar contador del carrito al cargar la página
        document.addEventListener('DOMContentLoaded', updateCartCounter);
    </script>
</body>
</html>