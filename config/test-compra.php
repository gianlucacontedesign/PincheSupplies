<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prueba de Compras - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main-rosamonkey.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4">🧪 Prueba del Sistema de Compras</h2>
                <div class="alert alert-info">
                    <h5><i class="fas fa-info-circle me-2"></i>Instrucciones de Prueba</h5>
                    <ol>
                        <li>Haz clic en "Agregar al Carrito" en cualquier producto</li>
                        <li>Ve al carrito para revisar los productos</li>
                        <li>Procede al checkout y completa el formulario</li>
                        <li>¡Prueba el sistema de pagos!</li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Producto 1 -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-microchip fa-4x text-muted"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Máquina Rotativa Premium</h5>
                        <p class="card-text">Máquina profesional para tatuajes con motor rotativo de alta precisión.</p>
                        <h4 class="text-danger">$85.000</h4>
                        <button class="btn btn-pinche w-100" onclick="addToCart(1001, 1)">
                            <i class="fas fa-cart-plus me-2"></i>Agregar al Carrito
                        </button>
                    </div>
                </div>
            </div>

            <!-- Producto 2 -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-palette fa-4x text-muted"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Set de Tintas Kuro Sumi</h5>
                        <p class="card-text">Set completo de 12 tintas profesionales de alta calidad.</p>
                        <h4 class="text-danger">$45.000</h4>
                        <button class="btn btn-pinche w-100" onclick="addToCart(1002, 1)">
                            <i class="fas fa-cart-plus me-2"></i>Agregar al Carrito
                        </button>
                    </div>
                </div>
            </div>

            <!-- Producto 3 -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-syringe fa-4x text-muted"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Cartuchos RL 0.30mm</h5>
                        <p class="card-text">Caja de 20 cartuchos redondos para líneas finas.</p>
                        <h4 class="text-danger">$12.500</h4>
                        <button class="btn btn-pinche w-100" onclick="addToCart(1003, 1)">
                            <i class="fas fa-cart-plus me-2"></i>Agregar al Carrito
                        </button>
                    </div>
                </div>
            </div>

            <!-- Producto 4 -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-hand-holding-medical fa-4x text-muted"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Crema Cicatrizante</h5>
                        <p class="card-text">Crema post-tatuaje para una cicatrización perfecta.</p>
                        <h4 class="text-danger">$8.500</h4>
                        <button class="btn btn-pinche w-100" onclick="addToCart(1004, 1)">
                            <i class="fas fa-cart-plus me-2"></i>Agregar al Carrito
                        </button>
                    </div>
                </div>
            </div>

            <!-- Producto 5 -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-fire fa-4x text-muted"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Termo Copiadora</h5>
                        <p class="card-text">Máquina para transferir diseños al papel transfer.</p>
                        <h4 class="text-danger">$125.000</h4>
                        <span class="badge bg-success">Envío Gratis</span>
                        <button class="btn btn-pinche w-100 mt-2" onclick="addToCart(1005, 1)">
                            <i class="fas fa-cart-plus me-2"></i>Agregar al Carrito
                        </button>
                    </div>
                </div>
            </div>

            <!-- Producto 6 -->
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <i class="fas fa-grip-horizontal fa-4x text-muted"></i>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title">Grip Ergonómico</h5>
                        <p class="card-text">Grip antideslizante de silicona para mayor comodidad.</p>
                        <h4 class="text-danger">$5.500</h4>
                        <button class="btn btn-pinche w-100" onclick="addToCart(1006, 1)">
                            <i class="fas fa-cart-plus me-2"></i>Agregar al Carrito
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="row mt-4">
            <div class="col-12 text-center">
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="carrito.php" class="btn btn-outline-danger btn-lg">
                        <i class="fas fa-shopping-cart me-2"></i>Ver Carrito
                    </a>
                    <button class="btn btn-success btn-lg" onclick="processCheckout()">
                        <i class="fas fa-credit-card me-2"></i>Ir al Checkout
                    </button>
                    <button class="btn btn-warning btn-lg" onclick="sendWhatsAppOrder()">
                        <i class="fab fa-whatsapp me-2"></i>Pedido por WhatsApp
                    </button>
                    <button class="btn btn-secondary btn-lg" onclick="clearCart()">
                        <i class="fas fa-trash me-2"></i>Vaciar Carrito
                    </button>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/cart.js"></script>
</body>
</html>