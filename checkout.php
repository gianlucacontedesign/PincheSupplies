<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();

// Verificar si hay items en el carrito
if (!isset($_SESSION['cart_session_id'])) {
    header('Location: carrito.php');
    exit();
}

$session_id = $_SESSION['cart_session_id'];

// Obtener items del carrito
$stmt = $db->prepare("
    SELECT ci.*, p.nombre, p.descripcion, p.precio, p.imagen, p.stock 
    FROM carrito_items ci 
    JOIN productos p ON ci.producto_id = p.id 
    WHERE ci.session_id = ?
");
$stmt->execute([$session_id]);
$cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (empty($cart_items)) {
    header('Location: carrito.php');
    exit();
}

// Calcular totales
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['precio'] * $item['cantidad'];
}

$costo_envio = ($subtotal >= 100000) ? 0 : 5000;
$total = $subtotal + $costo_envio;

// Obtener datos del usuario si está logueado
$user_data = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user_data = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main-rosamonkey.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb" class="mb-4">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Inicio</a></li>
                            <li class="breadcrumb-item"><a href="carrito.php">Carrito</a></li>
                            <li class="breadcrumb-item active">Checkout</li>
                        </ol>
                    </nav>
                </div>
            </div>
            
            <div class="row">
                <!-- Formulario de Checkout -->
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h4><i class="fas fa-credit-card me-2"></i>Datos de Facturación y Envío</h4>
                        </div>
                        <div class="card-body">
                            <form id="checkout-form">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nombre" class="form-label">Nombre *</label>
                                        <input type="text" class="form-control" id="nombre" name="nombre" 
                                               value="<?php echo htmlspecialchars($user_data['nombre'] ?? ''); ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="apellido" class="form-label">Apellido *</label>
                                        <input type="text" class="form-control" id="apellido" name="apellido" 
                                               value="<?php echo htmlspecialchars($user_data['apellido'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email *</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                               value="<?php echo htmlspecialchars($user_data['email'] ?? ''); ?>" required>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="telefono" class="form-label">Teléfono *</label>
                                        <input type="tel" class="form-control" id="telefono" name="telefono" 
                                               value="<?php echo htmlspecialchars($user_data['telefono'] ?? ''); ?>" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="direccion" class="form-label">Dirección de Envío *</label>
                                    <textarea class="form-control" id="direccion" name="direccion" rows="2" required><?php echo htmlspecialchars($user_data['direccion'] ?? ''); ?></textarea>
                                    <div class="form-text">Incluye calle, número, piso, departamento, etc.</div>
                                </div>
                                
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label for="ciudad" class="form-label">Ciudad *</label>
                                        <input type="text" class="form-control" id="ciudad" name="ciudad" 
                                               value="<?php echo htmlspecialchars($user_data['ciudad'] ?? ''); ?>" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="provincia" class="form-label">Provincia *</label>
                                        <select class="form-control" id="provincia" name="provincia" required>
                                            <option value="">Seleccionar...</option>
                                            <option value="Buenos Aires" <?php echo ($user_data['provincia'] ?? '') === 'Buenos Aires' ? 'selected' : ''; ?>>Buenos Aires</option>
                                            <option value="CABA" <?php echo ($user_data['provincia'] ?? '') === 'CABA' ? 'selected' : ''; ?>>CABA</option>
                                            <option value="Catamarca" <?php echo ($user_data['provincia'] ?? '') === 'Catamarca' ? 'selected' : ''; ?>>Catamarca</option>
                                            <option value="Chaco" <?php echo ($user_data['provincia'] ?? '') === 'Chaco' ? 'selected' : ''; ?>>Chaco</option>
                                            <option value="Chubut" <?php echo ($user_data['provincia'] ?? '') === 'Chubut' ? 'selected' : ''; ?>>Chubut</option>
                                            <option value="Córdoba" <?php echo ($user_data['provincia'] ?? '') === 'Córdoba' ? 'selected' : ''; ?>>Córdoba</option>
                                            <option value="Corrientes" <?php echo ($user_data['provincia'] ?? '') === 'Corrientes' ? 'selected' : ''; ?>>Corrientes</option>
                                            <option value="Entre Ríos" <?php echo ($user_data['provincia'] ?? '') === 'Entre Ríos' ? 'selected' : ''; ?>>Entre Ríos</option>
                                            <option value="Formosa" <?php echo ($user_data['provincia'] ?? '') === 'Formosa' ? 'selected' : ''; ?>>Formosa</option>
                                            <option value="Jujuy" <?php echo ($user_data['provincia'] ?? '') === 'Jujuy' ? 'selected' : ''; ?>>Jujuy</option>
                                            <option value="La Pampa" <?php echo ($user_data['provincia'] ?? '') === 'La Pampa' ? 'selected' : ''; ?>>La Pampa</option>
                                            <option value="La Rioja" <?php echo ($user_data['provincia'] ?? '') === 'La Rioja' ? 'selected' : ''; ?>>La Rioja</option>
                                            <option value="Mendoza" <?php echo ($user_data['provincia'] ?? '') === 'Mendoza' ? 'selected' : ''; ?>>Mendoza</option>
                                            <option value="Misiones" <?php echo ($user_data['provincia'] ?? '') === 'Misiones' ? 'selected' : ''; ?>>Misiones</option>
                                            <option value="Neuquén" <?php echo ($user_data['provincia'] ?? '') === 'Neuquén' ? 'selected' : ''; ?>>Neuquén</option>
                                            <option value="Río Negro" <?php echo ($user_data['provincia'] ?? '') === 'Río Negro' ? 'selected' : ''; ?>>Río Negro</option>
                                            <option value="Salta" <?php echo ($user_data['provincia'] ?? '') === 'Salta' ? 'selected' : ''; ?>>Salta</option>
                                            <option value="San Juan" <?php echo ($user_data['provincia'] ?? '') === 'San Juan' ? 'selected' : ''; ?>>San Juan</option>
                                            <option value="San Luis" <?php echo ($user_data['provincia'] ?? '') === 'San Luis' ? 'selected' : ''; ?>>San Luis</option>
                                            <option value="Santa Cruz" <?php echo ($user_data['provincia'] ?? '') === 'Santa Cruz' ? 'selected' : ''; ?>>Santa Cruz</option>
                                            <option value="Santa Fe" <?php echo ($user_data['provincia'] ?? '') === 'Santa Fe' ? 'selected' : ''; ?>>Santa Fe</option>
                                            <option value="Santiago del Estero" <?php echo ($user_data['provincia'] ?? '') === 'Santiago del Estero' ? 'selected' : ''; ?>>Santiago del Estero</option>
                                            <option value="Tierra del Fuego" <?php echo ($user_data['provincia'] ?? '') === 'Tierra del Fuego' ? 'selected' : ''; ?>>Tierra del Fuego</option>
                                            <option value="Tucumán" <?php echo ($user_data['provincia'] ?? '') === 'Tucumán' ? 'selected' : ''; ?>>Tucumán</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label for="codigo_postal" class="form-label">Código Postal</label>
                                        <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" 
                                               value="<?php echo htmlspecialchars($user_data['codigo_postal'] ?? ''); ?>">
                                    </div>
                                </div>
                                
                                <hr>
                                
                                <h5 class="mb-3"><i class="fas fa-credit-card me-2"></i>Método de Pago</h5>
                                
                                <div class="payment-methods mb-4">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="metodo_pago" id="mercadopago" value="mercadopago" checked>
                                        <label class="form-check-label" for="mercadopago">
                                            <div class="d-flex align-items-center">
                                                <i class="fab fa-cc-mercadopago text-primary me-2 fa-2x"></i>
                                                <div>
                                                    <strong>MercadoPago</strong>
                                                    <small class="d-block text-muted">Tarjetas de débito, transferencias</small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="metodo_pago" id="transferencia" value="transferencia">
                                        <label class="form-check-label" for="transferencia">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-university text-success me-2 fa-2x"></i>
                                                <div>
                                                    <strong>Transferencia Bancaria</strong>
                                                    <small class="d-block text-muted">Te enviaremos los datos bancarios</small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                    
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="metodo_pago" id="efectivo" value="efectivo">
                                        <label class="form-check-label" for="efectivo">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-money-bill-wave text-warning me-2 fa-2x"></i>
                                                <div>
                                                    <strong>Efectivo (Solo CABA/GBA)</strong>
                                                    <small class="d-block text-muted">Pago contra entrega</small>
                                                </div>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="notas" class="form-label">Notas del Pedido (Opcional)</label>
                                    <textarea class="form-control" id="notas" name="notas" rows="2" placeholder="Instrucciones especiales, horarios de entrega, etc."></textarea>
                                </div>
                                
                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" id="terms" required>
                                    <label class="form-check-label" for="terms">
                                        Acepto los <a href="#" onclick="alert('Términos en desarrollo')">Términos y Condiciones</a> y la <a href="#" onclick="alert('Política en desarrollo')">Política de Privacidad</a> *
                                    </label>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- Resumen del Pedido -->
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-shopping-bag me-2"></i>Resumen del Pedido</h5>
                        </div>
                        <div class="card-body">
                            <div class="order-items mb-3">
                                <?php foreach ($cart_items as $item): ?>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-0"><?php echo htmlspecialchars($item['nombre']); ?></h6>
                                            <small class="text-muted">Cantidad: <?php echo $item['cantidad']; ?></small>
                                        </div>
                                        <div class="text-end">
                                            <strong>$<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?></strong>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>$<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-2">
                                <span>Envío:</span>
                                <span><?php echo $costo_envio > 0 ? '$' . number_format($costo_envio, 2) : 'Gratis'; ?></span>
                            </div>
                            
                            <?php if ($subtotal < 100000): ?>
                                <small class="text-muted d-block mb-2">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Envío gratis en compras superiores a $100.000
                                </small>
                            <?php else: ?>
                                <small class="text-success d-block mb-2">
                                    <i class="fas fa-check-circle me-1"></i>
                                    ¡Envío gratis aplicado!
                                </small>
                            <?php endif; ?>
                            
                            <hr>
                            
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong class="text-primary">$<?php echo number_format($total, 2); ?></strong>
                            </div>
                            
                            <button type="button" class="btn btn-primary btn-lg w-100" id="complete-order">
                                <i class="fas fa-lock me-2"></i>Finalizar Pedido
                            </button>
                            
                            <div class="mt-3 text-center">
                                <small class="text-muted">
                                    <i class="fas fa-shield-alt me-1"></i>
                                    Pago seguro y protegido
                                </small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Información de Envío -->
                    <div class="card mt-3">
                        <div class="card-body">
                            <h6><i class="fas fa-truck me-2"></i>Información de Envío</h6>
                            <ul class="list-unstyled small mb-0">
                                <li><i class="fas fa-check text-success me-2"></i>Envío a todo el país</li>
                                <li><i class="fas fa-check text-success me-2"></i>Envío gratis > $100.000</li>
                                <li><i class="fas fa-check text-success me-2"></i>Entrega en 3-5 días hábiles</li>
                                <li><i class="fas fa-check text-success me-2"></i>Seguimiento online</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/dropdown.js"></script>
    <script src="js/cart.js"></script>
    <script>
        document.getElementById('complete-order').addEventListener('click', function() {
            const form = document.getElementById('checkout-form');
            const formData = new FormData(form);
            
            // Validar formulario
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }
            
            // Verificar términos y condiciones
            if (!document.getElementById('terms').checked) {
                alert('Debes aceptar los términos y condiciones');
                return;
            }
            
            // Convertir FormData a objeto
            const data = {};
            formData.forEach((value, key) => {
                data[key] = value;
            });
            
            // Mostrar loading
            const button = this;
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Procesando...';
            button.disabled = true;
            
            // Enviar pedido
            fetch('api/checkout.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    // Manejar diferentes métodos de pago
                    if (result.payment_method === 'mercadopago' && result.mercadopago) {
                        // Redirigir a MercadoPago
                        alert('¡Pedido creado! Redirigiendo a MercadoPago...');
                        
                        // Usar sandbox o production según configuración
                        const payment_url = result.mercadopago.sandbox_init_point || result.mercadopago.init_point;
                        
                        // Guardar información del pedido en localStorage para después
                        localStorage.setItem('pinche_pedido', JSON.stringify({
                            codigo: result.codigo_pedido,
                            total: result.total,
                            fecha: new Date().toISOString()
                        }));
                        
                        // Redirigir a MercadoPago
                        window.location.href = payment_url;
                        
                    } else if (result.payment_method === 'manual' || result.warning) {
                        // Método manual o error con MercadoPago
                        const message = result.warning || `¡Pedido #${result.codigo_pedido} creado exitosamente!`;
                        alert(message + ' Te contactaremos pronto con los datos de pago.');
                        window.location.href = 'pago-exitoso.php?pedido=' + result.codigo_pedido + '&method=manual';
                        
                    } else {
                        // Otros métodos de pago (transferencia, efectivo)
                        alert(`¡Pedido #${result.codigo_pedido} creado exitosamente! Te contactaremos pronto.`);
                        window.location.href = 'pago-exitoso.php?pedido=' + result.codigo_pedido + '&method=' + data.metodo_pago;
                    }
                } else {
                    alert('Error: ' + result.error);
                    button.innerHTML = originalText;
                    button.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al procesar el pedido. Inténtalo nuevamente.');
                button.innerHTML = originalText;
                button.disabled = false;
            });
        });
    </script>
</body>
</html>