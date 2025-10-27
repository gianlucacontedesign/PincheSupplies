<?php
require_once 'includes/auth-simple.php';
require_once 'includes/database.php';

// Requerir autenticación
requireAuth();

$page_title = "Gestión de Categorías";
$message = '';
$error = '';

// Procesar formulario
if ($_POST) {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $activo = isset($_POST['activo']) ? 1 : 0;
    
    if (empty($nombre)) {
        $error = 'El nombre de la categoría es obligatorio';
    } else {
        try {
            $db = getDB();
            
            if (isset($_POST['action']) && $_POST['action'] === 'edit' && isset($_POST['id'])) {
                // Editar categoría
                $stmt = $db->prepare("UPDATE categorias SET nombre = ?, descripcion = ?, activo = ? WHERE id = ?");
                $stmt->execute([$nombre, $descripcion, $activo, $_POST['id']]);
                $message = 'Categoría actualizada exitosamente';
            } else {
                // Crear nueva categoría
                $stmt = $db->prepare("INSERT INTO categorias (nombre, descripcion, activo) VALUES (?, ?, ?)");
                $stmt->execute([$nombre, $descripcion, $activo]);
                $message = 'Categoría creada exitosamente';
            }
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}

// Eliminar categoría
if (isset($_GET['delete'])) {
    try {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM categorias WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $message = 'Categoría eliminada exitosamente';
    } catch (Exception $e) {
        $error = 'Error al eliminar: ' . $e->getMessage();
    }
}

// Obtener todas las categorías
$categorias = [];
$editando = null;

try {
    $db = getDB();
    $stmt = $db->query("SELECT * FROM categorias ORDER BY id DESC");
    $categorias = $stmt->fetchAll();
    
    // Si estamos editando, obtener la categoría
    if (isset($_GET['edit'])) {
        $stmt = $db->prepare("SELECT * FROM categorias WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $editando = $stmt->fetch();
    }
} catch (Exception $e) {
    $error = 'Error al cargar categorías: ' . $e->getMessage();
}

// Include header
include 'includes/admin-header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">
            <i class="fas fa-tags"></i> Gestión de Categorías
        </h1>
        <p class="text-muted">Administra las categorías de productos</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="dashboard-simple.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Categorías</li>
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

<!-- Form Card -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-<?php echo $editando ? 'edit' : 'plus'; ?>"></i> 
            <?php echo $editando ? 'Editar Categoría' : 'Nueva Categoría'; ?>
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" class="row g-3">
            <?php if ($editando): ?>
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" value="<?php echo $editando['id']; ?>">
            <?php endif; ?>
            
            <div class="col-md-6">
                <label for="nombre" class="form-label">Nombre *</label>
                <input type="text" class="form-control" id="nombre" name="nombre" 
                       value="<?php echo htmlspecialchars($editando['nombre'] ?? ''); ?>" required>
            </div>
            
            <div class="col-md-6">
                <label for="descripcion" class="form-label">Descripción</label>
                <input type="text" class="form-control" id="descripcion" name="descripcion" 
                       value="<?php echo htmlspecialchars($editando['descripcion'] ?? ''); ?>">
            </div>
            
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="activo" name="activo" 
                           <?php echo (!$editando || ($editando['activo'] ?? 1)) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="activo">
                        Categoría activa
                    </label>
                </div>
            </div>
            
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?php echo $editando ? 'Actualizar' : 'Crear'; ?> Categoría
                </button>
                
                <?php if ($editando): ?>
                    <a href="categorias.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Categories Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-list"></i> Lista de Categorías
        </h5>
        <span class="badge bg-primary"><?php echo count($categorias); ?> categorías</span>
    </div>
    <div class="card-body">
        <?php if (!empty($categorias)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categorias as $categoria): ?>
                            <tr <?php echo ($editando && $editando['id'] == $categoria['id']) ? 'class="table-warning"' : ''; ?>>
                                <td><?php echo htmlspecialchars($categoria['id']); ?></td>
                                <td>
                                    <strong><?php echo htmlspecialchars($categoria['nombre']); ?></strong>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($categoria['descripcion'] ?? ''); ?>
                                </td>
                                <td>
                                    <span class="badge <?php echo ($categoria['activo'] ?? 1) ? 'bg-success' : 'bg-secondary'; ?>">
                                        <?php echo ($categoria['activo'] ?? 1) ? 'Activa' : 'Inactiva'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="?edit=<?php echo $categoria['id']; ?>" 
                                           class="btn btn-outline-primary" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?delete=<?php echo $categoria['id']; ?>" 
                                           class="btn btn-outline-danger" title="Eliminar"
                                           onclick="return confirm('¿Estás seguro de eliminar esta categoría?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                <p class="text-muted">No hay categorías creadas aún.</p>
                <p class="text-muted">¡Crea tu primera categoría usando el formulario de arriba!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// Include footer
include 'includes/admin-footer.php';
?>