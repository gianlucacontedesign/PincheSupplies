<?php
session_start();
require_once 'config/database.php';

// Verificar si el usuario está logueado
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_email'])) {
    header('Location: login.php?redirect=pedidos.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();

// Obtener pedidos del usuario
$stmt = $db->prepare("
    SELECT p.*, 
           COUNT(pi.id) as total_items 
    FROM pedidos p 
    LEFT JOIN pedido_items pi ON p.id = pi.pedido_id 
    WHERE p.email_cliente = ? 
    GROUP BY p.id 
    ORDER BY p.fecha_pedido DESC
");
$stmt->execute([$_SESSION['user_email']]);
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Función para obtener items de un pedido específico
function obtenerItemsPedido($db, $pedido_id) {
    $stmt = $db->prepare("
        SELECT pi.*, p.imagen as producto_imagen 
        FROM pedido_items pi 
        LEFT JOIN productos p ON pi.producto_id = p.id 
        WHERE pi.pedido_id = ?
    ");
    $stmt->execute([$pedido_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Función para formatear el estado del pedido
function formatearEstado($estado) {
    $estados = [
        'pendiente' => ['texto' => 'Pendiente', 'clase' => 'warning'],
        'procesando' => ['texto' => 'Procesando', 'clase' => 'info'],
        'enviado' => ['texto' => 'Enviado', 'clase' => 'primary'],
        'entregado' => ['texto' => 'Entregado', 'clase' => 'success'],
        'cancelado' => ['texto' => 'Cancelado', 'clase' => 'danger']
    ];
    return $estados[$estado] ?? ['texto' => 'Desconocido', 'clase' => 'secondary'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Pedidos - PINCHE SUPPLIES</title>
    <meta name="description" content="Revisa el estado de tus pedidos en Pinche Supplies">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/main.css">
    <link rel="stylesheet" href="css/responsive.css">
    
    <style>
        .orders-container {
            min-height: 60vh;
            padding: 2rem 0;
        }
        
        .order-card {
            border: 1px solid #e9ecef;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            background: white;
        }
        
        .order-card:hover {
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transform: translateY(-2px);
        }
        
        .order-header {
            background: linear-gradient(135deg, #8B5CF6, #7C3AED);
            color: white;
            padding: 1.5rem;
            border-radius: 12px 12px 0 0;
        }
        
        .order-number {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .order-date {
            opacity: 0.9;
            font-size: 0.9rem;
        }
        
        .order-status {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .order-body {
            padding: 1.5rem;
        }
        
        .order-item {
            display: flex;
            align-items: center;
            padding: 1rem 0;
            border-bottom: 1px solid #f8f9fa;
        }
        
        .order-item:last-child {
            border-bottom: none;
        }
        
        .item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            margin-right: 1rem;
            background: #f8f9fa;
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-name {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.25rem;
        }
        
        .item-quantity {
            color: #718096;
            font-size: 0.9rem;
        }
        
        .item-price {
            font-weight: 600;
            color: #8B5CF6;
            font-size: 1.1rem;
        }
        
        .order-total {
            background: #f8f9fa;
            padding: 1rem 1.5rem;
            border-radius: 0 0 12px 12px;
            border-top: 1px solid #e9ecef;
        }
        
        .empty-orders {
            text-align: center;
            padding: 4rem 2rem;
            color: #718096;
        }
        
        .empty-orders i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: #cbd5e0;
        }
        
        .page-header {
            background: linear-gradient(135deg, #8B5CF6, #7C3AED);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }
        
        .page-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }
        
        .page-subtitle {
            opacity: 0.9;
            font-size: 1.1rem;
        }
        
        @media (max-width: 768px) {
            .order-header {
                padding: 1rem;
            }
            
            .order-body {
                padding: 1rem;
            }
            
            .order-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .item-image {
                margin-right: 0;
                margin-bottom: 0.5rem;
            }
            
            .page-title {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1 class="page-title">
                        <i class="fas fa-shopping-bag me-3"></i>
                        Mis Pedidos
                    </h1>
                    <p class="page-subtitle">
                        Revisa el estado y detalles de todos tus pedidos
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Orders Content -->
    <main class="orders-container">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <?php if (empty($pedidos)): ?>
                        <!-- No hay pedidos -->
                        <div class="empty-orders">
                            <i class="fas fa-shopping-bag"></i>
                            <h3>Aún no tienes pedidos</h3>
                            <p class="mb-4">Cuando realices tu primera compra, aparecerá aquí con todos los detalles.</p>
                            <a href="productos.php" class="btn btn-primary btn-lg">
                                <i class="fas fa-shopping-cart me-2"></i>
                                Explorar Productos
                            </a>
                        </div>
                    <?php else: ?>
                        <!-- Lista de pedidos -->
                        <?php foreach ($pedidos as $pedido): ?>
                            <?php 
                            $items = obtenerItemsPedido($db, $pedido['id']);
                            $estado_info = formatearEstado($pedido['estado']);
                            ?>
                            <div class="order-card">
                                <!-- Header del pedido -->
                                <div class="order-header">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <div class="order-number">
                                                Pedido #<?php echo htmlspecialchars($pedido['numero_pedido']); ?>
                                            </div>
                                            <div class="order-date">
                                                <i class="fas fa-calendar me-2"></i>
                                                <?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?>
                                            </div>
                                        </div>
                                        <div class="col-md-6 text-md-end mt-2 mt-md-0">
                                            <span class="order-status bg-<?php echo $estado_info['clase']; ?>">
                                                <?php echo $estado_info['texto']; ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Cuerpo del pedido -->
                                <div class="order-body">
                                    <div class="row mb-3">
                                        <div class="col-md-6">
                                            <small class="text-muted">DIRECCIÓN DE ENTREGA</small>
                                            <p class="mb-0 fw-medium">
                                                <?php echo htmlspecialchars($pedido['direccion_cliente']); ?>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted">MÉTODO DE PAGO</small>
                                            <p class="mb-0 fw-medium text-capitalize">
                                                <i class="fas fa-credit-card me-2"></i>
                                                <?php echo htmlspecialchars($pedido['metodo_pago']); ?>
                                            </p>
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    
                                    <h6 class="mb-3">
                                        <i class="fas fa-box me-2"></i>
                                        Productos (<?php echo count($items); ?> item<?php echo count($items) != 1 ? 's' : ''; ?>)
                                    </h6>
                                    
                                    <!-- Items del pedido -->
                                    <?php foreach ($items as $item): ?>
                                        <div class="order-item">
                                            <img src="<?php echo $item['producto_imagen'] ? 'images/products/' . htmlspecialchars($item['producto_imagen']) : 'images/default-product.svg'; ?>" 
                                                 alt="<?php echo htmlspecialchars($item['nombre_producto']); ?>" 
                                                 class="item-image">
                                            <div class="item-details">
                                                <div class="item-name">
                                                    <?php echo htmlspecialchars($item['nombre_producto']); ?>
                                                </div>
                                                <div class="item-quantity">
                                                    Cantidad: <?php echo $item['cantidad']; ?> × $<?php echo number_format($item['precio_unitario'], 0, ',', '.'); ?>
                                                </div>
                                            </div>
                                            <div class="item-price">
                                                $<?php echo number_format($item['subtotal'], 0, ',', '.'); ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                
                                <!-- Total del pedido -->
                                <div class="order-total">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <?php if ($pedido['notas']): ?>
                                                <small class="text-muted">NOTAS DEL PEDIDO</small>
                                                <p class="mb-0 small"><?php echo htmlspecialchars($pedido['notas']); ?></p>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6 text-md-end">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <strong>Total del Pedido:</strong>
                                                <span class="h4 mb-0 text-primary fw-bold">
                                                    $<?php echo number_format($pedido['total'], 0, ',', '.'); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <!-- Información adicional -->
                        <div class="text-center mt-4">
                            <p class="text-muted">
                                <i class="fas fa-info-circle me-2"></i>
                                ¿Tienes alguna consulta sobre tu pedido? 
                                <a href="contacto.php" class="text-decoration-none">Contáctanos</a>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/dropdown.js"></script>
    <script src="js/main.js"></script>
</body>
</html>