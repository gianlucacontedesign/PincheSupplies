<?php
session_start();

// Verificar autenticación
if (!isset($_SESSION['admin_logged'])) {
    header('Location: login.php');
    exit;
}

require_once '../config/database.php';

if (!isset($_GET['order_id'])) {
    die('ID de pedido requerido');
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $orderId = $_GET['order_id'];
    
    // Obtener datos del pedido
    $stmt = $db->prepare("SELECT * FROM pedidos WHERE id = ?");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        die('Pedido no encontrado');
    }
    
    // Obtener detalles del pedido
    $stmt = $db->prepare("
        SELECT pd.*, p.imagen 
        FROM pedido_detalles pd
        LEFT JOIN productos p ON pd.producto_id = p.id
        WHERE pd.pedido_id = ?
    ");
    $stmt->execute([$orderId]);
    $orderDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
} catch (Exception $e) {
    die('Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedido <?= htmlspecialchars($order['codigo_pedido']) ?> - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
            body { font-size: 12px; }
        }
        .header-logo {
            color: #8B5CF6;
            font-weight: 800;
            font-size: 1.5rem;
        }
        .order-info {
            background: #f8f9fa;
            border-left: 4px solid #8B5CF6;
        }
    </style>
</head>
<body>
    <div class="container my-4">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-md-6">
                <h1 class="header-logo">🎨 PINCHE SUPPLIES</h1>
                <p class="text-muted">Suministros para Tatuajes</p>
            </div>
            <div class="col-md-6 text-end">
                <h3>PEDIDO #PED-<?= str_pad($order['id'], 6, '0', STR_PAD_LEFT) ?></h3>
                <p class="text-muted">Fecha: <?= date('d/m/Y H:i', strtotime($order['fecha_pedido'])) ?></p>
                <span class="badge bg-<?= $order['estado'] === 'entregado' ? 'success' : ($order['estado'] === 'pendiente' ? 'warning' : 'secondary') ?>">
                    <?= ucfirst($order['estado']) ?>
                </span>
            </div>
        </div>
        
        <!-- Información del cliente -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="order-info p-3 rounded">
                    <h5><i class="fas fa-user"></i> Datos del Cliente</h5>
                    <p class="mb-1"><i class="fas fa-envelope"></i> <?= htmlspecialchars($order['email']) ?></p>
                    <?php if ($order['telefono']): ?>
                        <p class="mb-1"><i class="fas fa-phone"></i> <?= htmlspecialchars($order['telefono']) ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-6">
                <div class="order-info p-3 rounded">
                    <h5><i class="fas fa-shipping-fast"></i> Dirección de Envío</h5>
                    <?php if ($order['direccion_envio']): ?>
                        <p class="mb-1"><?= htmlspecialchars($order['direccion_envio']) ?></p>
                    <?php else: ?>
                        <p class="mb-1 text-muted">No especificada</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Productos -->
        <div class="mb-4">
            <h5>Información del Pedido</h5>
            <div class="order-info p-3 rounded">
                <div class="d-flex justify-content-between mb-2">
                    <span><strong>Total del Pedido:</strong></span>
                    <span class="text-primary"><strong>$<?= number_format($order['total'], 2) ?></strong></span>
                </div>
                <?php if ($order['notas']): ?>
                    <div class="mt-3">
                        <strong>Notas del Pedido:</strong>
                        <p class="mb-0"><?= htmlspecialchars($order['notas']) ?></p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Método de pago -->
        <div class="mb-4">
            <div class="order-info p-3 rounded">
                <h5><i class="fas fa-credit-card"></i> Método de Pago</h5>
                <p class="mb-0">
                    <?php if ($order['metodo_pago']): ?>
                        <?= ucfirst(htmlspecialchars($order['metodo_pago'])) ?>
                    <?php else: ?>
                        <i class="fas fa-credit-card"></i> Pago Online
                    <?php endif; ?>
                </p>
            </div>
        </div>
        
        <!-- Botones de acción -->
        <div class="mt-4 no-print">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print"></i> Imprimir
            </button>
            <button onclick="window.close()" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cerrar
            </button>
        </div>
        
        <!-- Footer -->
        <div class="mt-5 text-center text-muted">
            <hr>
            <p class="mb-1"><strong>Pinche Supplies</strong> - Suministros para Tatuajes</p>
            <p class="mb-0">Email: info@pinchesupplies.com | Teléfono: +54 9 11 2345-6789</p>
        </div>
    </div>
    
    <script>
        // Auto-imprimir cuando se carga la página
        window.addEventListener('load', function() {
            // Opcional: descomentar para auto-print
            // setTimeout(() => window.print(), 1000);
        });
    </script>
</body>
</html>