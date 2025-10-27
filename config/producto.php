<?php
session_start();
include_once 'config/database.php';
include_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();

// Obtener ID del producto
$producto_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($producto_id <= 0) {
    header('Location: productos.php');
    exit();
}

// Obtener producto
$query = "SELECT p.*, c.nombre as categoria_nombre 
          FROM productos p 
          LEFT JOIN categorias c ON p.categoria_id = c.id 
          WHERE p.id = ? AND p.activo = 1";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $producto_id);
$stmt->execute();
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    header('Location: productos.php');
    exit();
}

// Obtener productos relacionados (misma categoría)
$related_query = "SELECT * FROM productos 
                  WHERE categoria_id = ? AND id != ? AND activo = 1 
                  ORDER BY destacado DESC, RAND() 
                  LIMIT 4";
$related_stmt = $db->prepare($related_query);
$related_stmt->bindParam(1, $producto['categoria_id']);
$related_stmt->bindParam(2, $producto_id);
$related_stmt->execute();
$productos_relacionados = $related_stmt->fetchAll(PDO::FETCH_ASSOC);

// Contador del carrito
$items_carrito = getCartItemCount();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($producto['nombre']); ?> - Pinche Supplies</title>
    <meta name="description" content="<?php echo htmlspecialchars($producto['descripcion_corta'] ?? substr($producto['descripcion'], 0, 150)); ?>">
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="css/main-rosamonkey.css" rel="stylesheet">
    
    <style>
        .product-page {
            padding: 150px 0 80px;
        }
        
        .product-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .product-main {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            margin-bottom: 80px;
        }
        
        .product-gallery {
            position: sticky;
            top: 180px;
            height: fit-content;
        }
        
        .main-image {
            width: 100%;
            height: 400px;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 20px;
            border: 1px solid var(--border-color);
        }
        
        .main-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }
        
        .main-image:hover img {
            transform: scale(1.05);
        }
        
        .product-details h1 {
            font-size: 32px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 10px;
            line-height: 1.2;
        }
        
        .product-meta {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .product-sku, .product-brand {
            font-size: 14px;
            color: var(--text-light);
        }
        
        .product-price {
            margin-bottom: 25px;
        }
        
        .price-current, .price-offer {
            font-size: 36px;
            font-weight: 700;
            color: var(--secondary-color);
        }
        
        .price-original {
            font-size: 24px;
            color: var(--text-light);
            text-decoration: line-through;
            margin-right: 15px;
        }
        
        .savings {
            display: inline-block;
            background: var(--secondary-color);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            margin-left: 15px;
        }
        
        .product-description {
            line-height: 1.7;
            color: var(--text-dark);
            margin-bottom: 30px;
        }
        
        .product-specs {
            background: var(--light-bg);
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        
        .product-specs h3 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-dark);
        }
        
        .specs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .spec-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid var(--border-color);
        }
        
        .spec-label {
            font-weight: 500;
            color: var(--text-light);
        }
        
        .spec-value {
            font-weight: 600;
            color: var(--text-dark);
        }
        
        .purchase-section {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            position: sticky;
            top: 200px;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .quantity-label {
            font-weight: 500;
            color: var(--text-dark);
        }
        
        .quantity-control {
            display: flex;
            align-items: center;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            overflow: hidden;
        }
        
        .quantity-btn {
            background: none;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            font-size: 16px;
            transition: var(--transition);
        }
        
        .quantity-btn:hover {
            background: var(--light-bg);
        }
        
        .quantity-input {
            border: none;
            text-align: center;
            width: 60px;
            padding: 10px 5px;
            font-size: 16px;
            font-weight: 500;
        }
        
        .add-to-cart-section {
            margin-bottom: 25px;
        }
        
        .add-to-cart-btn {
            width: 100%;
            padding: 15px;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
        }
        
        .product-actions {
            display: flex;
            gap: 10px;
        }
        
        .product-actions .btn {
            flex: 1;
            text-align: center;
            padding: 12px;
        }
        
        .shipping-info {
            background: #e8f6f3;
            border: 1px solid #26a69a;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .shipping-info h4 {
            color: #26a69a;
            font-size: 16px;
            margin-bottom: 8px;
            font-weight: 600;
        }
        
        .shipping-info p {
            color: #004d40;
            font-size: 14px;
            margin: 0;
        }
        
        .breadcrumb {
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .breadcrumb a {
            color: var(--text-light);
            text-decoration: none;
        }
        
        .breadcrumb a:hover {
            color: var(--primary-color);
        }
        
        .breadcrumb span {
            color: var(--text-dark);
            font-weight: 500;
        }
        
        .related-products {
            margin-top: 80px;
        }
        
        @media (max-width: 768px) {
            .product-main {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .product-gallery {
                position: static;
            }
            
            .purchase-section {
                position: static;
            }
            
            .product-details h1 {
                font-size: 24px;
            }
            
            .price-current, .price-offer {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main class="product-page">
        <div class="product-container">
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="index.php">Inicio</a> / 
                <a href="productos.php">Productos</a> / 
                <?php if ($producto['categoria_nombre']): ?>
                <a href="productos.php?categoria=<?php echo $producto['categoria_id']; ?>"><?php echo htmlspecialchars($producto['categoria_nombre']); ?></a> / 
                <?php endif; ?>
                <span><?php echo htmlspecialchars($producto['nombre']); ?></span>
            </div>

            <div class="product-main">
                <!-- Galería de imágenes -->
                <div class="product-gallery">
                    <div class="main-image">
                        <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" 
                             alt="<?php echo htmlspecialchars($producto['nombre']); ?>" 
                             id="mainImage">
                    </div>
                </div>

                <!-- Detalles del producto -->
                <div class="product-details">
                    <h1><?php echo htmlspecialchars($producto['nombre']); ?></h1>
                    
                    <div class="product-meta">
                        <?php if ($producto['sku']): ?>
                        <div class="product-sku">
                            <strong>SKU:</strong> <?php echo htmlspecialchars($producto['sku']); ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($producto['marca']): ?>
                        <div class="product-brand">
                            <strong>Marca:</strong> <?php echo htmlspecialchars($producto['marca']); ?>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($producto['categoria_nombre']): ?>
                        <div class="product-category"><?php echo htmlspecialchars($producto['categoria_nombre']); ?></div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="product-price">
                        <?php if ($producto['en_oferta']): ?>
                        <span class="price-original">$<?php echo number_format($producto['precio'], 2); ?></span>
                        <span class="price-offer">$<?php echo number_format($producto['precio_oferta'], 2); ?></span>
                        <span class="savings">Ahorrás <?php echo $producto['descuento']; ?>%</span>
                        <?php else: ?>
                        <span class="price-current">$<?php echo number_format($producto['precio'], 2); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="product-description">
                        <?php echo nl2br(htmlspecialchars($producto['descripcion'])); ?>
                    </div>
                    
                    <!-- Especificaciones -->
                    <?php if ($producto['marca'] || $producto['modelo'] || $producto['peso'] || $producto['dimensiones'] || $producto['garantia']): ?>
                    <div class="product-specs">
                        <h3><i class="fas fa-info-circle"></i> Especificaciones</h3>
                        <div class="specs-grid">
                            <?php if ($producto['marca']): ?>
                            <div class="spec-item">
                                <span class="spec-label">Marca:</span>
                                <span class="spec-value"><?php echo htmlspecialchars($producto['marca']); ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($producto['modelo']): ?>
                            <div class="spec-item">
                                <span class="spec-label">Modelo:</span>
                                <span class="spec-value"><?php echo htmlspecialchars($producto['modelo']); ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($producto['peso']): ?>
                            <div class="spec-item">
                                <span class="spec-label">Peso:</span>
                                <span class="spec-value"><?php echo $producto['peso']; ?>kg</span>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($producto['dimensiones']): ?>
                            <div class="spec-item">
                                <span class="spec-label">Dimensiones:</span>
                                <span class="spec-value"><?php echo htmlspecialchars($producto['dimensiones']); ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <div class="spec-item">
                                <span class="spec-label">Garantía:</span>
                                <span class="spec-value"><?php echo $producto['garantia']; ?> meses</span>
                            </div>
                            
                            <div class="spec-item">
                                <span class="spec-label">Stock:</span>
                                <span class="spec-value">
                                    <?php if ($producto['stock'] > 10): ?>
                                        <span style="color: #27ae60;">Disponible</span>
                                    <?php elseif ($producto['stock'] > 0): ?>
                                        <span style="color: #f39c12;">Últimas <?php echo $producto['stock']; ?> unidades</span>
                                    <?php else: ?>
                                        <span style="color: #e74c3c;">Sin stock</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Sección de compra -->
                    <div class="purchase-section">
                        <?php if ($producto['stock'] > 0): ?>
                        <div class="shipping-info">
                            <h4><i class="fas fa-shipping-fast"></i> Envío</h4>
                            <p>Envío gratis en compras superiores a $50.000</p>
                            <p>Entrega en CABA/GBA en el día</p>
                        </div>
                        
                        <div class="quantity-selector">
                            <span class="quantity-label">Cantidad:</span>
                            <div class="quantity-control">
                                <button class="quantity-btn" onclick="changeQuantity(-1)">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" id="quantity" class="quantity-input" value="1" min="1" max="<?php echo $producto['stock']; ?>">
                                <button class="quantity-btn" onclick="changeQuantity(1)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="add-to-cart-section">
                            <button class="btn btn-primary add-to-cart-btn add-to-cart" data-id="<?php echo $producto['id']; ?>">
                                <i class="fas fa-cart-plus"></i> Agregar al Carrito
                            </button>
                            
                            <div class="product-actions">
                                <a href="https://wa.me/5411400050000?text=Hola! Me interesa el producto: <?php echo urlencode($producto['nombre']); ?>" 
                                   class="btn btn-secondary" target="_blank">
                                    <i class="fab fa-whatsapp"></i> Consultar
                                </a>
                                <button class="btn btn-outline" onclick="shareProduct()">
                                    <i class="fas fa-share"></i> Compartir
                                </button>
                            </div>
                        </div>
                        <?php else: ?>
                        <div class="out-of-stock">
                            <h3 style="color: #e74c3c; text-align: center;">Producto sin stock</h3>
                            <p style="text-align: center; margin-bottom: 20px;">Actualmente no tenemos unidades disponibles</p>
                            <a href="https://wa.me/5411400050000?text=Hola! Quiero consultar disponibilidad del producto: <?php echo urlencode($producto['nombre']); ?>" 
                               class="btn btn-primary" style="width: 100%; text-align: center;" target="_blank">
                                <i class="fab fa-whatsapp"></i> Consultar Disponibilidad
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Productos relacionados -->
            <?php if (count($productos_relacionados) > 0): ?>
            <div class="related-products">
                <div class="section-header">
                    <h2>Productos Relacionados</h2>
                    <p>Otros productos que te pueden interesar</p>
                </div>
                
                <div class="products-grid">
                    <?php foreach ($productos_relacionados as $relacionado): ?>
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?php echo htmlspecialchars($relacionado['imagen']); ?>" 
                                 alt="<?php echo htmlspecialchars($relacionado['nombre']); ?>">
                            <?php if ($relacionado['en_oferta']): ?>
                            <span class="offer-badge">-<?php echo $relacionado['descuento']; ?>%</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="product-info">
                            <h3><?php echo htmlspecialchars($relacionado['nombre']); ?></h3>
                            
                            <div class="product-price">
                                <?php if ($relacionado['en_oferta']): ?>
                                <span class="price-original">$<?php echo number_format($relacionado['precio'], 2); ?></span>
                                <span class="price-offer">$<?php echo number_format($relacionado['precio_oferta'], 2); ?></span>
                                <?php else: ?>
                                <span class="price-current">$<?php echo number_format($relacionado['precio'], 2); ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="product-actions">
                                <button class="btn btn-primary add-to-cart" data-id="<?php echo $relacionado['id']; ?>">
                                    <i class="fas fa-cart-plus"></i> Agregar
                                </button>
                                <a href="producto.php?id=<?php echo $relacionado['id']; ?>" class="btn btn-secondary">
                                    <i class="fas fa-eye"></i> Ver
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <script src="js/dropdown.js"></script>
    <script src="js/main.js"></script>
    <script src="js/cart.js"></script>
    <script>
        function changeQuantity(delta) {
            const quantityInput = document.getElementById('quantity');
            let currentValue = parseInt(quantityInput.value);
            let newValue = currentValue + delta;
            
            if (newValue >= 1 && newValue <= parseInt(quantityInput.max)) {
                quantityInput.value = newValue;
            }
        }
        
        function shareProduct() {
            if (navigator.share) {
                navigator.share({
                    title: '<?php echo addslashes($producto['nombre']); ?>',
                    text: '<?php echo addslashes($producto['descripcion_corta'] ?? substr($producto['descripcion'], 0, 100)); ?>',
                    url: window.location.href
                });
            } else {
                // Fallback para navegadores que no soportan Web Share API
                const url = encodeURIComponent(window.location.href);
                const text = encodeURIComponent('<?php echo addslashes($producto['nombre']); ?>');
                const shareUrl = `https://api.whatsapp.com/send?text=${text} ${url}`;
                window.open(shareUrl, '_blank');
            }
        }
        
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

        // Modificar el evento de agregar al carrito para incluir cantidad
        document.querySelector('.add-to-cart-btn').addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.id;
            const quantity = parseInt(document.getElementById('quantity').value) || 1;
            addToCart(productId, quantity);
        });
        
        // Inicializar contador del carrito al cargar la página
        document.addEventListener('DOMContentLoaded', updateCartCounter);
    </script>
</body>
</html>