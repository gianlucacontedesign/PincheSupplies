<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Inicializar base de datos
$database = new Database();
$db = $database->getConnection();

// Obtener filtro de categoría si se proporciona
$categoria_filter = isset($_GET['categoria']) ? (int)$_GET['categoria'] : 0;

// Consultar categorías dinámicamente
$categories_query = "SELECT * FROM categorias ORDER BY nombre ASC";
$categories = $db->query($categories_query)->fetchAll();

// Consultar productos dinámicamente
$products_query = "SELECT p.*, c.nombre as categoria_nombre 
                   FROM productos p 
                   LEFT JOIN categorias c ON p.categoria_id = c.id 
                   WHERE 1=1";

if ($categoria_filter > 0) {
    $products_query .= " AND p.categoria_id = " . $categoria_filter;
}

$products_query .= " ORDER BY p.destacado DESC, p.id DESC";
$products = $db->query($products_query)->fetchAll();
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
            <h1 class="hero-title">Nuestros Productos</h1>
            <p class="hero-subtitle">Descubre nuestra amplia gama de productos de calidad premium diseñados especialmente para ti</p>
        </div>
    </section>

    <!-- Products Section -->
    <section class="container my-5">
        <!-- Filter Buttons -->
        <div class="text-center mb-5">
            <button class="btn btn-pinche mx-2 filter-btn <?= $categoria_filter == 0 ? 'active' : '' ?>" 
                    onclick="window.location.href='productos.php'">Todos</button>
            <?php foreach ($categories as $category): ?>
            <button class="btn btn-outline-pinche mx-2 filter-btn <?= $categoria_filter == $category['id'] ? 'active' : '' ?>" 
                    onclick="window.location.href='productos.php?categoria=<?= $category['id'] ?>'">
                <?= htmlspecialchars($category['nombre']) ?>
            </button>
            <?php endforeach; ?>
        </div>

        <!-- Products Grid -->
        <div class="row" id="products-grid">
            <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5">
                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No hay productos disponibles</h5>
                <p class="text-muted">Los productos aparecerán aquí cuando sean agregados desde el panel de administración.</p>
            </div>
            <?php else: ?>
                <?php foreach ($products as $product): ?>
                <div class="col-lg-4 col-md-6 mb-4 product-item" data-category="categoria<?= $product['categoria_id'] ?>">
                    <div class="card product-card h-100">
                        <div class="card-img-top product-image d-flex align-items-center justify-content-center" style="height: 250px;">
                            <?php if ($product['destacado']): ?>
                                <span class="badge bg-warning position-absolute top-0 end-0 m-2">
                                    <i class="fas fa-star me-1"></i>Destacado
                                </span>
                            <?php endif; ?>
                            
                            <?php if ($product['stock'] <= 0): ?>
                                <span class="badge bg-danger position-absolute top-0 start-0 m-2">Sin Stock</span>
                            <?php elseif ($product['stock'] <= 5): ?>
                                <span class="badge bg-warning position-absolute top-0 start-0 m-2">Últimas Unidades</span>
                            <?php endif; ?>
                            
                            <?php if ($product['imagen'] && file_exists($product['imagen'])): ?>
                                <img src="<?= htmlspecialchars($product['imagen']) ?>" 
                                     alt="<?= htmlspecialchars($product['nombre']) ?>" 
                                     class="img-fluid" 
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                <div class="d-flex align-items-center justify-content-center h-100 w-100" 
                                     style="background: linear-gradient(45deg, #f3f4f6, #e5e7eb);">
                                    <i class="fas fa-box" style="font-size: 3rem; color: #9ca3af;"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($product['nombre']) ?></h5>
                            <p class="card-text">
                                <?= htmlspecialchars(substr($product['descripcion'] ?? 'Producto de calidad premium', 0, 100)) ?>
                                <?= strlen($product['descripcion'] ?? '') > 100 ? '...' : '' ?>
                            </p>
                            
                            <?php if ($product['categoria_nombre']): ?>
                            <small class="text-muted">
                                <i class="fas fa-tag me-1"></i><?= htmlspecialchars($product['categoria_nombre']) ?>
                            </small>
                            <?php endif; ?>
                            
                            <div class="price-section mb-3 mt-2">
                                <span class="price">$<?= number_format($product['precio'], 2) ?></span>
                                <?php if ($product['stock'] > 0): ?>
                                    <small class="text-success ms-2">
                                        <i class="fas fa-check-circle"></i> <?= $product['stock'] ?> disponibles
                                    </small>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($product['stock'] > 0): ?>
                                <button class="btn btn-pinche w-100" onclick="addToCart(<?= $product['id'] ?>)">
                                    <i class="fas fa-shopping-cart me-2"></i>Agregar al Carrito
                                </button>
                            <?php else: ?>
                                <button class="btn btn-secondary w-100" disabled>
                                    <i class="fas fa-times me-2"></i>Sin Stock
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
            <!-- Producto 1 -->
            <div class="col-lg-4 col-md-6 mb-4 product-item" data-category="categoria1">
                <div class="card product-card h-100">
                    <div class="card-img-top product-image d-flex align-items-center justify-content-center" style="height: 250px; background: linear-gradient(45deg, #f3f4f6, #e5e7eb);">
                        <span class="badge bg-success position-absolute top-0 end-0 m-2">Nuevo</span>
                        <i class="fas fa-mobile-alt" style="font-size: 3rem; color: #9ca3af;"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Máquina Premium 1</h5>
                        <p class="card-text">Máquina profesional con características principales y beneficios únicos para tatuadores exigentes.</p>
                        <div class="price-section mb-3">
                            <span class="price">$299.99</span>
                        </div>
                        <button class="btn btn-pinche w-100" onclick="addToCart(1)">Agregar al Carrito</button>
                    </div>
                </div>
            </div>

            <!-- Producto 2 -->
            <div class="col-lg-4 col-md-6 mb-4 product-item" data-category="categoria2">
                <div class="card product-card h-100">
                    <div class="card-img-top product-image d-flex align-items-center justify-content-center" style="height: 250px; background: linear-gradient(45deg, #f3f4f6, #e5e7eb);">
                        <span class="badge bg-danger position-absolute top-0 end-0 m-2">Oferta</span>
                        <i class="fas fa-fill-drip" style="font-size: 3rem; color: #9ca3af;"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Tinta Destacada 2</h5>
                        <p class="card-text">Tinta de alta calidad con tecnología avanzada para mejorar tu experiencia de tatuaje.</p>
                        <div class="price-section mb-3">
                            <span class="price">$59.99</span>
                        </div>
                        <button class="btn btn-pinche w-100" onclick="addToCart(2)">Agregar al Carrito</button>
                    </div>
                </div>
            </div>

            <!-- Producto 3 -->
            <div class="col-lg-4 col-md-6 mb-4 product-item" data-category="categoria3">
                <div class="card product-card h-100">
                    <div class="card-img-top product-image d-flex align-items-center justify-content-center" style="height: 250px; background: linear-gradient(45deg, #f3f4f6, #e5e7eb);">
                        <i class="fas fa-syringe" style="font-size: 3rem; color: #9ca3af;"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Agujas Profesionales</h5>
                        <p class="card-text">Agujas de precisión superior para usuarios exigentes que buscan resultados perfectos.</p>
                        <div class="price-section mb-3">
                            <span class="price">$19.99</span>
                        </div>
                        <button class="btn btn-pinche w-100" onclick="addToCart(3)">Agregar al Carrito</button>
                    </div>
                </div>
            </div>

            <!-- Producto 4 -->
            <div class="col-lg-4 col-md-6 mb-4 product-item" data-category="categoria1">
                <div class="card product-card h-100">
                    <div class="card-img-top product-image d-flex align-items-center justify-content-center" style="height: 250px; background: linear-gradient(45deg, #f3f4f6, #e5e7eb);">
                        <span class="badge bg-warning position-absolute top-0 end-0 m-2">Popular</span>
                        <i class="fas fa-cog" style="font-size: 3rem; color: #9ca3af;"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Equipo Innovador 4</h5>
                        <p class="card-text">Calidad superior con garantía extendida y soporte técnico especializado.</p>
                        <div class="price-section mb-3">
                            <span class="price">$149.99</span>
                        </div>
                        <button class="btn btn-pinche w-100" onclick="addToCart(4)">Agregar al Carrito</button>
                    </div>
                </div>
            </div>

            <!-- Producto 5 -->
            <div class="col-lg-4 col-md-6 mb-4 product-item" data-category="categoria2">
                <div class="card product-card h-100">
                    <div class="card-img-top product-image d-flex align-items-center justify-content-center" style="height: 250px; background: linear-gradient(45deg, #f3f4f6, #e5e7eb);">
                        <i class="fas fa-palette" style="font-size: 3rem; color: #9ca3af;"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Set de Tintas Profesional</h5>
                        <p class="card-text">Set completo con todas las tintas que necesitas para resultados excepcionales.</p>
                        <div class="price-section mb-3">
                            <span class="price">$199.99</span>
                        </div>
                        <button class="btn btn-pinche w-100" onclick="addToCart(5)">Agregar al Carrito</button>
                    </div>
                </div>
            </div>

            <!-- Producto 6 -->
            <div class="col-lg-4 col-md-6 mb-4 product-item" data-category="categoria3">
                <div class="card product-card h-100">
                    <div class="card-img-top product-image d-flex align-items-center justify-content-center" style="height: 250px; background: linear-gradient(45deg, #f3f4f6, #e5e7eb);">
                        <span class="badge bg-danger position-absolute top-0 end-0 m-2">-30%</span>
                        <i class="fas fa-toolbox" style="font-size: 3rem; color: #9ca3af;"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Kit Completo Profesional</h5>
                        <p class="card-text">Solución integral con todas las herramientas que necesitas en un solo kit.</p>
                        <div class="price-section mb-3">
                            <span class="price">$449.99</span>
                        </div>
                        <button class="btn btn-pinche w-100" onclick="addToCart(6)">Agregar al Carrito</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <nav aria-label="Paginación de productos" class="mt-5">
            <ul class="pagination justify-content-center">
                <li class="page-item active">
                    <a class="page-link" href="#">1</a>
                </li>
                <li class="page-item">
                    <a class="page-link" href="#">2</a>
                </li>
                <li class="page-item">
                    <a class="page-link" href="#">3</a>
                </li>
                <li class="page-item">
                    <a class="page-link" href="#">Siguiente</a>
                </li>
            </ul>
        </nav>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <!-- Newsletter -->
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="footer-newsletter">
                        <h3 class="footer-title text-center">Compartinos tu mail para recibir todas las novedades</h3>
                        <form class="newsletter-form">
                            <input type="email" placeholder="Correo electrónico" required>
                            <button type="submit" class="btn btn-pinche">Suscribirse</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Contact Info -->
                <div class="col-md-4 footer-section">
                    <h4 class="footer-title">Contactanos</h4>
                    <div class="footer-contact">
                        <p><strong><i class="fab fa-whatsapp"></i> WhatsApp:</strong><br>
                        11 6000-7903</p>
                        <p><strong><i class="fas fa-envelope"></i> Email:</strong><br>
                        info@pinchesupplies.com</p>
                        <p><strong><i class="fas fa-clock"></i> Horarios:</strong><br>
                        Lunes a Viernes de 09 a 18hs<br>
                        Sábados de 09 a 13hs</p>
                    </div>
                </div>

                <!-- Customer Service -->
                <div class="col-md-4 footer-section">
                    <h4 class="footer-title">Atención al cliente</h4>
                    <ul class="footer-links">
                        <li><a href="sobre-nosotros.php">Acerca de nosotros</a></li>
                        <li><a href="contacto.php">Contacto</a></li>
                        <li><a href="#faq">Preguntas frecuentes</a></li>
                        <li><a href="productos.php">Todos nuestros productos</a></li>
                        <li><a href="servicios.php">Servicios</a></li>
                    </ul>
                </div>

                <!-- Social Media -->
                <div class="col-md-4 footer-section">
                    <h4 class="footer-title">Seguinos</h4>
                    <div class="social-links">
                        <a href="#" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" title="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" title="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="#" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                    <div class="footer-contact mt-3">
                        <p><strong>PINCHE SUPPLIES</strong></p>
                        <p>Insumos profesionales para tatuajes. Distribuidores oficiales de las mejores marcas internacionales.</p>
                        <p>Buenos Aires, Argentina</p>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2025, Pinche Supplies. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/dropdown.js"></script>
    <script>
        // Filtros de productos
        document.addEventListener('DOMContentLoaded', function() {
            const filterBtns = document.querySelectorAll('.filter-btn');
            const productItems = document.querySelectorAll('.product-item');

            filterBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Remover active de todos los botones
                    filterBtns.forEach(b => {
                        b.classList.remove('btn-pinche');
                        b.classList.add('btn-outline-pinche');
                    });
                    
                    // Agregar active al botón clickeado
                    btn.classList.remove('btn-outline-pinche');
                    btn.classList.add('btn-pinche');

                    const filter = btn.getAttribute('data-filter');

                    productItems.forEach(item => {
                        if (filter === 'all') {
                            item.style.display = 'block';
                        } else {
                            if (item.getAttribute('data-category') === filter) {
                                item.style.display = 'block';
                            } else {
                                item.style.display = 'none';
                            }
                        }
                    });
                });
            });
        });

        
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