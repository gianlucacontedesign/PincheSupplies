<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Inicializar base de datos
$database = new Database();
$db = $database->getConnection();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinche Supplies - Insumos Profesionales para Tatuajes</title>
    <meta name="description" content="Insumos profesionales para tatuajes. Máquinas, tintas, agujas, cartuchos y todo lo que necesitas para tu estudio.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Main Carousel Section -->
    <section class="main-carousel">
        <div id="promoCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#promoCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#promoCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#promoCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="carousel-slide" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h2 class="slide-title">PRIMAVERA COLOR KURO SUMI</h2>
                                    <p class="slide-subtitle">Tintas premium con la calidad que buscas</p>
                                    <a href="productos.php?categoria=2" class="btn btn-light btn-lg">Ver Tintas</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="carousel-slide" style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h2 class="slide-title">TU PRIMERA PEN INALÁMBRICA</h2>
                                    <p class="slide-subtitle">Tecnología BRONC de vanguardia</p>
                                    <a href="productos.php?categoria=1" class="btn btn-pinche btn-lg">Ver Equipos</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="carousel-slide" style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);">
                        <div class="container">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h2 class="slide-title">EQUIPÁ TU ESTUDIO</h2>
                                    <p class="slide-subtitle">Todo lo que necesitas para profesionales</p>
                                    <a href="productos.php" class="btn btn-light btn-lg">Ver Productos</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#promoCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#promoCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </section>



    <!-- Featured Categories Grid -->
    <section class="categories-grid-section">
        <div class="container">
            <div class="categories-grid">
                <a href="productos.php?categoria=1" class="category-block">
                    <div class="category-image-bg" style="background: linear-gradient(45deg, var(--primary-color), var(--primary-dark));">
                        <i class="fas fa-microchip"></i>
                    </div>
                    <div class="category-overlay">
                        <h3>PEN INALÁMBRICAS</h3>
                    </div>
                </a>
                
                <a href="productos.php?categoria=7" class="category-block">
                    <div class="category-image-bg" style="background: linear-gradient(45deg, #1a1a1a, #2d2d2d);">
                        <i class="fas fa-fire"></i>
                    </div>
                    <div class="category-overlay">
                        <h3>TERMO COPIADORAS</h3>
                    </div>
                </a>
                
                <a href="productos.php?categoria=4" class="category-block">
                    <div class="category-image-bg" style="background: linear-gradient(45deg, var(--accent-color), var(--primary-color));">
                        <i class="fas fa-syringe"></i>
                    </div>
                    <div class="category-overlay">
                        <h3>CARTUCHOS</h3>
                    </div>
                </a>
                
                <a href="productos.php?categoria=2" class="category-block">
                    <div class="category-image-bg" style="background: linear-gradient(45deg, #333, #555);">
                        <i class="fas fa-palette"></i>
                    </div>
                    <div class="category-overlay">
                        <h3>TINTAS</h3>
                    </div>
                </a>
                
                <a href="productos.php?categoria=8" class="category-block">
                    <div class="category-image-bg" style="background: linear-gradient(45deg, #654321, #8B4513);">
                        <i class="fas fa-hat-cowboy"></i>
                    </div>
                    <div class="category-overlay">
                        <h3>OLD SCHOOL</h3>
                    </div>
                </a>
                
                <a href="productos.php" class="category-block">
                    <div class="category-image-bg" style="background: linear-gradient(45deg, var(--primary-dark), var(--primary-color));">
                        <i class="fas fa-tools"></i>
                    </div>
                    <div class="category-overlay">
                        <h3>ARMA TU MESA</h3>
                    </div>
                </a>
                
                <a href="productos.php?categoria=9" class="category-block">
                    <div class="category-image-bg" style="background: linear-gradient(45deg, #FF6B35, #FF8E35);">
                        <i class="fas fa-battery-full"></i>
                    </div>
                    <div class="category-overlay">
                        <h3>FUENTES INALÁMBRICAS</h3>
                    </div>
                </a>
                
                <a href="productos.php?categoria=10" class="category-block">
                    <div class="category-image-bg" style="background: linear-gradient(45deg, #6A5ACD, #836FFF);">
                        <i class="fas fa-sliders-h"></i>
                    </div>
                    <div class="category-overlay">
                        <h3>STROKE REGULABLE</h3>
                    </div>
                </a>
                
                <a href="productos.php?categoria=11" class="category-block">
                    <div class="category-image-bg" style="background: linear-gradient(45deg, #FF1493, #FF69B4);">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="category-overlay">
                        <h3>PMU & SMP SUPPLIES</h3>
                    </div>
                </a>
                
                <a href="productos.php?categoria=3" class="category-block">
                    <div class="category-image-bg" style="background: linear-gradient(45deg, #32CD32, #228B22);">
                        <i class="fas fa-needle"></i>
                    </div>
                    <div class="category-overlay">
                        <h3>AGUJAS</h3>
                    </div>
                </a>
            </div>
        </div>
    </section>






    <!-- Featured Products -->
    <section class="section-padding" id="destacados">
        <div class="container">
            <h2 class="section-title">Novedades y Destacados</h2>
            <p class="section-subtitle">Los productos más populares elegidos por profesionales</p>
            
            <div class="row" id="featured-products">
                <!-- Los productos se cargarán aquí via AJAX -->
                <div class="col-12 text-center">
                    <div class="spinner-border text-pinche" role="status">
                        <span class="visually-hidden">Cargando productos...</span>
                    </div>
                    <p class="mt-2">Cargando productos destacados...</p>
                </div>
            </div>
            
            <div class="text-center mt-5">
                <a href="productos.php" class="btn btn-pinche btn-lg">
                    <i class="fas fa-eye"></i> Ver Todos los Productos
                </a>
            </div>
        </div>
    </section>

    <!-- Brands Section -->
    <section class="section-padding bg-section" id="marcas">
        <div class="container">
            <h2 class="section-title">Distribuidores Oficiales</h2>
            <p class="section-subtitle">Representantes exclusivos de las mejores marcas internacionales</p>
            
            <div class="row text-center">
                <div class="col-md-3 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <h4 class="feature-title">Cheyenne</h4>
                        <p class="feature-description">Máquinas y cartuchos premium</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-gem"></i>
                        </div>
                        <h4 class="feature-title">Eternal Ink</h4>
                        <p class="feature-description">Tintas de máxima calidad</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h4 class="feature-title">World Famous</h4>
                        <p class="feature-description">Pigmentos profesionales</p>
                    </div>
                </div>
                <div class="col-md-3 mb-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-crown"></i>
                        </div>
                        <h4 class="feature-title">Bishop</h4>
                        <p class="feature-description">Equipos de vanguardia</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-padding" style="background: var(--bg-dark); color: white;">
        <div class="container text-center">
            <h2 class="hero-title" style="font-size: 2.5rem;">¡Lleva tu arte al siguiente nivel!</h2>
            <p class="hero-subtitle" style="margin-bottom: 2rem;">
                Únete a miles de tatuadores que confían en nuestros productos. 
                Calidad garantizada, servicio profesional.
            </p>
            <div class="hero-buttons">
                <a href="productos.php" class="btn btn-pinche btn-lg">
                    <i class="fas fa-shopping-cart"></i> Comprar Ahora
                </a>
                <a href="#contacto" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-phone"></i> Contactar
                </a>
            </div>
        </div>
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
                        <li><a href="#nosotros">Acerca de nosotros</a></li>
                        <li><a href="#contacto">Contacto</a></li>
                        <li><a href="#faq">Preguntas frecuentes</a></li>
                        <li><a href="productos.php">Todos nuestros productos</a></li>
                        <li><a href="admin/">Panel de administración</a></li>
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
    <script src="js/cart.js"></script>
    <script src="js/dropdown.js"></script>
    <script>
    // Cargar productos destacados
    document.addEventListener('DOMContentLoaded', function() {
        fetch('api/featured-products.php')
            .then(response => response.json())
            .then(data => {
                const container = document.getElementById('featured-products');
                if (data.length > 0) {
                    container.innerHTML = data.map(product => `
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="product-card">
                                <div class="product-image">
                                    <img src="${product.image_url || 'images/default-product.svg'}" 
                                         alt="${product.name}">
                                    <div class="product-overlay">
                                        <button class="btn btn-pinche" onclick="addToCart(${product.id})">
                                            <i class="fas fa-cart-plus"></i> Agregar al carrito
                                        </button>
                                    </div>
                                </div>
                                <div class="product-info">
                                    <div class="product-category">${product.category_name || 'Insumos'}</div>
                                    <h5 class="product-title">${product.name}</h5>
                                    <div class="product-price">
                                        <span class="price-current">$${parseFloat(product.price).toFixed(2)}</span>
                                        ${product.featured ? '<span class="price-badge">Destacado</span>' : ''}
                                    </div>
                                    <div class="product-actions">
                                        <button class="btn btn-pinche" onclick="addToCart(${product.id})">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                        <a href="producto.php?id=${product.id}" class="btn btn-outline-pinche">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `).join('');
                } else {
                    container.innerHTML = `
                        <div class="col-12 text-center">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> 
                                No hay productos destacados aún. 
                                <a href="admin/" class="alert-link">Agrega productos desde el panel admin</a>
                            </div>
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('featured-products').innerHTML = `
                    <div class="col-12 text-center">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> 
                            Error cargando productos. 
                            <a href="admin/install-docker.php" class="alert-link">Instala la base de datos</a>
                        </div>
                    </div>
                `;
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
                // Opcional: actualizar contador del carrito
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