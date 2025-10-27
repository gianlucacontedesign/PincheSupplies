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
    <title>Contacto - Pinche Supplies</title>
    <meta name="description" content="Contáctanos para resolver tus dudas sobre insumos para tatuajes. Estamos aquí para ayudarte.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main-rosamonkey.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container text-center">
            <h1 class="hero-title">Contáctanos</h1>
            <p class="hero-subtitle">Estamos aquí para ayudarte. Ponte en contacto con nosotros y te responderemos lo antes posible</p>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="container my-5">
        <div class="row">
            <!-- Contact Information -->
            <div class="col-lg-6 mb-5">
                <div class="card border-0 shadow h-100">
                    <div class="card-body p-4">
                        <h2 class="card-title mb-4">Información de Contacto</h2>
                        
                        <div class="contact-item-bootstrap mb-3 p-3 bg-light rounded transition-all" style="transition: all 0.3s ease;">
                            <div class="d-flex align-items-center">
                                <div class="contact-icon-bootstrap bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fab fa-whatsapp"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">WhatsApp</h5>
                                    <p class="mb-0 text-muted">11 6000-7903</p>
                                    <p class="mb-0 text-muted">Lun a Vie: 9 a 18hs</p>
                                </div>
                            </div>
                        </div>

                        <div class="contact-item-bootstrap mb-3 p-3 bg-light rounded">
                            <div class="d-flex align-items-center">
                                <div class="contact-icon-bootstrap bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">Email</h5>
                                    <p class="mb-0 text-muted">info@pinchesupplies.com</p>
                                    <p class="mb-0 text-muted">soporte@pinchesupplies.com</p>
                                </div>
                            </div>
                        </div>

                        <div class="contact-item-bootstrap mb-3 p-3 bg-light rounded">
                            <div class="d-flex align-items-center">
                                <div class="contact-icon-bootstrap bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">Dirección</h5>
                                    <p class="mb-0 text-muted">Buenos Aires, Argentina</p>
                                    <p class="mb-0 text-muted">Envíos a todo el país</p>
                                </div>
                            </div>
                        </div>

                        <div class="contact-item-bootstrap mb-3 p-3 bg-light rounded">
                            <div class="d-flex align-items-center">
                                <div class="contact-icon-bootstrap bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h5 class="mb-1">Horarios</h5>
                                    <p class="mb-0 text-muted">Lun - Vie: 9:00 AM - 6:00 PM</p>
                                    <p class="mb-0 text-muted">Sáb: 10:00 AM - 2:00 PM</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-6 mb-5">
                <div class="card border-0 shadow h-100">
                    <div class="card-body p-4">
                        <h2 class="card-title mb-4">Envíanos un Mensaje</h2>
                        <form id="contactForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombre" class="form-label">Nombre *</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="apellido" class="form-label">Apellido *</label>
                                    <input type="text" class="form-control" id="apellido" name="apellido" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="telefono" class="form-label">Teléfono</label>
                                    <input type="tel" class="form-control" id="telefono" name="telefono">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="asunto" class="form-label">Asunto *</label>
                                <select class="form-select" id="asunto" name="asunto" required>
                                    <option value="">Selecciona un asunto</option>
                                    <option value="consulta-general">Consulta General</option>
                                    <option value="soporte-tecnico">Soporte Técnico</option>
                                    <option value="productos">Consulta sobre Productos</option>
                                    <option value="envios">Consulta sobre Envíos</option>
                                    <option value="sugerencia">Sugerencia</option>
                                    <option value="otro">Otro</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="mensaje" class="form-label">Mensaje *</label>
                                <textarea class="form-control" id="mensaje" name="mensaje" rows="4" placeholder="Escribe tu mensaje aquí..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-pinche w-100">Enviar Mensaje</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Map Section -->
        <div class="bg-light rounded-3 p-5 text-center my-5">
            <h2 class="mb-3">Nuestra Ubicación</h2>
            <p class="text-muted mb-4">Estamos ubicados en Buenos Aires, Argentina. Realizamos envíos a todo el país con entrega rápida en CABA/GBA.</p>
            <div class="map-placeholder bg-white rounded-3 d-flex align-items-center justify-content-center" style="height: 400px; background: linear-gradient(45deg, #e5e7eb, #d1d5db);">
                <i class="fas fa-map-marked-alt" style="font-size: 3rem; color: #9ca3af;"></i>
            </div>
        </div>

        <!-- FAQ Section -->
        <div class="my-5">
            <h2 class="display-5 fw-bold text-center mb-5">Preguntas Frecuentes</h2>
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-question-circle text-danger me-2 mt-1"></i>
                                <h5 class="text-danger fw-bold">¿Cuál es el tiempo de respuesta promedio?</h5>
                            </div>
                            <p class="text-muted">Nuestro equipo responde a todas las consultas dentro de las 24 horas durante días laborables. Para consultas urgentes, contáctanos por WhatsApp.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-question-circle text-danger me-2 mt-1"></i>
                                <h5 class="text-danger fw-bold">¿Hacen envíos a todo el país?</h5>
                            </div>
                            <p class="text-muted">Sí, realizamos envíos a toda Argentina. Tenemos entrega rápida en CABA/GBA y envíos seguros al resto del país.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-question-circle text-danger me-2 mt-1"></i>
                                <h5 class="text-danger fw-bold">¿Los productos son originales?</h5>
                            </div>
                            <p class="text-muted">Absolutamente. Somos distribuidores oficiales de las mejores marcas internacionales. Todos nuestros productos vienen con garantía de autenticidad.</p>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card border-0 shadow h-100">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-start mb-3">
                                <i class="fas fa-question-circle text-danger me-2 mt-1"></i>
                                <h5 class="text-danger fw-bold">¿Qué métodos de pago aceptan?</h5>
                            </div>
                            <p class="text-muted">Aceptamos <strong>MercadoPago</strong> y <strong>tarjetas de débito</strong>. Las tarjetas de crédito estarán disponibles próximamente. También aceptamos transferencias bancarias.</p>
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
    <script>
        // Form handling
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(this);
            const data = {};
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }
            
            // Simulate form submission
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Enviando...';
            submitBtn.classList.remove('btn-pinche');
            submitBtn.classList.add('btn-success');
            submitBtn.disabled = true;
            
            setTimeout(() => {
                submitBtn.innerHTML = '<i class="fas fa-check"></i> Mensaje Enviado';
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.classList.remove('btn-success');
                    submitBtn.classList.add('btn-pinche');
                    submitBtn.disabled = false;
                    this.reset();
                }, 3000);
            }, 2000);
        });

        // Form validation
        const inputs = document.querySelectorAll('input[required], textarea[required], select[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                if (this.value.trim() === '') {
                    this.style.borderColor = '#ef4444';
                } else {
                    this.style.borderColor = '#10b981';
                }
            });
        });

        // Contact item hover effects
        document.querySelectorAll('.contact-item-bootstrap').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#B91C1C';
                this.style.color = 'white';
                this.style.transform = 'translateX(10px)';
                
                const icon = this.querySelector('.contact-icon-bootstrap');
                icon.style.backgroundColor = 'white';
                icon.style.color = '#B91C1C';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
                this.style.color = '';
                this.style.transform = '';
                
                const icon = this.querySelector('.contact-icon-bootstrap');
                icon.style.backgroundColor = '';
                icon.style.color = '';
            });
        });
    </script>
</body>
</html>