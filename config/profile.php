<?php
session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Verificar si el usuario está logueado
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php?redirect=profile');
    exit();
}

$database = new Database();
$db = $database->getConnection();

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Obtener datos del usuario
try {
    $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
        header('Location: logout.php');
        exit();
    }
} catch (PDOException $e) {
    $error_message = "Error al cargar el perfil";
}

// Procesar formulario de actualización
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $direccion = trim($_POST['direccion']);
    $ciudad = trim($_POST['ciudad']);
    $provincia = trim($_POST['provincia']);
    $codigo_postal = trim($_POST['codigo_postal']);
    
    // Validación básica
    if (empty($nombre) || empty($apellido) || empty($email)) {
        $error_message = "Nombre, apellido y email son obligatorios";
    } else {
        try {
            // Verificar si el email ya existe para otro usuario
            $stmt = $db->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user_id]);
            
            if ($stmt->fetchColumn()) {
                $error_message = "El email ya está en uso por otro usuario";
            } else {
                // Actualizar datos
                $stmt = $db->prepare("
                    UPDATE usuarios SET 
                    nombre = ?, apellido = ?, email = ?, telefono = ?, 
                    direccion = ?, ciudad = ?, provincia = ?, codigo_postal = ?
                    WHERE id = ?
                ");
                
                $stmt->execute([
                    $nombre, $apellido, $email, $telefono,
                    $direccion, $ciudad, $provincia, $codigo_postal,
                    $user_id
                ]);
                
                // Actualizar datos en la sesión
                $_SESSION['user_name'] = $nombre;
                $_SESSION['user_email'] = $email;
                
                // Recargar datos del usuario
                $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = ?");
                $stmt->execute([$user_id]);
                $user = $stmt->fetch(PDO::FETCH_ASSOC);
                
                $success_message = "Perfil actualizado correctamente";
            }
        } catch (PDOException $e) {
            $error_message = "Error al actualizar el perfil";
        }
    }
}

