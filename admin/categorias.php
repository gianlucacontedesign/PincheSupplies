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

// Eliminar múltiples categorías
if (isset($_POST['delete_multiple']) && !empty($_POST['selected_categories'])) {
    try {
        $db = getDB();
        $selected_ids = $_POST['selected_categories'];
        $deleted_count = 0;
        $errors = [];
        
        foreach ($selected_ids as $id) {
            // Verificar si tiene subcategorías
            $stmt = $db->prepare("SELECT COUNT(*) as total FROM categorias WHERE parent_id = ?");
            $stmt->execute([$id]);
            $tieneSubcategorias = $stmt->fetch()['total'] > 0;
            
            // Verificar si tiene productos
            $stmt = $db->prepare("SELECT COUNT(*) as total FROM productos WHERE categoria_id = ?");
            $stmt->execute([$id]);
            $tieneProductos = $stmt->fetch()['total'] > 0;
            
            // Obtener nombre de la categoría para el error
            $stmt = $db->prepare("SELECT nombre FROM categorias WHERE id = ?");
            $stmt->execute([$id]);
            $nombre = $stmt->fetch()['nombre'] ?? 'ID ' . $id;
            
            if ($tieneSubcategorias) {
                $errors[] = "\"$nombre\" tiene subcategorías asociadas";
            } elseif ($tieneProductos) {
                $errors[] = "\"$nombre\" tiene productos asociados";
            } else {
                $stmt = $db->prepare("DELETE FROM categorias WHERE id = ?");
                $stmt->execute([$id]);
                $deleted_count++;
            }
        }
        
        if ($deleted_count > 0) {
            $message = "Se eliminaron $deleted_count categoría(s) exitosamente";
        }
        
        if (!empty($errors)) {
            $error = 'No se pudieron eliminar algunas categorías: ' . implode(', ', $errors);
        }
        
    } catch (Exception $e) {
        $error = 'Error al eliminar categorías: ' . $e->getMessage();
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
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-left: 5px solid #007bff; 
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-bottom: 15px;
}
.subcategoria { 
    background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
    border-left: 4px solid #28a745; 
    margin-left: 30px;
    margin-top: 8px;
    border-radius: 6px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
}
.tree-view {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}
.tree-item {
    padding: 12px 16px;
    border-radius: 8px;
    margin: 4px 0;
    transition: all 0.3s ease;
}
.tree-item:hover {
    transform: translateX(3px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}
.badge-productos {
    font-size: 0.75em;
    padding: 4px 8px;
}
.categoria-title {
    font-size: 1.1em;
    font-weight: 600;
    color: #343a40;
    display: flex;
    align-items: center;
    gap: 8px;
}
.subcategoria-title {
    font-size: 0.95em;
    font-weight: 500;
    color: #495057;
    display: flex;
    align-items: center;
    gap: 6px;
}
.categoria-icon {
    width: 20px;
    height: 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #007bff;
    color: white;
    border-radius: 4px;
    font-size: 0.8em;
}
.subcategoria-icon {
    width: 18px;
    height: 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #28a745;
    color: white;
    border-radius: 3px;
    font-size: 0.7em;
}
.menu-structure {
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 0;
    overflow: hidden;
}
.breadcrumb-style {
    color: #6c757d;
    font-size: 0.85em;
    margin-top: 4px;
}
.category-stats {
    display: flex;
    gap: 12px;
    align-items: center;
    flex-wrap: wrap;
}

/* Estilos para selección múltiple */
.selection-toolbar {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 12px 16px;
    margin-bottom: 20px;
    display: none;
    align-items: center;
    gap: 12px;
    animation: slideDown 0.3s ease;
}

.selection-toolbar.show {
    display: flex;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.checkbox-column {
    width: 40px;
    padding-right: 8px !important;
}

.category-checkbox {
    transform: scale(1.2);
    cursor: pointer;
}

.tree-item.selected {
    background: rgba(13, 110, 253, 0.1) !important;
    border: 2px solid #0d6efd !important;
}

.select-all-container {
    background: #e3f2fd;
    border: 1px solid #2196f3;
    border-radius: 6px;
    padding: 8px 12px;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.9rem;
}

.category-row {
    transition: all 0.3s ease;
}

.category-row:hover {
    transform: translateX(2px);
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
        
        <!-- Ayuda y Ejemplos -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-lightbulb"></i> Guía y Ejemplos</h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12 mb-3">
                        <h6 class="text-primary">
                            <i class="fas fa-layer-group"></i> Categorías Principales
                        </h6>
                        <small class="text-muted">
                            Para crear una categoría principal, deja vacío el campo "Categoría Padre". 
                            Ejemplos: <strong>Máquinas, Equipamiento, Tintas y Pigmentos, Agujas y Cartuchos</strong>
                        </small>
                    </div>
                    
                    <div class="col-12 mb-3">
                        <h6 class="text-success">
                            <i class="fas fa-tags"></i> Subcategorías
                        </h6>
                        <small class="text-muted">
                            Selecciona una categoría principal en "Categoría Padre". 
                            Ejemplos: <strong>Pen inalámbricas, Rotativas, Electromagnéticas</strong> (dentro de Máquinas)
                        </small>
                    </div>
                    
                    <div class="col-12">
                        <h6 class="text-info">
                            <i class="fas fa-sort-numeric-down"></i> Orden de Visualización
                        </h6>
                        <small class="text-muted">
                            Las categorías se ordenan por este número de menor a mayor. 
                            Usa números como: <strong>10, 20, 30...</strong> para poder insertar elementos intermedios después.
                        </small>
                    </div>
                </div>
                
                <hr class="my-3">
                
                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle"></i>
                    <strong>Estructura recomendada:</strong> Crea primero las categorías principales, luego las subcategorías. 
                    Esto te permitirá organizar tu catálogo de manera profesional como en las mejores tiendas online.
                </div>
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
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary"><?php echo count($categorias); ?> categorías</span>
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="toggleSelectionMode()">
                        <i class="fas fa-check-square"></i> Seleccionar
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <!-- Toolbar de selección múltiple -->
                <div id="selectionToolbar" class="selection-toolbar">
                    <div class="flex-grow-1">
                        <strong id="selectedCount">0</strong> categorías seleccionadas
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="selectAll()">
                        <i class="fas fa-check-square"></i> Seleccionar todas
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearSelection()">
                        <i class="fas fa-square"></i> Limpiar selección
                    </button>
                    <button type="button" class="btn btn-sm btn-danger" onclick="deleteSelected()">
                        <i class="fas fa-trash"></i> Eliminar seleccionadas
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleSelectionMode()">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                </div>

                <!-- Formulario para eliminación múltiple -->
                <form id="deleteMultipleForm" method="POST" style="display: none;">
                    <input type="hidden" name="delete_multiple" value="1">
                    <div id="selectedCategoriesInputs"></div>
                </form>
                <?php if (!empty($arbol_categorias)): ?>
                    <div class="menu-structure">
                        <?php foreach ($arbol_categorias as $index => $categoria): ?>
                            <div class="tree-item categoria-principal category-row <?php echo ($editando && $editando['id'] == $categoria['id']) ? 'border border-warning' : ''; ?>" data-category-id="<?php echo $categoria['id']; ?>">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="d-flex align-items-start gap-2 flex-grow-1">
                                        <!-- Checkbox para selección múltiple -->
                                        <div class="checkbox-column selection-mode-only" style="display: none;">
                                            <input type="checkbox" class="form-check-input category-checkbox" 
                                                   value="<?php echo $categoria['id']; ?>" 
                                                   onchange="updateSelection()">
                                        </div>
                                        
                                        <div class="flex-grow-1">
                                            <div class="categoria-title">
                                                <div class="categoria-icon">
                                                    <i class="fas fa-layer-group"></i>
                                                </div>
                                                <span><?php echo htmlspecialchars($categoria['nombre']); ?></span>
                                            </div>
                                        
                                        <?php if ($categoria['descripcion']): ?>
                                            <div class="breadcrumb-style mt-1">
                                                <i class="fas fa-info-circle"></i> <?php echo htmlspecialchars($categoria['descripcion']); ?>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <div class="category-stats mt-2">
                                            <?php if ($categoria['total_productos'] > 0): ?>
                                                <span class="badge bg-primary badge-productos">
                                                    <i class="fas fa-box"></i> <?php echo $categoria['total_productos']; ?> productos
                                                </span>
                                            <?php endif; ?>
                                            
                                            <?php if (!empty($categoria['subcategorias'])): ?>
                                                <span class="badge bg-info badge-productos">
                                                    <i class="fas fa-sitemap"></i> <?php echo count($categoria['subcategorias']); ?> subcategorías
                                                </span>
                                            <?php endif; ?>
                                            
                                            <?php if (!$categoria['activo']): ?>
                                                <span class="badge bg-secondary">Inactiva</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Activa</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="btn-group btn-group-sm">
                                        <a href="?edit=<?php echo $categoria['id']; ?>" 
                                           class="btn btn-outline-primary" title="Editar Categoría">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?delete=<?php echo $categoria['id']; ?>" 
                                           class="btn btn-outline-danger" title="Eliminar Categoría"
                                           onclick="return confirm('¿Estás seguro de eliminar esta categoría principal?\n\nEsto también eliminará todas sus subcategorías.')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                                
                                <!-- Subcategorías estilo menú -->
                                <?php if (!empty($categoria['subcategorias'])): ?>
                                    <div class="mt-3">
                                        <div class="breadcrumb-style mb-2">
                                            <i class="fas fa-angle-right"></i> Subcategorías de <strong><?php echo htmlspecialchars($categoria['nombre']); ?></strong>
                                        </div>
                                        <?php foreach ($categoria['subcategorias'] as $subcategoria): ?>
                                            <div class="tree-item subcategoria category-row <?php echo ($editando && $editando['id'] == $subcategoria['id']) ? 'border border-warning' : ''; ?>" data-category-id="<?php echo $subcategoria['id']; ?>">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="d-flex align-items-start gap-2 flex-grow-1">
                                                        <!-- Checkbox para selección múltiple -->
                                                        <div class="checkbox-column selection-mode-only" style="display: none;">
                                                            <input type="checkbox" class="form-check-input category-checkbox" 
                                                                   value="<?php echo $subcategoria['id']; ?>" 
                                                                   onchange="updateSelection()">
                                                        </div>
                                                        
                                                        <div class="flex-grow-1">
                                                            <div class="subcategoria-title">
                                                                <div class="subcategoria-icon">
                                                                    <i class="fas fa-tag"></i>
                                                                </div>
                                                                <span><?php echo htmlspecialchars($subcategoria['nombre']); ?></span>
                                                            </div>
                                                        
                                                        <?php if ($subcategoria['descripcion']): ?>
                                                            <div class="breadcrumb-style mt-1">
                                                                <?php echo htmlspecialchars($subcategoria['descripcion']); ?>
                                                            </div>
                                                        <?php endif; ?>
                                                        
                                                        <div class="breadcrumb-style mt-1">
                                                            <i class="fas fa-home"></i> <?php echo htmlspecialchars($categoria['nombre']); ?> 
                                                            <i class="fas fa-angle-right mx-1"></i> 
                                                            <strong><?php echo htmlspecialchars($subcategoria['nombre']); ?></strong>
                                                        </div>
                                                        
                                                        <div class="category-stats mt-2">
                                                            <?php if ($subcategoria['total_productos'] > 0): ?>
                                                                <span class="badge bg-success badge-productos">
                                                                    <i class="fas fa-box"></i> <?php echo $subcategoria['total_productos']; ?> productos
                                                                </span>
                                                            <?php endif; ?>
                                                            
                                                            <?php if (!$subcategoria['activo']): ?>
                                                                <span class="badge bg-secondary">Inactiva</span>
                                                            <?php else: ?>
                                                                <span class="badge bg-success">Activa</span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                    <div class="btn-group btn-group-sm">
                                                        <a href="?edit=<?php echo $subcategoria['id']; ?>" 
                                                           class="btn btn-outline-primary" title="Editar Subcategoría">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                        <a href="?delete=<?php echo $subcategoria['id']; ?>" 
                                                           class="btn btn-outline-danger" title="Eliminar Subcategoría"
                                                           onclick="return confirm('¿Estás seguro de eliminar esta subcategoría?')">
                                                            <i class="fas fa-trash"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($index < count($arbol_categorias) - 1): ?>
                                <hr class="my-0" style="border-color: #dee2e6;">
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <div class="mb-4">
                            <i class="fas fa-sitemap fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">No hay categorías creadas aún</h5>
                            <p class="text-muted">Organiza tus productos creando categorías principales y subcategorías</p>
                        </div>
                        
                        <div class="row text-start">
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h6 class="card-title">
                                            <i class="fas fa-layer-group text-primary"></i> Categorías Principales
                                        </h6>
                                        <p class="card-text small text-muted">
                                            Como "Máquinas", "Equipamiento", "Tintas". Son las categorías principales de tu menú.
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <h6 class="card-title">
                                            <i class="fas fa-tags text-success"></i> Subcategorías
                                        </h6>
                                        <p class="card-text small text-muted">
                                            Como "Rotativas", "Pen inalámbricas" dentro de "Máquinas". Organizan mejor los productos.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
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

<!-- JavaScript para selección múltiple -->
<script>
let selectionMode = false;

function toggleSelectionMode() {
    selectionMode = !selectionMode;
    const toolbar = document.getElementById('selectionToolbar');
    const checkboxes = document.querySelectorAll('.selection-mode-only');
    
    if (selectionMode) {
        toolbar.classList.add('show');
        checkboxes.forEach(cb => cb.style.display = 'block');
    } else {
        toolbar.classList.remove('show');
        checkboxes.forEach(cb => cb.style.display = 'none');
        clearSelection();
    }
}

function updateSelection() {
    const checkboxes = document.querySelectorAll('.category-checkbox:checked');
    const count = checkboxes.length;
    
    document.getElementById('selectedCount').textContent = count;
    
    // Actualizar estilos visuales
    document.querySelectorAll('.category-row').forEach(row => {
        const checkbox = row.querySelector('.category-checkbox');
        if (checkbox && checkbox.checked) {
            row.classList.add('selected');
        } else {
            row.classList.remove('selected');
        }
    });
}

function selectAll() {
    const checkboxes = document.querySelectorAll('.category-checkbox');
    checkboxes.forEach(cb => cb.checked = true);
    updateSelection();
}

function clearSelection() {
    const checkboxes = document.querySelectorAll('.category-checkbox');
    checkboxes.forEach(cb => cb.checked = false);
    updateSelection();
}

function deleteSelected() {
    const checkboxes = document.querySelectorAll('.category-checkbox:checked');
    
    if (checkboxes.length === 0) {
        alert('Por favor selecciona al menos una categoría para eliminar.');
        return;
    }
    
    // Crear lista de nombres para confirmar
    const names = Array.from(checkboxes).map(cb => {
        const row = cb.closest('.category-row');
        const nameElement = row.querySelector('.categoria-title span, .subcategoria-title span');
        return nameElement ? nameElement.textContent.trim() : 'Categoría';
    });
    
    const confirmation = confirm(
        `¿Estás seguro de eliminar las siguientes ${checkboxes.length} categoría(s)?\n\n` +
        names.join('\n') +
        '\n\nEsta acción no se puede deshacer.'
    );
    
    if (confirmation) {
        // Crear inputs ocultos con los IDs seleccionados
        const form = document.getElementById('deleteMultipleForm');
        const inputsContainer = document.getElementById('selectedCategoriesInputs');
        
        // Limpiar inputs previos
        inputsContainer.innerHTML = '';
        
        // Agregar un input por cada categoría seleccionada
        checkboxes.forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'selected_categories[]';
            input.value = cb.value;
            inputsContainer.appendChild(input);
        });
        
        // Enviar el formulario
        form.submit();
    }
}

// Atajos de teclado
document.addEventListener('keydown', function(e) {
    if (selectionMode) {
        if (e.key === 'Escape') {
            toggleSelectionMode();
        } else if (e.ctrlKey && e.key === 'a') {
            e.preventDefault();
            selectAll();
        } else if (e.key === 'Delete') {
            e.preventDefault();
            deleteSelected();
        }
    }
});

// Actualizar selección al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    updateSelection();
});
</script>

<?php
// Include footer
include 'includes/admin-footer.php';
?>