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
    <title>Servicios - Pinche Supplies</title>
    <meta name="description" content="Servicios profesionales para tatuadores. Asesoramiento, capacitación y soporte técnico especializado.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main-rosamonkey.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="hero-title">Nuestros Servicios</h1>
            <p class="hero-subtitle">Servicios profesionales diseñados para impulsar tu carrera como tatuador hacia el éxito</p>
        </div>
    </section>

    <!-- Services Section -->
    <section class="container my-5">
        <div class="row">
            <!-- Servicio 1 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card border-0 shadow h-100 text-center">
                    <div class="card-body p-4">
                        <div class="service-icon-bootstrap bg-danger text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                            <i class="fas fa-chalkboard-teacher" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Asesoramiento Profesional</h4>
                        <p class="card-text text-muted mb-3">Consultas personalizadas con expertos en tatuajes para ayudarte a elegir los mejores productos según tu estilo.</p>
                        <ul class="list-unstyled text-start mb-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Consulta personalizada</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Recomendaciones de productos</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Técnicas y tips profesionales</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Seguimiento post-consulta</li>
                        </ul>
                        <div class="fs-3 fw-bold text-danger mb-3">Gratis</div>
                        <button class="btn btn-pinche w-100 service-btn-bootstrap">Solicitar Asesoramiento</button>
                    </div>
                </div>
            </div>

            <!-- Servicio 2 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card border-0 shadow h-100 text-center">
                    <div class="card-body p-4">
                        <div class="service-icon-bootstrap bg-danger text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                            <i class="fas fa-shipping-fast" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Envío Express</h4>
                        <p class="card-text text-muted mb-3">Servicio de envío rápido para que recibas tus productos en tiempo récord en CABA y GBA.</p>
                        <ul class="list-unstyled text-start mb-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Entrega en 24-48hs</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Seguimiento en tiempo real</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Embalaje seguro</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Seguro incluido</li>
                        </ul>
                        <div class="fs-3 fw-bold text-danger mb-3">$500</div>
                        <button class="btn btn-pinche w-100 service-btn-bootstrap">Contratar Envío</button>
                    </div>
                </div>
            </div>

            <!-- Servicio 3 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card border-0 shadow h-100 text-center">
                    <div class="card-body p-4">
                        <div class="service-icon-bootstrap bg-danger text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                            <i class="fas fa-tools" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Soporte Técnico</h4>
                        <p class="card-text text-muted mb-3">Asistencia técnica especializada para resolver problemas con tus equipos de tatuaje.</p>
                        <ul class="list-unstyled text-start mb-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Diagnóstico técnico</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Reparaciones menores</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Asesoramiento técnico</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Garantía de servicio</li>
                        </ul>
                        <div class="fs-3 fw-bold text-danger mb-3">$1,200/hora</div>
                        <button class="btn btn-pinche w-100 service-btn-bootstrap">Solicitar Soporte</button>
                    </div>
                </div>
            </div>

            <!-- Servicio 4 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card border-0 shadow h-100 text-center">
                    <div class="card-body p-4">
                        <div class="service-icon-bootstrap bg-danger text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                            <i class="fas fa-graduation-cap" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Capacitación</h4>
                        <p class="card-text text-muted mb-3">Cursos y talleres para mejorar tus técnicas de tatuaje y conocimiento de productos.</p>
                        <ul class="list-unstyled text-start mb-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Técnicas avanzadas</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Uso de productos</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Certificación</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Material incluido</li>
                        </ul>
                        <div class="fs-3 fw-bold text-danger mb-3">$3,500</div>
                        <button class="btn btn-pinche w-100 service-btn-bootstrap">Inscribirse</button>
                    </div>
                </div>
            </div>

            <!-- Servicio 5 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card border-0 shadow h-100 text-center">
                    <div class="card-body p-4">
                        <div class="service-icon-bootstrap bg-danger text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                            <i class="fas fa-box-open" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Kit Personalizado</h4>
                        <p class="card-text text-muted mb-3">Armamos kits personalizados según tus necesidades específicas y estilo de tatuaje.</p>
                        <ul class="list-unstyled text-start mb-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Análisis de necesidades</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Selección de productos</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Descuentos especiales</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Embalaje premium</li>
                        </ul>
                        <div class="fs-3 fw-bold text-danger mb-3">Desde $2,500</div>
                        <button class="btn btn-pinche w-100 service-btn-bootstrap">Armar Kit</button>
                    </div>
                </div>
            </div>

            <!-- Servicio 6 -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card border-0 shadow h-100 text-center">
                    <div class="card-body p-4">
                        <div class="service-icon-bootstrap bg-danger text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                            <i class="fas fa-crown" style="font-size: 2.5rem;"></i>
                        </div>
                        <h4 class="card-title fw-bold mb-3">Membresía VIP</h4>
                        <p class="card-text text-muted mb-3">Acceso exclusivo a productos premium, descuentos especiales y atención prioritaria.</p>
                        <ul class="list-unstyled text-start mb-3">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Descuentos del 15%</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Productos exclusivos</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Envíos gratis</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Soporte prioritario</li>
                        </ul>
                        <div class="fs-3 fw-bold text-danger mb-3">$990/mes</div>
                        <button class="btn btn-pinche w-100 service-btn-bootstrap">Ser VIP</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Process Section -->
        <div class="bg-light rounded-3 p-5 my-5">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Nuestro Proceso de Trabajo</h2>
                <p class="fs-5 text-muted">Un enfoque estructurado y probado para garantizar el éxito de cada servicio</p>
            </div>
            
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4 text-center">
                    <div class="step-number-bootstrap bg-danger text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold" style="width: 60px; height: 60px; font-size: 1.5rem;">1</div>
                    <h4 class="fw-bold mb-3">Consulta</h4>
                    <p class="text-muted">Evaluamos tus necesidades específicas y objetivos para crear una propuesta personalizada.</p>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4 text-center">
                    <div class="step-number-bootstrap bg-danger text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold" style="width: 60px; height: 60px; font-size: 1.5rem;">2</div>
                    <h4 class="fw-bold mb-3">Planificación</h4>
                    <p class="text-muted">Desarrollamos un plan detallado con productos, tiempos y metodologías definidas.</p>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4 text-center">
                    <div class="step-number-bootstrap bg-danger text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold" style="width: 60px; height: 60px; font-size: 1.5rem;">3</div>
                    <h4 class="fw-bold mb-3">Ejecución</h4>
                    <p class="text-muted">Ejecutamos el servicio con altos estándares de calidad y comunicación constante.</p>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4 text-center">
                    <div class="step-number-bootstrap bg-danger text-white rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center fw-bold" style="width: 60px; height: 60px; font-size: 1.5rem;">4</div>
                    <h4 class="fw-bold mb-3">Seguimiento</h4>
                    <p class="text-muted">Monitoreamos resultados y brindamos soporte continuo para maximizar tu satisfacción.</p>
                </div>
            </div>
        </div>

        <!-- Testimonials Section -->
        <div class="my-5">
            <h2 class="display-5 fw-bold text-center mb-5">Lo Que Dicen Nuestros Clientes</h2>
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body p-4">
                            <p class="card-text fst-italic mb-3">"El asesoramiento personalizado me ayudó a elegir los productos perfectos para mi estilo. Mi trabajo mejoró notablemente."</p>
                            <div class="d-flex align-items-center">
                                <div class="testimonial-avatar bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0">Juan Martínez</h6>
                                    <small class="text-muted">Tatuador Profesional</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body p-4">
                            <p class="card-text fst-italic mb-3">"El soporte técnico resolvió el problema con mi máquina de forma rápida y profesional. Excelente servicio."</p>
                            <div class="d-flex align-items-center">
                                <div class="testimonial-avatar bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0">Ana López</h6>
                                    <small class="text-muted">Artista del Tatuaje</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body p-4">
                            <p class="card-text fst-italic mb-3">"La membresía VIP vale cada peso. Los descuentos y el acceso a productos exclusivos son increíbles."</p>
                            <div class="d-flex align-items-center">
                                <div class="testimonial-avatar bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0">Carlos Rodríguez</h6>
                                    <small class="text-muted">Estudio Black Ink</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CTA Section -->
        <div class="bg-danger text-white rounded-3 p-5 text-center my-5">
            <h2 class="display-5 fw-bold mb-3">¿Listo para Llevar tu Arte al Siguiente Nivel?</h2>
            <p class="fs-5 mb-4" style="opacity: 0.9;">Contacta con nuestro equipo de expertos y descubre cómo podemos ayudarte a alcanzar tus objetivos</p>
            <div class="d-flex flex-wrap gap-3 justify-content-center">
                <a href="contacto.php" class="btn btn-light btn-lg text-danger fw-bold px-4">Consulta Gratuita</a>
                <a href="productos.php" class="btn btn-outline-light btn-lg fw-bold px-4">Ver Productos</a>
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
    <script>
        // Service buttons interactions
        document.addEventListener('DOMContentLoaded', function() {
            const serviceBtns = document.querySelectorAll('.service-btn-bootstrap');
            
            serviceBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const originalText = btn.innerHTML;
                    btn.innerHTML = '<i class="fas fa-check"></i> Contactando...';
                    btn.classList.remove('btn-pinche');
                    btn.classList.add('btn-success');
                    
                    setTimeout(() => {
                        btn.innerHTML = '<i class="fas fa-check"></i> ¡Te contactaremos!';
                        setTimeout(() => {
                            btn.innerHTML = originalText;
                            btn.classList.remove('btn-success');
                            btn.classList.add('btn-pinche');
                        }, 3000);
                    }, 1500);
                });
            });

            // Animate service cards on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
                    }
                });
            }, observerOptions);

            const serviceCards = document.querySelectorAll('.card');
            serviceCards.forEach(card => {
                observer.observe(card);
            });

            // Service icon hover effects
            const serviceIcons = document.querySelectorAll('.service-icon-bootstrap');
            serviceIcons.forEach(icon => {
                const card = icon.closest('.card');
                
                card.addEventListener('mouseenter', () => {
                    icon.style.transform = 'scale(1.1)';
                    icon.style.boxShadow = '0 10px 25px rgba(185, 28, 28, 0.3)';
                });
                
                card.addEventListener('mouseleave', () => {
                    icon.style.transform = '';
                    icon.style.boxShadow = '';
                });
            });
        });

        // Add CSS animation keyframes
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>