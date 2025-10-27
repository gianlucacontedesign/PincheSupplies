<?php
require_once 'includes/auth-simple.php';
require_once 'includes/database.php';

// Requerir autenticación
requireAuth();

$page_title = "Gestión de Productos";
$message = '';
$error = '';

// Procesar formulario
if ($_POST) {
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    $precio = floatval($_POST['precio'] ?? 0);
    $categoria_id = !empty($_POST['categoria_id']) ? intval($_POST['categoria_id']) : null;
    $stock = intval($_POST['stock'] ?? 0);
    $destacado = isset($_POST['destacado']) ? 1 : 0;
    $activo = isset($_POST['activo']) ? 1 : 0;
    $imagen = '';
    
    // Validaciones
    if (empty($nombre)) {
        $error = 'El nombre del producto es obligatorio';
    } elseif ($precio <= 0) {
        $error = 'El precio debe ser mayor a 0';
    } else {
        try {
            $db = getDB();
            
            // Manejar subida de imagen
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = '../assets/productos/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                
                $extension = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
                $filename = uniqid() . '.' . $extension;
                $uploadPath = $uploadDir . $filename;
                
                if (move_uploaded_file($_FILES['imagen']['tmp_name'], $uploadPath)) {
                    $imagen = 'assets/productos/' . $filename;
                }
            }
            
            if (isset($_POST['action']) && $_POST['action'] === 'edit' && isset($_POST['id'])) {
                // Editar producto
                if ($imagen) {
                    $stmt = $db->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, categoria_id = ?, stock = ?, destacado = ?, activo = ?, imagen = ? WHERE id = ?");
                    $stmt->execute([$nombre, $descripcion, $precio, $categoria_id, $stock, $destacado, $activo, $imagen, $_POST['id']]);
                } else {
                    $stmt = $db->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, categoria_id = ?, stock = ?, destacado = ?, activo = ? WHERE id = ?");
                    $stmt->execute([$nombre, $descripcion, $precio, $categoria_id, $stock, $destacado, $activo, $_POST['id']]);
                }
                $message = 'Producto actualizado exitosamente';
            } else {
                // Crear nuevo producto
                $stmt = $db->prepare("INSERT INTO productos (nombre, descripcion, precio, categoria_id, stock, destacado, activo, imagen) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nombre, $descripcion, $precio, $categoria_id, $stock, $destacado, $activo, $imagen]);
                $message = 'Producto creado exitosamente';
            }
        } catch (Exception $e) {
            $error = 'Error: ' . $e->getMessage();
        }
    }
}

// Eliminar producto
if (isset($_GET['delete'])) {
    try {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
        $message = 'Producto eliminado exitosamente';
    } catch (Exception $e) {
        $error = 'Error al eliminar: ' . $e->getMessage();
    }
}

// Obtener todas las categorías para el select
$categorias = [];
$productos = [];
$editando = null;

