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
    <title>Sobre Nosotros - Pinche Supplies</title>
    <meta name="description" content="Conoce más sobre Pinche Supplies, nuestra historia, valores y el equipo apasionado que hace esto posible.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main-rosamonkey.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="hero-title">Nuestra Historia</h1>
            <p class="hero-subtitle">Conoce más sobre nuestra empresa, nuestros valores y el equipo apasionado que hace esto posible</p>
        </div>
    </section>

    <!-- About Content -->
    <section class="container my-5">
        <!-- Nuestra Misión -->
        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <h2 class="display-5 fw-bold text-dark mb-4">Nuestra Misión</h2>
                <p class="fs-5 text-muted lh-lg mb-3">
                    Nos dedicamos a brindar los mejores insumos profesionales para tatuajes, ofreciendo productos de calidad superior que transforman la experiencia de los artistas del tatuaje.
                </p>
                <p class="fs-5 text-muted lh-lg">
                    Desde nuestros inicios, hemos trabajado incansablemente para establecer nuevos estándares en la industria, siendo distribuidores oficiales de las mejores marcas internacionales.
                </p>
            </div>
            <div class="col-md-6">
                <div class="about-image-placeholder bg-light rounded-3 d-flex align-items-center justify-content-center" style="height: 400px; background: linear-gradient(45deg, #f3f4f6, #e5e7eb);">
                    <i class="fas fa-bullseye" style="font-size: 5rem; color: #9ca3af;"></i>
                </div>
            </div>
        </div>

        <!-- Nuestra Visión -->
        <div class="row align-items-center mb-5">
            <div class="col-md-6 order-md-2">
                <h2 class="display-5 fw-bold text-dark mb-4">Nuestra Visión</h2>
                <p class="fs-5 text-muted lh-lg mb-3">
                    Aspiramos a ser la referencia principal en Argentina para insumos de tatuaje, estableciendo nuevos paradigmas de calidad y servicio en la industria.
                </p>
                <p class="fs-5 text-muted lh-lg">
                    Trabajamos cada día para construir relaciones duraderas con nuestros clientes, basadas en la confianza, la transparencia y la entrega de valor real en cada compra.
                </p>
            </div>
            <div class="col-md-6 order-md-1">
                <div class="about-image-placeholder bg-light rounded-3 d-flex align-items-center justify-content-center" style="height: 400px; background: linear-gradient(45deg, #f3f4f6, #e5e7eb);">
                    <i class="fas fa-rocket" style="font-size: 5rem; color: #9ca3af;"></i>
                </div>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="bg-light rounded-3 p-5 my-5">
            <div class="row text-center">
                <div class="col-lg-3 col-md-6 mb-4">
                    <h3 class="display-4 fw-bold text-danger">500+</h3>
                    <p class="fs-5 text-muted fw-semibold">Clientes Satisfechos</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h3 class="display-4 fw-bold text-danger">5</h3>
                    <p class="fs-5 text-muted fw-semibold">Años de Experiencia</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h3 class="display-4 fw-bold text-danger">100%</h3>
                    <p class="fs-5 text-muted fw-semibold">Productos Originales</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h3 class="display-4 fw-bold text-danger">24/7</h3>
                    <p class="fs-5 text-muted fw-semibold">Soporte al Cliente</p>
                </div>
            </div>
        </div>

        <!-- Nuestros Valores -->
        <div class="bg-danger text-white rounded-3 p-5 my-5">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Nuestros Valores</h2>
                <p class="fs-5 mb-0" style="opacity: 0.9;">Los principios fundamentales que guían nuestro trabajo y definen nuestra cultura empresarial</p>
            </div>
            
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4 text-center">
                    <div class="value-icon bg-white bg-opacity-20 rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-star fs-2"></i>
                    </div>
                    <h4 class="fs-4 mb-3">Excelencia</h4>
                    <p style="opacity: 0.9;">Buscamos la perfección en cada detalle, superando constantemente las expectativas de nuestros clientes.</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 text-center">
                    <div class="value-icon bg-white bg-opacity-20 rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-handshake fs-2"></i>
                    </div>
                    <h4 class="fs-4 mb-3">Confianza</h4>
                    <p style="opacity: 0.9;">Construimos relaciones sólidas basadas en la transparencia, honestidad y cumplimiento de promesas.</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 text-center">
                    <div class="value-icon bg-white bg-opacity-20 rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-lightbulb fs-2"></i>
                    </div>
                    <h4 class="fs-4 mb-3">Innovación</h4>
                    <p style="opacity: 0.9;">Apostamos por la creatividad y las nuevas tecnologías para ofrecer soluciones vanguardistas.</p>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 text-center">
                    <div class="value-icon bg-white bg-opacity-20 rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-bullseye fs-2"></i>
                    </div>
                    <h4 class="fs-4 mb-3">Compromiso</h4>
                    <p style="opacity: 0.9;">Nos dedicamos completamente a cada cliente, asegurando resultados excepcionales.</p>
                </div>
            </div>
        </div>

        <!-- Equipo -->
        <div class="text-center my-5">
            <h2 class="display-5 fw-bold text-dark mb-3">Nuestro Equipo</h2>
            <p class="fs-5 text-muted mb-5">Conoce a los profesionales apasionados que hacen posible nuestra excelencia</p>
            
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body p-4">
                            <div class="team-avatar bg-danger text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                                <i class="fas fa-user-tie fs-1"></i>
                            </div>
                            <h5 class="card-title fw-bold">Juan Pérez</h5>
                            <p class="text-danger fw-semibold">Director General</p>
                            <p class="card-text text-muted">Con más de 10 años de experiencia en la industria del tatuaje, Juan lidera nuestro equipo con pasión y dedicación.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body p-4">
                            <div class="team-avatar bg-danger text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                                <i class="fas fa-user-cog fs-1"></i>
                            </div>
                            <h5 class="card-title fw-bold">María González</h5>
                            <p class="text-danger fw-semibold">Gerente de Operaciones</p>
                            <p class="card-text text-muted">Experta en logística y atención al cliente, María asegura que cada envío llegue perfecto y a tiempo.</p>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body p-4">
                            <div class="team-avatar bg-danger text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                                <i class="fas fa-user-graduate fs-1"></i>
                            </div>
                            <h5 class="card-title fw-bold">Carlos Rodríguez</h5>
                            <p class="text-danger fw-semibold">Especialista en Productos</p>
                            <p class="card-text text-muted">Conoce cada producto al detalle y asesora a nuestros clientes para encontrar exactamente lo que necesitan.</p>
                        </div>
                    </div>
                </div>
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
</body>
</html>