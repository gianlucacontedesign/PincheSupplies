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
            <div class="card border-warning">
                <div class="card-header bg-warning text-dark text-center">
                    <h3><i class="fas fa-clock me-2"></i>Pago Pendiente</h3>
                </div>
                <div class="card-body text-center">
                    <?php if ($codigo_pedido): ?>
                        <h4 class="text-warning mb-4">Pedido #<?php echo htmlspecialchars($codigo_pedido); ?></h4>
                    <?php endif; ?>
                    
                    <div class="mb-4">
                        <i class="fas fa-clock text-warning" style="font-size: 4rem;"></i>
                    </div>
                    
                    <h5 class="mb-3">⏳ Pago en Proceso</h5>
                    <p class="lead">Tu pago está siendo procesado por MercadoPago.</p>
                    
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle"></i> ¿Qué significa esto?</h6>
                        <ul class="list-unstyled mb-0">
                            <li>🔄 Tu pago está siendo verificado</li>
                            <li>⏰ Puede tomar hasta 24 horas</li>
                            <li>📧 Te notificaremos por email cuando esté confirmado</li>
                            <li>📱 También puedes verificar en tu cuenta de MercadoPago</li>
                        </ul>
                    </div>
                    
                    <?php if ($payment_id): ?>
                        <div class="alert alert-warning">
                            <strong>ID de Pago:</strong> <?php echo htmlspecialchars($payment_id); ?><br>
                            <small>Guarda este número para seguimiento</small>
                        </div>
                    <?php endif; ?>
                    
                    <div class="row mt-4">
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-envelope-open-text text-primary mb-2" style="font-size: 2rem;"></i>
                                    <h6>Te avisaremos</h6>
                                    <small>Por email cuando se confirme</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-truck text-success mb-2" style="font-size: 2rem;"></i>
                                    <h6>Preparamos tu envío</h6>
                                    <small>Mientras se confirma el pago</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card h-100">
                                <div class="card-body text-center">
                                    <i class="fas fa-headset text-info mb-2" style="font-size: 2rem;"></i>
                                    <h6>Soporte 24/7</h6>
                                    <small>Para cualquier consulta</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <a href="productos.php" class="btn btn-primary me-2">
                            <i class="fas fa-shopping-bag me-2"></i>Seguir Comprando
                        </a>
                        <a href="index.php" class="btn btn-outline-secondary me-2">
                            <i class="fas fa-home me-2"></i>Volver al Inicio
                        </a>
                        <a href="contacto.php" class="btn btn-outline-info">
                            <i class="fas fa-question-circle me-2"></i>Consultar Estado
                        </a>
                    </div>
                    
                    <div class="mt-4 bg-light p-3 rounded">
                        <h6><i class="fas fa-lightbulb text-warning"></i> Consejos:</h6>
                        <small class="text-muted">
                            • No vuelvas a realizar el pago<br>
                            • Verifica tu email regularmente<br>
                            • Conserva el ID de pago para consultas
                        </small>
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
document.addEventListener('DOMContentLoaded', function() {
    console.log('Pago pendiente:', {
        pedido: '<?php echo $codigo_pedido; ?>',
        payment_id: '<?php echo $payment_id; ?>',
        status: '<?php echo $status; ?>'
    });
    
    // Auto-refresh cada 30 segundos para verificar estado
    setTimeout(function() {
        if (confirm('¿Quieres verificar el estado de tu pago?')) {
            window.location.reload();
        }
    }, 30000);
});
</script>

<?php require_once 'includes/footer.php'; ?>