try {
    $db = getDB();
    
    // Obtener categorías con jerarquía para el selector
    $stmt = $db->query("SELECT * FROM vista_categorias_completa WHERE activo = 1 ORDER BY COALESCE(parent_id, id), orden, nombre");
    $categorias = $stmt->fetchAll();
    
    // Obtener productos con categorías jerárquicas
    $stmt = $db->query("SELECT p.*, 
                              c.nombre as categoria_nombre,
                              c.parent_id,
                              cp.nombre as categoria_padre_nombre,
                              CASE 
                                  WHEN c.parent_id IS NULL THEN c.nombre
                                  ELSE CONCAT(cp.nombre, ' > ', c.nombre)
                              END as categoria_completa
                       FROM productos p 
                       LEFT JOIN categorias c ON p.categoria_id = c.id 
                       LEFT JOIN categorias cp ON c.parent_id = cp.id
                       ORDER BY p.id DESC");
    $productos = $stmt->fetchAll();
    
    // Si estamos editando, obtener el producto
    if (isset($_GET['edit'])) {
        $stmt = $db->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->execute([$_GET['edit']]);
        $editando = $stmt->fetch();
    }
} catch (Exception $e) {
    $error = 'Error al cargar datos: ' . $e->getMessage();
}

// Include header
include 'includes/admin-header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">
            <i class="fas fa-box"></i> Gestión de Productos
        </h1>
        <p class="text-muted">Administra el catálogo de productos</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="dashboard-simple.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Productos</li>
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
            <?php echo $editando ? 'Editar Producto' : 'Nuevo Producto'; ?>
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data" class="row g-3">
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
                <label for="categoria_id" class="form-label">Categoría / Subcategoría</label>
                <select class="form-select" id="categoria_id" name="categoria_id">
                    <option value="">Seleccionar categoría</option>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?php echo $categoria['id']; ?>" 
                                <?php echo ($editando && $editando['categoria_id'] == $categoria['id']) ? 'selected' : ''; ?>>
                            <?php 
                            // Mostrar jerarquía con indentación
                            $indent = $categoria['parent_id'] ? '&nbsp;&nbsp;&nbsp;&nbsp;└─ ' : '';
                            echo $indent . htmlspecialchars($categoria['nombre']); 
                            ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="form-text">
                    <i class="fas fa-info-circle"></i> 
                    Las subcategorías aparecen indentadas bajo su categoría principal
                </div>
            </div>
            
            <div class="col-12">
                <label for="descripcion" class="form-label">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?php echo htmlspecialchars($editando['descripcion'] ?? ''); ?></textarea>
            </div>
            
            <div class="col-md-4">
                <label for="precio" class="form-label">Precio *</label>
                <div class="input-group">
                    <span class="input-group-text">$</span>
                    <input type="number" class="form-control" id="precio" name="precio" 
                           step="0.01" min="0" value="<?php echo $editando['precio'] ?? ''; ?>" required>
                </div>
            </div>
            
            <div class="col-md-4">
                <label for="stock" class="form-label">Stock</label>
                <input type="number" class="form-control" id="stock" name="stock" 
                       min="0" value="<?php echo $editando['stock'] ?? 0; ?>">
            </div>
            
            <div class="col-md-4">
                <label for="imagen" class="form-label">Imagen del Producto</label>
                <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                <?php if ($editando && !empty($editando['imagen'])): ?>
                    <small class="text-muted">Imagen actual: <?php echo htmlspecialchars($editando['imagen']); ?></small>
                <?php endif; ?>
            </div>
            
            <div class="col-12">
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" id="activo" name="activo" 
                           <?php echo (!$editando || ($editando['activo'] ?? 1)) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="activo">
                        Producto activo
                    </label>
                </div>
                
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" id="destacado" name="destacado" 
                           <?php echo ($editando && ($editando['destacado'] ?? 0)) ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="destacado">
                        Producto destacado
                    </label>
                </div>
            </div>
            
            <div class="col-12">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?php echo $editando ? 'Actualizar' : 'Crear'; ?> Producto
                </button>
                
                <?php if ($editando): ?>
                    <a href="productos.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- Products Table -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-list"></i> Lista de Productos
        </h5>
        <span class="badge bg-primary"><?php echo count($productos); ?> productos</span>
    </div>
    <div class="card-body">
        <?php if (!empty($productos)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Categoría</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $producto): ?>
                            <tr <?php echo ($editando && $editando['id'] == $producto['id']) ? 'class="table-warning"' : ''; ?>>
                                <td><?php echo htmlspecialchars($producto['id']); ?></td>
                                <td>
                                    <div>
                                        <strong><?php echo htmlspecialchars($producto['nombre']); ?></strong>
                                        <?php if ($producto['destacado'] ?? 0): ?>
                                            <span class="badge bg-warning ms-1">Destacado</span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($producto['descripcion'])): ?>
                                        <small class="text-muted"><?php echo htmlspecialchars(substr($producto['descripcion'], 0, 50)) . '...'; ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if (!empty($producto['categoria_completa'])): ?>
                                        <span class="badge bg-info"><?php echo htmlspecialchars($producto['categoria_completa']); ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Sin categoría</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <strong class="text-success">$<?php echo number_format($producto['precio'] ?? 0, 2); ?></strong>
                                </td>
                                <td>
                                    <span class="badge <?php echo ($producto['stock'] ?? 0) > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo $producto['stock'] ?? 0; ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge <?php echo ($producto['activo'] ?? 1) ? 'bg-success' : 'bg-secondary'; ?>">
                                        <?php echo ($producto['activo'] ?? 1) ? 'Activo' : 'Inactivo'; ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="?edit=<?php echo $producto['id']; ?>" 
                                           class="btn btn-outline-primary" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="?delete=<?php echo $producto['id']; ?>" 
                                           class="btn btn-outline-danger" title="Eliminar"
                                           onclick="return confirm('¿Estás seguro de eliminar este producto?')">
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
                <i class="fas fa-box fa-3x text-muted mb-3"></i>
                <p class="text-muted">No hay productos creados aún.</p>
                <p class="text-muted">¡Crea tu primer producto usando el formulario de arriba!</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php
// Include footer
include 'includes/admin-footer.php';
?>