// Obtener historial de pedidos (últimos 5)
try {
    $stmt = $db->prepare("
        SELECT p.*, COUNT(pd.id) as total_items 
        FROM pedidos p 
        LEFT JOIN pedido_detalles pd ON p.id = pd.pedido_id 
        WHERE p.usuario_id = ? 
        GROUP BY p.id 
        ORDER BY p.fecha_pedido DESC 
        LIMIT 5
    ");
    $stmt->execute([$user_id]);
    $recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $recent_orders = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - Pinche Supplies</title>
    <meta name="description" content="Gestiona tu perfil y revisa tus pedidos en Pinche Supplies">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main-rosamonkey.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="py-5">
        <div class="container">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-md-3 mb-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <div class="user-avatar mb-3">
                                <i class="fas fa-user-circle text-primary" style="font-size: 4rem;"></i>
                            </div>
                            <h5 class="card-title"><?php echo htmlspecialchars($user['nombre'] . ' ' . $user['apellido']); ?></h5>
                            <p class="text-muted small"><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                    </div>
                    
                    <div class="list-group mt-3">
                        <a href="#profile-info" class="list-group-item list-group-item-action active" data-bs-toggle="pill">
                            <i class="fas fa-user me-2"></i>Información Personal
                        </a>
                        <a href="#order-history" class="list-group-item list-group-item-action" data-bs-toggle="pill">
                            <i class="fas fa-shopping-bag me-2"></i>Mis Pedidos
                        </a>
                        <a href="#account-settings" class="list-group-item list-group-item-action" data-bs-toggle="pill">
                            <i class="fas fa-cog me-2"></i>Configuración
                        </a>
                        <a href="logout.php" class="list-group-item list-group-item-action text-danger">
                            <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                        </a>
                    </div>
                </div>
                
                <!-- Main Content -->
                <div class="col-md-9">
                    <!-- Mensajes -->
                    <?php if ($success_message): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_message; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <div class="tab-content">
                        <!-- Información Personal -->
                        <div class="tab-pane fade show active" id="profile-info">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Información Personal</h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="nombre" class="form-label">Nombre *</label>
                                                <input type="text" class="form-control" id="nombre" name="nombre" 
                                                       value="<?php echo htmlspecialchars($user['nombre']); ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="apellido" class="form-label">Apellido *</label>
                                                <input type="text" class="form-control" id="apellido" name="apellido" 
                                                       value="<?php echo htmlspecialchars($user['apellido']); ?>" required>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="email" class="form-label">Email *</label>
                                                <input type="email" class="form-control" id="email" name="email" 
                                                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="telefono" class="form-label">Teléfono</label>
                                                <input type="tel" class="form-control" id="telefono" name="telefono" 
                                                       value="<?php echo htmlspecialchars($user['telefono'] ?? ''); ?>">
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="direccion" class="form-label">Dirección</label>
                                            <textarea class="form-control" id="direccion" name="direccion" rows="2"><?php echo htmlspecialchars($user['direccion'] ?? ''); ?></textarea>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <label for="ciudad" class="form-label">Ciudad</label>
                                                <input type="text" class="form-control" id="ciudad" name="ciudad" 
                                                       value="<?php echo htmlspecialchars($user['ciudad'] ?? ''); ?>">
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="provincia" class="form-label">Provincia</label>
                                                <input type="text" class="form-control" id="provincia" name="provincia" 
                                                       value="<?php echo htmlspecialchars($user['provincia'] ?? ''); ?>">
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <label for="codigo_postal" class="form-label">Código Postal</label>
                                                <input type="text" class="form-control" id="codigo_postal" name="codigo_postal" 
                                                       value="<?php echo htmlspecialchars($user['codigo_postal'] ?? ''); ?>">
                                            </div>
                                        </div>
                                        
                                        <button type="submit" name="update_profile" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i>Guardar Cambios
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Historial de Pedidos -->
                        <div class="tab-pane fade" id="order-history">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-shopping-bag me-2"></i>Mis Pedidos Recientes</h5>
                                </div>
                                <div class="card-body">
                                    <?php if (empty($recent_orders)): ?>
                                        <div class="text-center py-4">
                                            <i class="fas fa-shopping-bag text-muted" style="font-size: 3rem;"></i>
                                            <h5 class="mt-3 text-muted">No tienes pedidos aún</h5>
                                            <p class="text-muted">¿Por qué no echas un vistazo a nuestros productos?</p>
                                            <a href="productos.php" class="btn btn-primary">
                                                <i class="fas fa-shopping-cart me-2"></i>Ver Productos
                                            </a>
                                        </div>
                                    <?php else: ?>
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Código</th>
                                                        <th>Fecha</th>
                                                        <th>Items</th>
                                                        <th>Total</th>
                                                        <th>Estado</th>
                                                        <th>Acciones</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach ($recent_orders as $order): ?>
                                                        <tr>
                                                            <td><strong><?php echo htmlspecialchars($order['codigo_pedido']); ?></strong></td>
                                                            <td><?php echo date('d/m/Y', strtotime($order['fecha_pedido'])); ?></td>
                                                            <td><span class="badge bg-secondary"><?php echo $order['total_items']; ?> items</span></td>
                                                            <td><strong>$<?php echo number_format($order['total'], 2); ?></strong></td>
                                                            <td>
                                                                <?php
                                                                $estado_class = [
                                                                    'pendiente' => 'warning',
                                                                    'confirmado' => 'info',
                                                                    'preparando' => 'primary',
                                                                    'enviado' => 'success',
                                                                    'entregado' => 'success',
                                                                    'cancelado' => 'danger'
                                                                ];
                                                                $class = $estado_class[$order['estado']] ?? 'secondary';
                                                                ?>
                                                                <span class="badge bg-<?php echo $class; ?>">
                                                                    <?php echo ucfirst($order['estado']); ?>
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <button class="btn btn-sm btn-outline-primary" 
                                                                        onclick="alert('Funcionalidad en desarrollo')">
                                                                    <i class="fas fa-eye"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Configuración -->
                        <div class="tab-pane fade" id="account-settings">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="fas fa-cog me-2"></i>Configuración de Cuenta</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <h6><i class="fas fa-shield-alt me-2"></i>Seguridad</h6>
                                            <p class="text-muted small">Gestiona la seguridad de tu cuenta</p>
                                            <button class="btn btn-outline-warning btn-sm" onclick="alert('Funcionalidad en desarrollo')">
                                                <i class="fas fa-key me-1"></i>Cambiar Contraseña
                                            </button>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <h6><i class="fas fa-bell me-2"></i>Notificaciones</h6>
                                            <p class="text-muted small">Configura cómo recibir notificaciones</p>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="email-notifications" checked>
                                                <label class="form-check-label" for="email-notifications">
                                                    Notificaciones por email
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="whatsapp-notifications">
                                                <label class="form-check-label" for="whatsapp-notifications">
                                                    Notificaciones por WhatsApp
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h6 class="text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Zona Peligrosa</h6>
                                            <p class="text-muted small">Estas acciones son irreversibles</p>
                                            <button class="btn btn-outline-danger btn-sm" onclick="alert('Funcionalidad en desarrollo')">
                                                <i class="fas fa-trash me-1"></i>Eliminar Cuenta
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/dropdown.js"></script>
</body>
</html>