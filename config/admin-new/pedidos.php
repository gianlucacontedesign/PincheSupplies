<?php
require_once 'includes/auth-simple.php';
require_once 'includes/database.php';

// Requerir autenticación
requireAuth();

$page_title = "Gestión de Pedidos";
$message = '';
$error = '';

// Actualizar estado del pedido
if (isset($_POST['update_status'])) {
    $pedido_id = intval($_POST['pedido_id']);
    $nuevo_estado = $_POST['estado'];
    
    $estados_validos = ['pendiente', 'procesando', 'enviado', 'entregado', 'cancelado'];
    
    if (in_array($nuevo_estado, $estados_validos)) {
        try {
            $db = getDB();
            $stmt = $db->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
            $stmt->execute([$nuevo_estado, $pedido_id]);
            $message = 'Estado del pedido actualizado exitosamente';
        } catch (Exception $e) {
            $error = 'Error al actualizar estado: ' . $e->getMessage();
        }
    } else {
        $error = 'Estado no válido';
    }
}

// Obtener pedidos
$pedidos = [];
$stats = [];
$filtro_estado = $_GET['estado'] ?? '';

try {
    $db = getDB();
    
    // Estadísticas
    $stmt = $db->query("SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) as pendientes,
        SUM(CASE WHEN estado = 'procesando' THEN 1 ELSE 0 END) as procesando,
        SUM(CASE WHEN estado = 'enviado' THEN 1 ELSE 0 END) as enviados,
        SUM(CASE WHEN estado = 'entregado' THEN 1 ELSE 0 END) as entregados,
        SUM(CASE WHEN estado = 'cancelado' THEN 1 ELSE 0 END) as cancelados,
        SUM(CASE WHEN estado != 'cancelado' THEN total ELSE 0 END) as ingresos
        FROM pedidos");
    $stats = $stmt->fetch();
    
    // Obtener pedidos con filtro
    $sql = "SELECT * FROM pedidos";
    $params = [];
    
    if ($filtro_estado) {
        $sql .= " WHERE estado = ?";
        $params[] = $filtro_estado;
    }
    
    $sql .= " ORDER BY fecha_creacion DESC";
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $pedidos = $stmt->fetchAll();
    
} catch (Exception $e) {
    $error = 'Error al cargar pedidos: ' . $e->getMessage();
}

// Include header
include 'includes/admin-header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">
            <i class="fas fa-shopping-cart"></i> Gestión de Pedidos
        </h1>
        <p class="text-muted">Administra todos los pedidos del sistema</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="dashboard-simple.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Pedidos</li>
        </ol>
    </nav>
</div>

<!-- Messages -->
<?php if ($message): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Stats Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-number"><?php echo $stats['total'] ?? 0; ?></div>
                <div class="stat-label">Total Pedidos</div>
            </div>
            <div class="text-primary">
                <i class="fas fa-shopping-cart fa-2x"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-number"><?php echo $stats['pendientes'] ?? 0; ?></div>
                <div class="stat-label">Pendientes</div>
            </div>
            <div class="text-warning">
                <i class="fas fa-clock fa-2x"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-number"><?php echo $stats['entregados'] ?? 0; ?></div>
                <div class="stat-label">Entregados</div>
            </div>
            <div class="text-success">
                <i class="fas fa-check-circle fa-2x"></i>
            </div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <div class="stat-number">$<?php echo number_format($stats['ingresos'] ?? 0, 2); ?></div>
                <div class="stat-label">Ingresos Totales</div>
            </div>
            <div class="text-info">
                <i class="fas fa-dollar-sign fa-2x"></i>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-filter"></i> Filtros
        </h5>
    </div>
    <div class="card-body">
        <div class="row align-items-end">
            <div class="col-md-4">
                <label for="filtro_estado" class="form-label">Filtrar por Estado</label>
                <select id="filtro_estado" class="form-select" onchange="filtrarPorEstado(this.value)">
                    <option value="">Todos los estados</option>
                    <option value="pendiente" <?php echo $filtro_estado === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                    <option value="procesando" <?php echo $filtro_estado === 'procesando' ? 'selected' : ''; ?>>Procesando</option>
                    <option value="enviado" <?php echo $filtro_estado === 'enviado' ? 'selected' : ''; ?>>Enviado</option>
                    <option value="entregado" <?php echo $filtro_estado === 'entregado' ? 'selected' : ''; ?>>Entregado</option>
                    <option value="cancelado" <?php echo $filtro_estado === 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                </select>
            </div>
            <div class="col-md-4">
                <a href="pedidos.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Limpiar Filtros
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-list"></i> Lista de Pedidos
            <?php if ($filtro_estado): ?>
                <span class="badge bg-primary"><?php echo ucfirst($filtro_estado); ?></span>
            <?php endif; ?>
        </h5>
        <span class="badge bg-primary"><?php echo count($pedidos); ?> pedidos</span>
    </div>
    <div class="card-body">
        <?php if (!empty($pedidos)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pedidos as $pedido): ?>
                            <tr>
                                <td><strong>#<?php echo htmlspecialchars($pedido['id']); ?></strong></td>
                                <td>
                                    <?php if (!empty($pedido['cliente_nombre'])): ?>
                                        <strong><?php echo htmlspecialchars($pedido['cliente_nombre']); ?></strong><br>
                                        <small class="text-muted"><?php echo htmlspecialchars($pedido['cliente_email'] ?? ''); ?></small>
                                    <?php else: ?>
                                        <span class="text-muted">Cliente no especificado</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong class="text-success">$<?php echo number_format($pedido['total'] ?? 0, 2); ?></strong>
                                </td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="pedido_id" value="<?php echo $pedido['id']; ?>">
                                        <select name="estado" class="form-select form-select-sm" 
                                                onchange="if(confirm('¿Cambiar el estado del pedido?')) this.form.submit();">
                                            <option value="pendiente" <?php echo ($pedido['estado'] ?? '') === 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                                            <option value="procesando" <?php echo ($pedido['estado'] ?? '') === 'procesando' ? 'selected' : ''; ?>>Procesando</option>
                                            <option value="enviado" <?php echo ($pedido['estado'] ?? '') === 'enviado' ? 'selected' : ''; ?>>Enviado</option>
                                            <option value="entregado" <?php echo ($pedido['estado'] ?? '') === 'entregado' ? 'selected' : ''; ?>>Entregado</option>
                                            <option value="cancelado" <?php echo ($pedido['estado'] ?? '') === 'cancelado' ? 'selected' : ''; ?>>Cancelado</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td>
                                    <?php 
                                    if (!empty($pedido['fecha_creacion'])) {
                                        echo date('d/m/Y H:i', strtotime($pedido['fecha_creacion']));
                                    } else {
                                        echo '<span class="text-muted">Sin fecha</span>';
                                    }
                                    ?>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary" title="Ver Detalles" 
                                                onclick="verDetalles(<?php echo $pedido['id']; ?>)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button class="btn btn-outline-secondary" title="Imprimir" 
                                                onclick="imprimirPedido(<?php echo $pedido['id']; ?>)">
                                            <i class="fas fa-print"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                <p class="text-muted">No hay pedidos 
                    <?php echo $filtro_estado ? "con estado '$filtro_estado'" : 'disponibles'; ?>.
                </p>
                <?php if ($filtro_estado): ?>
                    <a href="pedidos.php" class="btn btn-primary">Ver Todos los Pedidos</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Scripts adicionales -->
<script>
function filtrarPorEstado(estado) {
    if (estado) {
        window.location.href = 'pedidos.php?estado=' + encodeURIComponent(estado);
    } else {
        window.location.href = 'pedidos.php';
    }
}

function verDetalles(pedidoId) {
    // Aquí se puede implementar un modal o redirección para ver detalles
    alert('Ver detalles del pedido #' + pedidoId + '\n(Funcionalidad pendiente de implementar)');
}

function imprimirPedido(pedidoId) {
    // Aquí se puede implementar la funcionalidad de impresión
    alert('Imprimir pedido #' + pedidoId + '\n(Funcionalidad pendiente de implementar)');
}
</script>

<?php
// Include footer
include 'includes/admin-footer.php';
?>