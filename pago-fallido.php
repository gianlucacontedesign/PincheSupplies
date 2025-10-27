<?php
session_start();
require_once 'includes/header.php';

// Obtener información del pedido de la URL
$codigo_pedido = $_GET['pedido'] ?? '';
$payment_id = $_GET['payment_id'] ?? '';
$status = $_GET['status'] ?? '';
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-danger">
                <div class="card-header bg-danger text-white text-center">
                    <h3><i class="fas fa-times-circle me-2"></i>Pago No Procesado</h3>
                </div>
                <div class="card-body text-center">
                    <?php if ($codigo_pedido): ?>
                        <h4 class="text-danger mb-4">Pedido #<?php echo htmlspecialchars($codigo_pedido); ?></h4>
                    <?php endif; ?>
                    
                    <div class="mb-4">
                        <i class="fas fa-times-circle text-danger" style="font-size: 4rem;"></i>
                    </div>
                    
                    <h5 class="mb-3">❌ No se pudo procesar el pago</h5>
                    <p class="lead">Hubo un problema al procesar tu pago con MercadoPago.</p>
                    
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-exclamation-triangle"></i> ¿Qué puedes hacer?</h6>
                        <ul class="list-unstyled mb-0">
                            <li>✓ Verificar que tengas fondos suficientes</li>
                            <li>✓ Verificar los datos de tu tarjeta</li>
                            <li>✓ Intentar con otro método de pago</li>
                            <li>✓ Contactarnos para ayudarte</li>
                        </ul>
                    </div>
                    
                    <?php if ($payment_id): ?>
                        <div class="alert alert-info">
                            <small><strong>ID de Transacción:</strong> <?php echo htmlspecialchars($payment_id); ?></small>
                        </div>
                    <?php endif; ?>
                    
                    <div class="mt-4">
                        <a href="checkout.php" class="btn btn-primary me-2">
                            <i class="fas fa-redo me-2"></i>Intentar Nuevamente
                        </a>
                        <a href="carrito.php" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-shopping-cart me-2"></i>Ver Carrito
                        </a>
                        <a href="contacto.php" class="btn btn-outline-info">
                            <i class="fas fa-headset me-2"></i>Contactar Soporte
                        </a>
                    </div>
                    
                    <div class="mt-4">
                        <h6>💳 Métodos de pago alternativos:</h6>
                        <div class="row mt-3">
                            <div class="col-md-6 mb-2">
                                <div class="card">
                                    <div class="card-body py-2">
                                        <small><i class="fas fa-university text-success"></i> Transferencia Bancaria</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="card">
                                    <div class="card-body py-2">
                                        <small><i class="fas fa-money-bill-wave text-warning"></i> Efectivo (CABA/GBA)</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 text-muted">
                        <small>
                            <i class="fas fa-phone me-1"></i>¿Necesitas ayuda? Contáctanos: 
                            <a href="tel:+5491234567890">+54 9 11 2345-6789</a> |
                            <a href="mailto:info@pinchesupplies.com">info@pinchesupplies.com</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Pago fallido:', {
        pedido: '<?php echo $codigo_pedido; ?>',
        payment_id: '<?php echo $payment_id; ?>',
        status: '<?php echo $status; ?>'
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>