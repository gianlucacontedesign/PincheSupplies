<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Inicializar base de datos
$database = new Database();
$db = $database->getConnection();

// Obtener ID del producto
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    header('Location: productos.php');
    exit();
}

// Obtener datos del producto
$query = "SELECT p.*, 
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
          WHERE p.id = ? AND p.activo = 1";

$stmt = $db->prepare($query);
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: productos.php');
    exit();
}

// Obtener productos relacionados de la misma categoría
$related_query = "SELECT id, nombre, precio, imagen, stock 
                  FROM productos 
                  WHERE categoria_id = ? AND id != ? AND activo = 1 
                  LIMIT 4";
$stmt_related = $db->prepare($related_query);
$stmt_related->execute([$product['categoria_id'], $product_id]);
$related_products = $stmt_related->fetchAll(PDO::FETCH_ASSOC);

$page_title = htmlspecialchars($product['nombre']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?> - Pinche Supplies</title>
    <meta name="description" content="<?= htmlspecialchars(substr($product['descripcion'] ?? '', 0, 160)) ?>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Main CSS -->
    <link href="css/main.css" rel="stylesheet">
    
    <style>
        .product-detail-container {
            margin-top: 30px;
            margin-bottom: 50px;
        }
        
        .product-image-container {
            position: relative;
            max-height: 500px;
            overflow: hidden;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .product-image {
            width: 100%;
            height: 500px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .product-image:hover {
            transform: scale(1.05);
        }
        
        .product-badges {
            position: absolute;
            top: 15px;
            left: 15px;
            z-index: 10;
        }
        
        .product-badges .badge {
            display: block;
            margin-bottom: 5px;
            font-size: 0.9rem;
        }
        
        .product-info {
            padding-left: 30px;
        }
        
        .product-title {
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 15px;
            line-height: 1.3;
        }
        
        .product-category {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            margin-bottom: 20px;
            display: inline-block;
        }
        
        .product-category:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }
        
        .product-price {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        
        .product-price-old {
            font-size: 1.5rem;
            color: var(--text-light);
            text-decoration: line-through;
            margin-right: 15px;
        }
        
        .product-description {
            font-size: 1.1rem;
            line-height: 1.7;
            color: var(--text-medium);
            margin-bottom: 30px;
        }
        
        .product-specs {
            background: var(--bg-light);
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .stock-info {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .stock-available {
            color: var(--success-color);
        }
        
        .stock-low {
            color: var(--warning-color);
        }
        
        .stock-out {
            color: #dc3545;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .quantity-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
        }
        
        .quantity-btn:hover {
            background: var(--primary-dark);
        }
        
        .quantity-input {
            width: 80px;
            text-align: center;
            border: 2px solid var(--border-color);
            margin: 0 10px;
            height: 40px;
            border-radius: 6px;
            font-weight: 600;
        }
        
        .btn-add-cart {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            width: 100%;
            margin-bottom: 15px;
            transition: all 0.3s ease;
        }
        
        .btn-add-cart:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(139, 92, 246, 0.3);
        }
        
        .btn-buy-now {
            background: var(--text-dark);
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 8px;
            width: 100%;
            transition: all 0.3s ease;
        }
        
        .btn-buy-now:hover {
            background: var(--secondary-light);
            transform: translateY(-2px);
        }
        
        .related-products {
            margin-top: 60px;
        }
        
        .related-product-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .related-product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .breadcrumb-custom {
            background: none;
            padding: 0;
            margin-bottom: 30px;
        }
        
        .breadcrumb-custom .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
        }
        
        .breadcrumb-custom .breadcrumb-item a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }
        
        @media (max-width: 768px) {
            .product-info {
                padding-left: 0;
                margin-top: 30px;
            }
            
            .product-title {
                font-size: 1.8rem;
            }
            
            .product-price {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container product-detail-container">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb breadcrumb-custom">
                <li class="breadcrumb-item">
                    <a href="index.php"><i class="fas fa-home me-1"></i>Inicio</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="productos.php">Productos</a>
                </li>
                <?php if ($product['categoria_padre_nombre']): ?>
                    <li class="breadcrumb-item">
                        <a href="productos.php?categoria=<?= $product['parent_id'] ?>">
                            <?= htmlspecialchars($product['categoria_padre_nombre']) ?>
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="productos.php?categoria=<?= $product['categoria_id'] ?>">
                            <?= htmlspecialchars($product['categoria_nombre']) ?>
                        </a>
                    </li>
                <?php else: ?>
                    <li class="breadcrumb-item">
                        <a href="productos.php?categoria=<?= $product['categoria_id'] ?>">
                            <?= htmlspecialchars($product['categoria_nombre']) ?>
                        </a>
                    </li>
                <?php endif; ?>
                <li class="breadcrumb-item active" aria-current="page">
                    <?= htmlspecialchars($product['nombre']) ?>
                </li>
            </ol>
        </nav>

        <!-- Contenido principal del producto -->
        <div class="row">
            <!-- Imagen del producto -->
            <div class="col-lg-6 col-md-6">
                <div class="product-image-container">
                    <!-- Badges de estado -->
                    <div class="product-badges">
                        <?php if ($product['destacado'] ?? false): ?>
                            <span class="badge bg-warning">
                                <i class="fas fa-star me-1"></i>Destacado
                            </span>
                        <?php endif; ?>
                        
                        <?php if ($product['stock'] <= 0): ?>
                            <span class="badge bg-danger">Sin Stock</span>
                        <?php elseif ($product['stock'] <= 5): ?>
                            <span class="badge bg-warning">Últimas Unidades</span>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Imagen principal -->
                    <?php if ($product['imagen'] && file_exists($product['imagen'])): ?>
                        <img src="mostrar-imagen.php?file=<?= urlencode(basename($product['imagen'])) ?>" 
                             alt="<?= htmlspecialchars($product['nombre']) ?>" 
                             class="product-image"
                             onerror="this.src='mostrar-imagen.php?file=placeholder.jpg'">
                    <?php else: ?>
                        <div class="product-image d-flex align-items-center justify-content-center" 
                             style="background: linear-gradient(45deg, #f3f4f6, #e5e7eb);">
                            <i class="fas fa-box" style="font-size: 5rem; color: #9ca3af;"></i>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Información del producto -->
            <div class="col-lg-6 col-md-6">
                <div class="product-info">
                    <!-- Categoría -->
                    <?php if ($product['categoria_completa']): ?>
                        <a href="productos.php?categoria=<?= $product['categoria_id'] ?>" class="product-category">
                            <i class="fas fa-tag me-1"></i><?= htmlspecialchars($product['categoria_completa']) ?>
                        </a>
                    <?php endif; ?>
                    
                    <!-- Título -->
                    <h1 class="product-title"><?= htmlspecialchars($product['nombre']) ?></h1>
                    
                    <!-- Precio -->
                    <div class="product-price">
                        <?php if ($product['precio_oferta'] ?? false): ?>
                            <span class="product-price-old">$<?= number_format($product['precio'], 2) ?></span>
                            $<?= number_format($product['precio_oferta'], 2) ?>
                        <?php else: ?>
                            $<?= number_format($product['precio'], 2) ?>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Estado del stock -->
                    <div class="stock-info">
                        <?php if ($product['stock'] > 5): ?>
                            <div class="stock-available">
                                <i class="fas fa-check-circle me-2"></i>
                                <strong>En Stock</strong> - <?= $product['stock'] ?> unidades disponibles
                            </div>
                        <?php elseif ($product['stock'] > 0): ?>
                            <div class="stock-low">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Últimas unidades</strong> - Solo quedan <?= $product['stock'] ?> disponibles
                            </div>
                        <?php else: ?>
                            <div class="stock-out">
                                <i class="fas fa-times-circle me-2"></i>
                                <strong>Sin Stock</strong> - Producto agotado
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Descripción -->
                    <?php if ($product['descripcion']): ?>
                        <div class="product-description">
                            <?= nl2br(htmlspecialchars($product['descripcion'])) ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Selector de cantidad y botones -->
                    <?php if ($product['stock'] > 0): ?>
                        <div class="quantity-selector">
                            <label for="quantity" class="form-label me-3">
                                <strong>Cantidad:</strong>
                            </label>
                            <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" id="quantity" class="quantity-input" value="1" min="1" max="<?= $product['stock'] ?>">
                            <button type="button" class="quantity-btn" onclick="changeQuantity(1)">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        
                        <!-- Botones de acción -->
                        <button class="btn btn-add-cart" onclick="addToCartDetail()">
                            <i class="fas fa-shopping-cart me-2"></i>Agregar al Carrito
                        </button>
                        
                        <button class="btn btn-buy-now" onclick="buyNow()">
                            <i class="fas fa-bolt me-2"></i>Comprar Ahora
                        </button>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle me-2"></i>
                            Este producto está agotado. Pronto tendremos más stock disponible.
                        </div>
                        
                        <button class="btn btn-secondary w-100" disabled>
                            <i class="fas fa-times me-2"></i>Sin Stock
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Especificaciones del producto -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="product-specs">
                    <h4><i class="fas fa-info-circle me-2"></i>Información del Producto</h4>
                    <div class="row mt-3">
                        <div class="col-md-3">
                            <strong>ID del Producto:</strong><br>
                            <span class="text-muted">#<?= $product['id'] ?></span>
                        </div>
                        <div class="col-md-3">
                            <strong>Categoría:</strong><br>
                            <span class="text-muted"><?= htmlspecialchars($product['categoria_completa']) ?></span>
                        </div>
                        <div class="col-md-3">
                            <strong>Stock Disponible:</strong><br>
                            <span class="text-muted"><?= $product['stock'] ?> unidades</span>
                        </div>
                        <div class="col-md-3">
                            <strong>Estado:</strong><br>
                            <span class="text-muted">
                                <?= $product['stock'] > 0 ? 'Disponible' : 'Agotado' ?>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Productos relacionados -->
        <?php if (!empty($related_products)): ?>
        <div class="related-products">
            <h3><i class="fas fa-th-large me-2"></i>Productos Relacionados</h3>
            <p class="text-muted mb-4">Otros productos que podrían interesarte de la misma categoría</p>
            
            <div class="row">
                <?php foreach ($related_products as $related): ?>
                <div class="col-lg-3 col-md-6 mb-4">
                    <div class="card related-product-card h-100">
                        <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 200px;">
                            <?php if ($related['imagen'] && file_exists($related['imagen'])): ?>
                                <img src="mostrar-imagen.php?file=<?= urlencode(basename($related['imagen'])) ?>" 
                                     alt="<?= htmlspecialchars($related['nombre']) ?>" 
                                     class="img-fluid" 
                                     style="width: 100%; height: 100%; object-fit: cover;"
                                     onerror="this.src='mostrar-imagen.php?file=placeholder.jpg'">
                            <?php else: ?>
                                <i class="fas fa-box" style="font-size: 2rem; color: #9ca3af;"></i>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title">
                                <a href="producto-detalle.php?id=<?= $related['id'] ?>" class="text-decoration-none text-dark">
                                    <?= htmlspecialchars($related['nombre']) ?>
                                </a>
                            </h6>
                            <p class="card-text">
                                <strong>$<?= number_format($related['precio'], 2) ?></strong>
                            </p>
                            <?php if ($related['stock'] > 0): ?>
                                <a href="producto-detalle.php?id=<?= $related['id'] ?>" class="btn btn-outline-primary btn-sm">
                                    Ver Detalle
                                </a>
                            <?php else: ?>
                                <span class="text-muted">Sin stock</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Botón de volver -->
        <div class="text-center mt-5">
            <a href="productos.php" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Volver a Productos
            </a>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/dropdown.js"></script>
    
    <script>
        // Funciones de cantidad
        function changeQuantity(delta) {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value);
            const newValue = currentValue + delta;
            const maxValue = parseInt(quantityInput.max);
            
            if (newValue >= 1 && newValue <= maxValue) {
                quantityInput.value = newValue;
            }
        }
        
        // Agregar al carrito con cantidad
        function addToCartDetail() {
            const quantity = parseInt(document.getElementById('quantity').value);
            const productId = <?= $product_id ?>;
            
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
                    // Mostrar mensaje de éxito más elegante
                    showSuccessMessage(`✅ ${quantity} producto(s) agregado(s) al carrito`);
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
        
        // Comprar ahora
        function buyNow() {
            addToCartDetail();
            setTimeout(() => {
                window.location.href = 'carrito.php';
            }, 500);
        }
        
        // Mostrar mensaje de éxito
        function showSuccessMessage(message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show position-fixed';
            alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; max-width: 300px;';
            alertDiv.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            
            document.body.appendChild(alertDiv);
            
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.remove();
                }
            }, 3000);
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
        
        // Inicializar contador del carrito
        document.addEventListener('DOMContentLoaded', updateCartCounter);
    </script>
</body>
</html>