<?php
require_once 'includes/auth-simple.php';
require_once 'includes/database.php';

// Requerir autenticación
requireAuth();

$page_title = "Gestión de Categorías y Subcategorías";
$message = '';
$error = '';

// Procesar formulario
if ($_POST) {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $parent_id = !empty($_POST['parent_id']) ? $_POST['parent_id'] : null;
    $orden = intval($_POST['orden'] ?? 0);
    $activo = isset($_POST['activo']) ? 1 : 0;
    
    if (empty($nombre)) {
        $error = 'El nombre de la categoría es obligatorio';
    } else {
        try {
            $db = getDB();
            
            if (isset($_POST['action']) && $_POST['action'] === 'edit' && isset($_POST['id'])) {
                // Editar categoría
                $stmt = $db->prepare("UPDATE categorias SET nombre = ?, descripcion = ?, parent_id = ?, orden = ?, activo = ? WHERE id = ?");
                $stmt->execute([$nombre, $descripcion, $parent_id, $orden, $activo, $_POST['id']]);
                $message = 'Categoría actualizada exitosamente';
            } else {
                // Crear nueva categoría
                $stmt = $db->prepare("INSERT INTO categorias (nombre, descripcion, parent_id, orden, activo) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$nombre, $descripcion, $parent_id, $orden, $activo]);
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
        
        // Verificar si tiene subcategorías
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM categorias WHERE parent_id = ?");
        $stmt->execute([$_GET['delete']]);
        $tieneSubcategorias = $stmt->fetch()['total'] > 0;
        
        // Verificar si tiene productos
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM productos WHERE categoria_id = ?");
        $stmt->execute([$_GET['delete']]);
        $tieneProductos = $stmt->fetch()['total'] > 0;
        
        if ($tieneSubcategorias) {
            $error = 'No se puede eliminar la categoría porque tiene subcategorías asociadas';
        } elseif ($tieneProductos) {
            $error = 'No se puede eliminar la categoría porque tiene productos asociados';
        } else {
            $stmt = $db->prepare("DELETE FROM categorias WHERE id = ?");
            $stmt->execute([$_GET['delete']]);
            $message = 'Categoría eliminada exitosamente';
        }
    } catch (Exception $e) {
        $error = 'Error al eliminar: ' . $e->getMessage();
    }
}

// Obtener todas las categorías usando la vista jerárquica
$categorias = [];
$categorias_principales = [];
$editando = null;

try {
    $db = getDB();
    
    // Verificar si existe la vista, si no usar consulta manual
    try {
        $stmt = $db->query("SELECT * FROM vista_categorias_completa ORDER BY COALESCE(parent_id, id), orden, nombre");
        $categorias = $stmt->fetchAll();
    } catch (Exception $e) {
        // Si la vista no existe, usar consulta manual
        $stmt = $db->query("SELECT c.*, 
                                  CASE 
                                      WHEN c.parent_id IS NULL THEN c.nombre
                                      ELSE CONCAT(p.nombre, ' > ', c.nombre)
                                  END as nombre_completo,
                                  CASE 
                                      WHEN c.parent_id IS NULL THEN 'principal'
                                      ELSE 'subcategoria'
                                  END as tipo,
                                  p.nombre as categoria_padre,
                                  (SELECT COUNT(*) FROM productos WHERE categoria_id = c.id) as total_productos
                           FROM categorias c
                           LEFT JOIN categorias p ON c.parent_id = p.id
                           ORDER BY COALESCE(c.parent_id, c.id), c.orden, c.nombre");
        $categorias = $stmt->fetchAll();
    }
    
    // Obtener solo categorías principales para el selector
    $stmt = $db->query("SELECT id, nombre FROM categorias WHERE parent_id IS NULL ORDER BY orden, nombre");
    $categorias_principales = $stmt->fetchAll();
    
    // Si estamos editando, obtener la categoría
    if (isset($_GET['edit'])) {
        $stmt = $db->prepare("SELECT * FROM categorias WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $editando = $stmt->fetch();
    }
} catch (Exception $e) {
    $error = 'Error al cargar categorías: ' . $e->getMessage();
}

// Función para organizar categorías en árbol
function organizarEnArbol($categorias) {
    $arbol = [];
    foreach ($categorias as $categoria) {
        if ($categoria['parent_id'] === null) {
            $categoria['subcategorias'] = array_filter($categorias, function($sub) use ($categoria) {
                return $sub['parent_id'] == $categoria['id'];
            });
            $arbol[] = $categoria;
        }
    }
    return $arbol;
}

$arbol_categorias = organizarEnArbol($categorias);

// Include header
include 'includes/admin-header.php';
?>

<style>
.categoria-principal { 
    background-color: #f8f9fa; 
    border-left: 4px solid #007bff; 
}
.subcategoria { 
    background-color: #fff; 
    border-left: 4px solid #28a745; 
    margin-left: 20px; 
}
.tree-view {
    font-family: 'Courier New', monospace;
}
.tree-item {
    padding: 8px 12px;
    border-radius: 6px;
    margin: 2px 0;
}
.badge-productos {
    font-size: 0.75em;
}
</style>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">
            <i class="fas fa-sitemap"></i> Gestión de Categorías y Subcategorías
        </h1>
        <p class="text-muted">Administra las categorías principales y subcategorías de productos</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="dashboard-simple.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Categorías</li>
        </ol>
    </nav>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-layer-group fa-2x text-primary mb-2"></i>
                <h5 class="card-title"><?php echo count(array_filter($categorias, function($c) { return $c['parent_id'] === null; })); ?></h5>
                <p class="card-text text-muted">Categorías Principales</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-tags fa-2x text-success mb-2"></i>
                <h5 class="card-title"><?php echo count(array_filter($categorias, function($c) { return $c['parent_id'] !== null; })); ?></h5>
                <p class="card-text text-muted">Subcategorías</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-boxes fa-2x text-warning mb-2"></i>
                <h5 class="card-title"><?php echo array_sum(array_column($categorias, 'total_productos')); ?></h5>
                <p class="card-text text-muted">Total Productos</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-chart-line fa-2x text-info mb-2"></i>
                <h5 class="card-title"><?php echo count($categorias); ?></h5>
                <p class="card-text text-muted">Total Categorías</p>
            </div>
        </div>
    </div>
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

<div class="row">
    <!-- Form Card -->
    <div class="col-md-5">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-<?php echo $editando ? 'edit' : 'plus'; ?>"></i> 
                    <?php echo $editando ? 'Editar Categoría' : 'Nueva Categoría'; ?>
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" class="g-3">
                    <?php if ($editando): ?>
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" value="<?php echo $editando['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre *</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" 
                               value="<?php echo htmlspecialchars($editando['nombre'] ?? ''); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="2"><?php echo htmlspecialchars($editando['descripcion'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="parent_id" class="form-label">Categoría Padre</label>
                        <select class="form-select" id="parent_id" name="parent_id">
                            <option value="">-- Categoría Principal --</option>
                            <?php foreach ($categorias_principales as $cat_principal): ?>
                                <option value="<?php echo $cat_principal['id']; ?>" 
                                        <?php echo ($editando && $editando['parent_id'] == $cat_principal['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat_principal['nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text">Déjalo vacío para crear una categoría principal</div>
                    </div>
                    
                    <div class="row">
                        <div class="col-6">
                            <label for="orden" class="form-label">Orden</label>
                            <input type="number" class="form-control" id="orden" name="orden" 
                                   value="<?php echo $editando['orden'] ?? 0; ?>" min="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Estado</label>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="activo" name="activo" 
                                       <?php echo (!$editando || ($editando['activo'] ?? 1)) ? 'checked' : ''; ?>>
                                <label class="form-check-label" for="activo">
                                    Categoría activa
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4">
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
        
        <!-- Ayuda -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-question-circle"></i> Ayuda</h6>
            </div>
            <div class="card-body">
                <small class="text-muted">
                    <strong>Categorías Principales:</strong> Para crear una categoría principal, deja vacío el campo "Categoría Padre".<br><br>
                    <strong>Subcategorías:</strong> Para crear una subcategoría, selecciona una categoría principal en "Categoría Padre".<br><br>
                    <strong>Orden:</strong> Las categorías se ordenan por este número de menor a mayor.
                </small>
            </div>
        </div>
    </div>
    
    <!-- Tree View -->
    <div class="col-md-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-sitemap"></i> Vista Jerárquica
                </h5>
                <span class="badge bg-primary"><?php echo count($categorias); ?> categorías</span>
            </div>
            <div class="card-body">
                <?php if (!empty($arbol_categorias)): ?>
                    <div class="tree-view">
                        <?php foreach ($arbol_categorias as $categoria): ?>
                            <div class="tree-item categoria-principal mb-3 <?php echo ($editando && $editando['id'] == $categoria['id']) ? 'border border-warning' : ''; ?>">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <i class="fas fa-folder"></i>
                                        <strong><?php echo htmlspecialchars($categoria['nombre']); ?></strong>
                                        
                                        <?php if ($categoria['total_productos'] > 0): ?>
                                            <span class="badge bg-info badge-productos ms-2"><?php echo $categoria['total_productos']; ?> productos</span>
                                        <?php endif; ?>
                                        
                                        <?php if (!$categoria['activo']): ?>
                                            <span class="badge bg-secondary ms-1">Inactiva</span>
                                        <?php endif; ?>
                                        
                                        <?php if ($categoria['descripcion']): ?>
                                            <br><small class="text-muted"><?php echo htmlspecialchars($categoria['descripcion']); ?></small>
                                        <?php endif; ?>
                                    </div>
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
                                </div>
                                
                                <!-- Subcategorías -->
                                <?php if (!empty($categoria['subcategorias'])): ?>
                                    <?php foreach ($categoria['subcategorias'] as $subcategoria): ?>
                                        <div class="tree-item subcategoria mt-2 <?php echo ($editando && $editando['id'] == $subcategoria['id']) ? 'border border-warning' : ''; ?>">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <i class="fas fa-folder-open"></i>
                                                    <?php echo htmlspecialchars($subcategoria['nombre']); ?>
                                                    
                                                    <?php if ($subcategoria['total_productos'] > 0): ?>
                                                        <span class="badge bg-success badge-productos ms-2"><?php echo $subcategoria['total_productos']; ?> productos</span>
                                                    <?php endif; ?>
                                                    
                                                    <?php if (!$subcategoria['activo']): ?>
                                                        <span class="badge bg-secondary ms-1">Inactiva</span>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($subcategoria['descripcion']): ?>
                                                        <br><small class="text-muted"><?php echo htmlspecialchars($subcategoria['descripcion']); ?></small>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="?edit=<?php echo $subcategoria['id']; ?>" 
                                                       class="btn btn-outline-primary" title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="?delete=<?php echo $subcategoria['id']; ?>" 
                                                       class="btn btn-outline-danger" title="Eliminar"
                                                       onclick="return confirm('¿Estás seguro de eliminar esta subcategoría?')">
                                                        <i class="fas fa-trash"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <i class="fas fa-sitemap fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No hay categorías creadas aún.</p>
                        <p class="text-muted">¡Crea tu primera categoría usando el formulario!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-bolt"></i> Acciones Rápidas</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="productos.php" class="btn btn-outline-primary">
                        <i class="fas fa-boxes"></i> Gestionar Productos
                    </a>
                    <a href="../migrar-subcategorias.php" class="btn btn-outline-warning">
                        <i class="fas fa-database"></i> Migrar Base de Datos
                    </a>
                    <a href="../verificacion-final-subcategorias.php" class="btn btn-outline-success">
                        <i class="fas fa-check-circle"></i> Verificar Sistema
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
include 'includes/admin-footer.php';
?>