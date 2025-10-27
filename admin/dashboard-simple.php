<?php
require_once 'includes/auth.php';
require_once 'includes/database.php';

// Requerir autenticación
$current_user = requireAuth();

$page_title = "Dashboard";

// Obtener estadísticas de la base de datos de manera segura
$stats = [];
$error = null;

try {
    $db = getDB();
    
    // Estadísticas generales con manejo de errores
    try {
        $stmt = $db->query("SELECT COUNT(*) as count FROM categorias");
        $stats['categorias'] = $stmt->fetch()['count'] ?? 0;
    } catch (Exception $e) {
        $stats['categorias'] = 0;
    }
    
    try {
        $stmt = $db->query("SELECT COUNT(*) as count FROM productos WHERE activo = 1");
        $stats['productos'] = $stmt->fetch()['count'] ?? 0;
    } catch (Exception $e) {
        try {
            $stmt = $db->query("SELECT COUNT(*) as count FROM productos");
            $stats['productos'] = $stmt->fetch()['count'] ?? 0;
        } catch (Exception $e2) {
            $stats['productos'] = 0;
        }
    }
    
    try {
        $stmt = $db->query("SELECT COUNT(*) as count FROM pedidos");
        $stats['pedidos'] = $stmt->fetch()['count'] ?? 0;
    } catch (Exception $e) {
        $stats['pedidos'] = 0;
    }
    
    try {
        $stmt = $db->query("SELECT COALESCE(SUM(total), 0) as total FROM pedidos WHERE estado != 'cancelado'");
        $stats['ingresos'] = $stmt->fetch()['total'] ?? 0;
    } catch (Exception $e) {
        try {
            $stmt = $db->query("SELECT COALESCE(SUM(total), 0) as total FROM pedidos");
            $stats['ingresos'] = $stmt->fetch()['total'] ?? 0;
        } catch (Exception $e2) {
            $stats['ingresos'] = 0;
        }
    }
    
    // Obtener últimas categorías
    try {
        $stmt = $db->query("SELECT id, nombre, activo FROM categorias ORDER BY id DESC LIMIT 5");
        $categorias = $stmt->fetchAll() ?? [];
    } catch (Exception $e) {
        $categorias = [];
    }
    
    // Obtener últimos productos
    try {
        $stmt = $db->query("SELECT p.id, p.nombre, p.precio, c.nombre as categoria 
                           FROM productos p 
                           LEFT JOIN categorias c ON p.categoria_id = c.id 
                           ORDER BY p.id DESC LIMIT 5");
        $productos = $stmt->fetchAll() ?? [];
    } catch (Exception $e) {
        try {
            $stmt = $db->query("SELECT id, nombre, precio FROM productos ORDER BY id DESC LIMIT 5");
            $productos = $stmt->fetchAll() ?? [];
        } catch (Exception $e2) {
            $productos = [];
        }
    }
    
    // Obtener últimos pedidos
    try {
        $stmt = $db->query("SELECT id, total, estado, fecha_creacion FROM pedidos ORDER BY id DESC LIMIT 5");
        $pedidos = $stmt->fetchAll() ?? [];
    } catch (Exception $e) {
        $pedidos = [];
    }
    
} catch (Exception $e) {
    $error = $e->getMessage();
    $stats = ['categorias' => 0, 'productos' => 0, 'pedidos' => 0, 'ingresos' => 0];
    $categorias = [];
    $productos = [];
    $pedidos = [];
}

$user = getCurrentUser();

// Include header
include 'includes/admin-header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">Dashboard</h1>
        <p class="text-muted">Bienvenido al panel de administración de Pinche Supplies</p>
    </div>
    <div>
        <span class="badge bg-success">
            <i class="fas fa-user"></i> <?php echo htmlspecialchars($user['username'] ?? 'Admin'); ?>
        </span>
    </div>
</div>

<?php if ($error): ?>
<div class="alert alert-warning">
    <i class="fas fa-exclamation-triangle"></i>
    <strong>Advertencia:</strong> Algunos datos pueden no estar disponibles debido a diferencias en la estructura de la base de datos.
    <br><small>Error: <?php echo htmlspecialchars($error); ?></small>
</div>
<?php endif; ?>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-number"><?php echo number_format($stats['categorias']); ?></div>
                <div class="stat-label">Categorías</div>
            </div>
            <div class="text-primary">
                <i class="fas fa-tags fa-3x"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-number"><?php echo number_format($stats['productos']); ?></div>
                <div class="stat-label">Productos</div>
            </div>
            <div class="text-success">
                <i class="fas fa-box fa-3x"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-number"><?php echo number_format($stats['pedidos']); ?></div>
                <div class="stat-label">Pedidos</div>
            </div>
            <div class="text-info">
                <i class="fas fa-shopping-cart fa-3x"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-number">$<?php echo number_format($stats['ingresos'], 2); ?></div>
                <div class="stat-label">Ingresos</div>
            </div>
            <div class="text-warning">
                <i class="fas fa-dollar-sign fa-3x"></i>
            </div>
        </div>
    </div>
</div>

<!-- Content Grid -->
<div class="row">
    <!-- Últimas Categorías -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-tags"></i> Últimas Categorías
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($categorias)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($categorias as $categoria): ?>
                            <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                                <span><?php echo htmlspecialchars($categoria['nombre']); ?></span>
                                <span class="badge <?php echo ($categoria['activo'] ?? 1) ? 'bg-success' : 'bg-secondary'; ?> rounded-pill">
                                    <?php echo ($categoria['activo'] ?? 1) ? 'Activo' : 'Inactivo'; ?>
                                </span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No hay categorías disponibles</p>
                <?php endif; ?>
                
                <div class="text-center mt-3">
                    <a href="categorias.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Gestionar Categorías
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Últimos Productos -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-box"></i> Últimos Productos
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($productos)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($productos as $producto): ?>
                            <div class="list-group-item border-0 px-0">
                                <div class="d-flex justify-content-between">
                                    <strong><?php echo htmlspecialchars($producto['nombre']); ?></strong>
                                    <span class="text-success">$<?php echo number_format($producto['precio'] ?? 0, 2); ?></span>
                                </div>
                                <?php if (isset($producto['categoria'])): ?>
                                    <small class="text-muted"><?php echo htmlspecialchars($producto['categoria']); ?></small>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No hay productos disponibles</p>
                <?php endif; ?>
                
                <div class="text-center mt-3">
                    <a href="productos.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Gestionar Productos
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Últimos Pedidos -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-shopping-cart"></i> Últimos Pedidos
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($pedidos)): ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($pedidos as $pedido): ?>
                            <div class="list-group-item border-0 px-0">
                                <div class="d-flex justify-content-between">
                                    <strong>#<?php echo htmlspecialchars($pedido['id']); ?></strong>
                                    <span class="text-success">$<?php echo number_format($pedido['total'] ?? 0, 2); ?></span>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">
                                        <?php 
                                        if (isset($pedido['fecha_creacion'])) {
                                            echo date('d/m/Y', strtotime($pedido['fecha_creacion']));
                                        } else {
                                            echo 'Sin fecha';
                                        }
                                        ?>
                                    </small>
                                    <span class="badge bg-primary rounded-pill">
                                        <?php echo htmlspecialchars(ucfirst($pedido['estado'] ?? 'pendiente')); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center">No hay pedidos disponibles</p>
                <?php endif; ?>
                
                <div class="text-center mt-3">
                    <a href="pedidos.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Gestionar Pedidos
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-bolt"></i> Acciones Rápidas
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 text-center mb-3">
                <a href="productos.php" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-plus-circle fa-2x d-block mb-2"></i>
                    Nuevo Producto
                </a>
            </div>
            <div class="col-md-3 text-center mb-3">
                <a href="categorias.php" class="btn btn-success btn-lg w-100">
                    <i class="fas fa-tags fa-2x d-block mb-2"></i>
                    Nueva Categoría
                </a>
            </div>
            <div class="col-md-3 text-center mb-3">
                <a href="reportes.php" class="btn btn-info btn-lg w-100">
                    <i class="fas fa-chart-line fa-2x d-block mb-2"></i>
                    Ver Reportes
                </a>
            </div>
            <div class="col-md-3 text-center mb-3">
                <a href="backup.php" class="btn btn-warning btn-lg w-100">
                    <i class="fas fa-download fa-2x d-block mb-2"></i>
                    Backup DB
                </a>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
include 'includes/admin-footer.php';
?>