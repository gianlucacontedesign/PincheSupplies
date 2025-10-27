<?php
session_start();
require_once 'includes/header.php';

// Obtener información del pedido de la URL
$codigo_pedido = $_GET['pedido'] ?? '';
$metodo_pago = $_GET['method'] ?? '';
$payment_status = $_GET['status'] ?? 'approved';

// Si viene de MercadoPago, obtener más información
$mp_payment_id = $_GET['payment_id'] ?? '';
$mp_status = $_GET['status'] ?? '';
$mp_merchant_order_id = $_GET['merchant_order_id'] ?? '';

// Información del localStorage (si viene de MercadoPago)
?>

<main class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-success">
                <div class="card-header bg-success text-white text-center">
                    <h3><i class="fas fa-check-circle me-2"></i>¡Pago Exitoso!</h3>
                </div>
                <div class="card-body text-center">
                    <?php if ($codigo_pedido): ?>
                        <h4 class="text-success mb-4">Pedido #<?php echo htmlspecialchars($codigo_pedido); ?></h4>
                    <?php endif; ?>
                    
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    
                    <?php if ($metodo_pago === 'mercadopago'): ?>
                        <h5 class="mb-3">✅ Pago procesado con MercadoPago</h5>
                        <p class="lead">Tu pago fue procesado exitosamente. En breve te enviaremos la confirmación por email.</p>
                        
                        <?php if ($mp_payment_id): ?>
                            <div class="alert alert-info">
                                <strong>ID de Pago:</strong> <?php echo htmlspecialchars($mp_payment_id); ?>
                            </div>
                        <?php endif; ?>
                        
                    <?php else: ?>
                        <h5 class="mb-3">📧 Te contactaremos pronto</h5>
                        <p class="lead">Hemos recibido tu pedido. Te enviaremos un email con las instrucciones de pago.</p>
                        
                        <?php if ($metodo_pago === 'transferencia'): ?>
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-university"></i> Transferencia Bancaria</h6>
                                <p class="mb-0">Te enviaremos los datos bancarios a tu email para completar la transferencia.</p>
                            </div>
                        <?php elseif ($metodo_pago === 'efectivo'): ?>
                            <div class="alert alert-warning">
                                <h6><i class="fas fa-money-bill-wave"></i> Pago en Efectivo</h6>
                                <p class="mb-0">Coordinaremos la entrega y el pago en efectivo contigo.</p>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <div class="row mt-4">
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6><i class="fas fa-truck text-primary"></i> Envío</h6>
                                    <p class="small mb-0">Te contactaremos para coordinar la entrega</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h6><i class="fas fa-envelope text-primary"></i> Confirmación</h6>
                                    <p class="small mb-0">Recibirás un email con todos los detalles</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="productos.php" class="btn btn-primary me-2">
                            <i class="fas fa-shopping-bag me-2"></i>Seguir Comprando
                        </a>
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="fas fa-home me-2"></i>Volver al Inicio
                        </a>
                    </div>
                    
                    <div class="mt-4 text-muted">
                        <small>
                            <i class="fas fa-phone me-1"></i>¿Dudas? Contáctanos: 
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
// Limpiar información del pedido del localStorage
localStorage.removeItem('pinche_pedido');

// Mostrar información adicional si viene de MercadoPago
document.addEventListener('DOMContentLoaded', function() {
    // Aquí podrías agregar lógica adicional para mostrar detalles del pago
    console.log('Pago exitoso:', {
        pedido: '<?php echo $codigo_pedido; ?>',
        metodo: '<?php echo $metodo_pago; ?>',
        payment_id: '<?php echo $mp_payment_id; ?>'
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>