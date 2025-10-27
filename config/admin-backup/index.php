<?php
session_start();
require_once '../config/database.php';

// Simple authentication
if (!isset($_SESSION['admin_logged']) && !isset($_POST['login'])) {
    // Show login form
    include 'login.php';
    exit;
}

if (isset($_POST['login'])) {
    // Simple admin login (you can enhance this)
    $admin_user = 'admin';
    $admin_pass = 'pinche123'; // Change this password!
    
    if ($_POST['username'] === $admin_user && $_POST['password'] === $admin_pass) {
        $_SESSION['admin_logged'] = true;
    } else {
        $error = 'Credenciales incorrectas';
        include 'login.php';
        exit;
    }
}

$database = new Database();
$db = $database->getConnection();

// Handle form submissions
if ($_POST) {
    if (isset($_POST['add_product'])) {
        $stmt = $db->prepare("INSERT INTO productos (nombre, descripcion, precio, categoria_id, imagen, stock, destacado) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['name'],
            $_POST['description'],
            $_POST['price'],
            $_POST['category_id'],
            $_POST['image_url'],
            $_POST['stock'],
            isset($_POST['featured']) ? 1 : 0
        ]);
        $success = "Producto agregado exitosamente";
    }
    
    if (isset($_POST['add_category'])) {
        $stmt = $db->prepare("INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)");
        $stmt->execute([$_POST['cat_name'], $_POST['cat_description']]);
        $success = "Categoría agregada exitosamente";
    }
}

// Get products and categories
$products = $db->query("SELECT p.*, c.nombre as category_name FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id ORDER BY p.id DESC")->fetchAll();
$categories = $db->query("SELECT * FROM categorias ORDER BY nombre")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="../css/admin-pinche.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="admin-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div class="admin-brand">
                    <a href="../index.php" class="text-decoration-none text-white" title="Ir al sitio web">
                        <h2 class="mb-0">
                            <img src="../images/logo.png" alt="PINCHE SUPPLIES Logo" class="brand-logo-img">
                            <span class="brand-name">PINCHE SUPPLIES</span>
                            <span class="brand-subtitle">Panel Administrativo</span>
                        </h2>
                    </a>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-light"><i class="fas fa-user-shield me-2"></i>Administrador</span>
                    <a href="../index.php" class="btn btn-outline-light me-2" title="Ver sitio web">
                        <i class="fas fa-home me-2"></i>Sitio Web
                    </a>
                    <a href="logout.php" class="btn btn-pinche-outline btn-light">
                        <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <?php if (isset($success)): ?>
            <div class="alert alert-success-pinche fade-in-up"><i class="fas fa-check-circle me-2"></i><?= $success ?></div>
        <?php endif; ?>

        <!-- Navegación por pestañas -->
        <ul class="nav nav-tabs nav-tabs-pinche" id="adminTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="dashboard-tab" data-bs-toggle="tab" data-bs-target="#dashboard" type="button">
                    <i class="fas fa-chart-pie me-2"></i>Dashboard
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button">
                    <i class="fas fa-box me-2"></i>Productos
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="categories-tab" data-bs-toggle="tab" data-bs-target="#categories" type="button">
                    <i class="fas fa-tags me-2"></i>Categorías
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="add-product-tab" data-bs-toggle="tab" data-bs-target="#add-product" type="button">
                    <i class="fas fa-plus me-2"></i>Agregar Producto
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button">
                    <i class="fas fa-shopping-bag me-2"></i>Pedidos
                </button>
            </li>
        </ul>

        <div class="tab-content" id="adminTabsContent">
            <!-- Dashboard -->
            <div class="tab-pane fade show active" id="dashboard" role="tabpanel">
                <div class="row mt-3">
                    <!-- Stats Cards -->
                    <div class="col-md-3 mb-3">
                        <div class="card card-pinche stats-card fade-in-up">
                            <div class="card-body text-center">
                                <div class="stats-icon bg-pinche-primary">
                                    <i class="fas fa-box"></i>
                                </div>
                                <h4 class="stats-number text-pinche-primary" id="total-products">0</h4>
                                <p class="stats-label">Total Productos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card card-pinche stats-card fade-in-up">
                            <div class="card-body text-center">
                                <div class="stats-icon bg-success">
                                    <i class="fas fa-shopping-cart"></i>
                                </div>
                                <h4 class="stats-number text-success" id="total-orders">0</h4>
                                <p class="stats-label">Pedidos Totales</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card card-pinche stats-card fade-in-up">
                            <div class="card-body text-center">
                                <div class="stats-icon bg-warning">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                                <h4 class="stats-number text-warning" id="total-revenue">$0</h4>
                                <p class="stats-label">Ingresos Totales</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="card card-pinche stats-card fade-in-up">
                            <div class="card-body text-center">
                                <div class="stats-icon bg-info">
                                    <i class="fas fa-warehouse"></i>
                                </div>
                                <h4 class="stats-number text-info" id="low-stock">0</h4>
                                <p class="stats-label">Productos Bajo Stock</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Charts Row -->
                <div class="row">
                    <div class="col-lg-8 mb-4">
                        <div class="card card-pinche fade-in-up">
                            <div class="card-header">
                                <h5><i class="fas fa-chart-line me-2"></i>Ventas por Mes</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="salesChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4">
                        <div class="card card-pinche fade-in-up">
                            <div class="card-header">
                                <h5><i class="fas fa-chart-pie me-2"></i>Productos por Categoría</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="categoryChart" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card card-pinche fade-in-up">
                            <div class="card-header">
                                <h5><i class="fas fa-clock me-2"></i>Actividad Reciente</h5>
                            </div>
                            <div class="card-body">
                                <div id="recent-activity">
                                    <div class="activity-item">
                                        <div class="activity-icon bg-success">
                                            <i class="fas fa-shopping-cart"></i>
                                        </div>
                                        <div class="activity-content">
                                            <p class="mb-1">Nuevo pedido recibido</p>
                                            <small class="text-muted">Hace 2 horas</small>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-icon bg-warning">
                                            <i class="fas fa-exclamation-triangle"></i>
                                        </div>
                                        <div class="activity-content">
                                            <p class="mb-1">Stock bajo detectado</p>
                                            <small class="text-muted">Hace 4 horas</small>
                                        </div>
                                    </div>
                                    <div class="activity-item">
                                        <div class="activity-icon bg-info">
                                            <i class="fas fa-plus"></i>
                                        </div>
                                        <div class="activity-content">
                                            <p class="mb-1">Producto agregado</p>
                                            <small class="text-muted">Hace 6 horas</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="card card-pinche fade-in-up">
                            <div class="card-header">
                                <h5><i class="fas fa-chart-bar me-2"></i>Top Productos</h5>
                            </div>
                            <div class="card-body">
                                <div id="top-products">
                                    <!-- Se llenará dinámicamente -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Productos -->
            <div class="tab-pane fade" id="products" role="tabpanel">
                <div class="card card-pinche mt-3 fade-in-up">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5><i class="fas fa-box"></i> Gestión de Productos</h5>
                            <div class="d-flex gap-2">
                                <a href="generate-placeholder-images.php" class="btn btn-pinche-outline btn-sm" target="_blank">
                                    <i class="fas fa-image me-2"></i>Generar Imágenes Demo
                                </a>
                                <button class="btn btn-pinche-primary btn-sm" onclick="refreshProducts()">
                                    <i class="fas fa-sync-alt me-2"></i>Actualizar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-pinche table-responsive-stack">
                                <thead>
                                    <tr>
                                        <th class="d-none d-lg-table-cell">ID</th>
                                        <th>Producto</th>
                                        <th class="d-none d-md-table-cell">Categoría</th>
                                        <th>Precio</th>
                                        <th class="d-none d-md-table-cell">Stock</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td class="d-none d-lg-table-cell">
                                            <strong>#<?= $product['id'] ?></strong>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="product-image-container">
                                                    <?php if ($product['imagen']): ?>
                                                        <img src="<?= $product['imagen'] ?>" alt="<?= $product['nombre'] ?>" 
                                                             class="product-image-small">
                                                    <?php else: ?>
                                                        <div class="product-image-placeholder">
                                                            <i class="fas fa-image"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="product-info">
                                                    <strong class="product-name"><?= htmlspecialchars($product['nombre']) ?></strong>
                                                    <div class="product-meta">
                                                        <small class="text-muted d-block d-md-none">
                                                            <span class="badge bg-secondary me-1"><?= htmlspecialchars($product['category_name'] ?? 'Sin categoría') ?></span>
                                                        </small>
                                                        <small class="text-muted"><?= htmlspecialchars(substr($product['descripcion'] ?? '', 0, 40)) ?>...</small>
                                                        <div class="d-block d-md-none mt-1">
                                                            <?php if ($product['stock'] > 10): ?>
                                                                <span class="badge badge-success-pinche"><?= $product['stock'] ?> unidades</span>
                                                            <?php elseif ($product['stock'] > 0): ?>
                                                                <span class="badge badge-warning-pinche"><?= $product['stock'] ?> unidades</span>
                                                            <?php else: ?>
                                                                <span class="badge badge-danger-pinche">Sin stock</span>
                                                            <?php endif; ?>
                                                            
                                                            <?php if ($product['destacado']): ?>
                                                                <span class="badge badge-warning-pinche ms-1"><i class="fas fa-star me-1"></i>Destacado</span>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="d-none d-md-table-cell">
                                            <span class="badge bg-secondary"><?= htmlspecialchars($product['category_name'] ?? 'Sin categoría') ?></span>
                                        </td>
                                        <td>
                                            <strong class="text-pinche-primary price-text">$<?= number_format($product['precio'], 2) ?></strong>
                                        </td>
                                        <td class="d-none d-md-table-cell">
                                            <?php if ($product['stock'] > 10): ?>
                                                <span class="badge badge-success-pinche"><?= $product['stock'] ?> unidades</span>
                                            <?php elseif ($product['stock'] > 0): ?>
                                                <span class="badge badge-warning-pinche"><?= $product['stock'] ?> unidades</span>
                                            <?php else: ?>
                                                <span class="badge badge-danger-pinche">Sin stock</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group-actions">
                                                <!-- Versión desktop con botones individuales -->
                                                <div class="d-none d-lg-flex btn-group" role="group">
                                                    <button class="btn btn-sm btn-pinche-outline" onclick="editProduct(<?= $product['id'] ?>)" title="Editar">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-info" onclick="viewProduct(<?= $product['id'] ?>)" title="Ver">
                                                        <i class="fas fa-eye"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger" onclick="deleteProduct(<?= $product['id'] ?>)" title="Eliminar">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                                
                                                <!-- Versión móvil con dropdown -->
                                                <div class="dropdown d-lg-none">
                                                    <button class="btn btn-sm btn-pinche-outline dropdown-toggle" type="button" 
                                                            data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fas fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0)" onclick="editProduct(<?= $product['id'] ?>)">
                                                                <i class="fas fa-edit me-2"></i>Editar
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item" href="javascript:void(0)" onclick="viewProduct(<?= $product['id'] ?>)">
                                                                <i class="fas fa-eye me-2"></i>Ver detalles
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li>
                                                            <a class="dropdown-item text-danger" href="javascript:void(0)" onclick="deleteProduct(<?= $product['id'] ?>)">
                                                                <i class="fas fa-trash me-2"></i>Eliminar
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Categorías -->
            <div class="tab-pane fade" id="categories" role="tabpanel">
                <div class="card card-pinche mt-3 fade-in-up">
                    <div class="card-header">
                        <h5><i class="fas fa-tags"></i> Gestión de Categorías</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" class="mb-4">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="form-label-pinche">Nombre de categoría</label>
                                    <input type="text" class="form-control form-control-pinche" name="cat_name" 
                                           placeholder="Ej: Máquinas de Tatuar" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-pinche">Descripción (opcional)</label>
                                    <input type="text" class="form-control form-control-pinche" name="cat_description" 
                                           placeholder="Descripción de la categoría">
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" name="add_category" class="btn btn-pinche-primary w-100">
                                        <i class="fas fa-plus me-2"></i>Agregar
                                    </button>
                                </div>
                            </div>
                        </form>
                        
                        <div class="table-responsive">
                            <table class="table table-pinche">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Descripción</th>
                                        <th>Productos</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $category): ?>
                                    <tr>
                                        <td><strong>#<?= $category['id'] ?></strong></td>
                                        <td><strong><?= htmlspecialchars($category['nombre']) ?></strong></td>
                                        <td class="text-muted"><?= htmlspecialchars($category['descripcion'] ?? 'Sin descripción') ?></td>
                                        <td>
                                            <?php
                                            $count_stmt = $db->prepare("SELECT COUNT(*) FROM productos WHERE categoria_id = ?");
                                            $count_stmt->execute([$category['id']]);
                                            $product_count = $count_stmt->fetchColumn();
                                            ?>
                                            <span class="badge badge-success-pinche"><?= $product_count ?> productos</span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-pinche-outline" onclick="editCategory(<?= $category['id'] ?>)" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger" onclick="deleteCategory(<?= $category['id'] ?>)" title="Eliminar">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Agregar Producto -->
            <div class="tab-pane fade" id="add-product" role="tabpanel">
                <div class="card card-pinche mt-3 fade-in-up">
                    <div class="card-header">
                        <h5><i class="fas fa-plus"></i> Agregar Nuevo Producto</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="addProductForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label-pinche">Nombre del Producto *</label>
                                        <input type="text" class="form-control form-control-pinche" id="name" name="name" 
                                               placeholder="Ej: Máquina Rotativa Professional" required>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="price" class="form-label-pinche">Precio *</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">$</span>
                                            <input type="number" class="form-control form-control-pinche" id="price" name="price" 
                                                   step="0.01" placeholder="0.00" required>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="category_id" class="form-label-pinche">Categoría</label>
                                        <select class="form-select form-select-pinche" id="category_id" name="category_id">
                                            <option value="">Seleccionar categoría</option>
                                            <?php foreach ($categories as $category): ?>
                                                <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['nombre']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="stock" class="form-label-pinche">Stock inicial</label>
                                        <input type="number" class="form-control form-control-pinche" id="stock" name="stock" 
                                               value="0" min="0" placeholder="0">
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="featured" name="featured">
                                            <label class="form-check-label" for="featured">
                                                <i class="fas fa-star text-warning"></i> Producto destacado
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="description" class="form-label-pinche">Descripción del producto</label>
                                        <textarea class="form-control form-control-pinche" id="description" name="description" rows="4"
                                                  placeholder="Describe las características, especificaciones y beneficios del producto..."></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label-pinche">Imagen del Producto</label>
                                        
                                        <!-- Upload de imagen -->
                                        <div class="image-preview-container">
                                            <div class="row align-items-center">
                                                <div class="col-md-8">
                                                    <input type="file" class="form-control form-control-pinche" id="image_file" name="image_file" accept="image/*">
                                                    <div class="form-text text-muted mt-2">
                                                        <i class="fas fa-info-circle"></i> Formatos: JPG, PNG, GIF, WEBP (máx. 5MB)
                                                    </div>
                                                </div>
                                                <div class="col-md-4 text-center">
                                                    <button type="button" class="btn btn-pinche-outline" onclick="uploadImage()">
                                                        <i class="fas fa-upload me-2"></i>Subir
                                                    </button>
                                                </div>
                                            </div>
                                            
                                            <!-- Preview de imagen -->
                                            <div id="image_preview" class="mt-3" style="display: none;">
                                                <img id="preview_img" src="" alt="Preview" 
                                                     style="max-width: 200px; max-height: 150px; object-fit: cover; border-radius: 8px;">
                                                <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="removeImage()">
                                                    <i class="fas fa-trash me-1"></i>Eliminar
                                                </button>
                                            </div>
                                        </div>
                                        
                                        <!-- Campo oculto para la URL final -->
                                        <input type="hidden" id="image_url" name="image_url" value="">
                                        
                                        <!-- Opción manual de URL -->
                                        <div class="mt-3">
                                            <label class="form-label-pinche">O ingresa URL de imagen manualmente:</label>
                                            <input type="url" class="form-control form-control-pinche" 
                                                   placeholder="https://ejemplo.com/imagen.jpg" 
                                                   onchange="updateImageUrl(this.value)">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <hr class="my-4">
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted">
                                    <i class="fas fa-info-circle"></i> Los campos marcados con * son obligatorios
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-outline-secondary" onclick="resetForm()">
                                        <i class="fas fa-undo me-2"></i>Limpiar formulario
                                    </button>
                                    <button type="submit" name="add_product" class="btn btn-pinche-primary">
                                        <i class="fas fa-plus me-2"></i>Agregar Producto
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Pedidos -->
            <div class="tab-pane fade" id="orders" role="tabpanel">
                <div class="card card-pinche mt-3 fade-in-up">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5><i class="fas fa-shopping-bag"></i> Gestión de Pedidos</h5>
                            <div class="d-flex gap-2">
                                <select class="form-select form-select-pinche" style="width: auto;" onchange="filterOrders(this.value)">
                                    <option value="">Todos los estados</option>
                                    <option value="pendiente">Pendientes</option>
                                    <option value="confirmado">Confirmados</option>
                                    <option value="enviado">Enviados</option>
                                    <option value="entregado">Entregados</option>
                                    <option value="cancelado">Cancelados</option>
                                </select>
                                <button class="btn btn-pinche-primary btn-sm" onclick="refreshOrders()">
                                    <i class="fas fa-sync-alt me-2"></i>Actualizar
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-pinche">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Código</th>
                                        <th>Cliente</th>
                                        <th>Total</th>
                                        <th>Método Pago</th>
                                        <th>Estado</th>
                                        <th>Fecha</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Obtener pedidos
                                    $orders = $db->query("
                                        SELECT id, codigo_pedido, nombre_cliente, apellido_cliente, 
                                               email_cliente, total, metodo_pago, estado, fecha_creacion 
                                        FROM pedidos 
                                        ORDER BY fecha_creacion DESC 
                                        LIMIT 50
                                    ")->fetchAll();
                                    
                                    foreach ($orders as $order): 
                                    ?>
                                    <tr>
                                        <td><strong>#<?= $order['id'] ?></strong></td>
                                        <td><code><?= htmlspecialchars($order['codigo_pedido']) ?></code></td>
                                        <td>
                                            <strong><?= htmlspecialchars($order['nombre_cliente']) ?> <?= htmlspecialchars($order['apellido_cliente']) ?></strong>
                                            <br><small class="text-muted"><?= htmlspecialchars($order['email_cliente']) ?></small>
                                        </td>
                                        <td><strong class="text-pinche-primary">$<?= number_format($order['total'], 2) ?></strong></td>
                                        <td>
                                            <?php if ($order['metodo_pago'] === 'mercadopago'): ?>
                                                <span class="badge bg-primary"><i class="fab fa-cc-mercadopago"></i> MercadoPago</span>
                                            <?php elseif ($order['metodo_pago'] === 'transferencia'): ?>
                                                <span class="badge bg-info"><i class="fas fa-university"></i> Transferencia</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary"><i class="fas fa-money-bill"></i> Efectivo</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            $status_colors = [
                                                'pendiente' => 'badge-warning-pinche',
                                                'confirmado' => 'badge-success-pinche',
                                                'enviado' => 'bg-info',
                                                'entregado' => 'bg-success',
                                                'cancelado' => 'badge-danger-pinche'
                                            ];
                                            $color = $status_colors[$order['estado']] ?? 'bg-secondary';
                                            ?>
                                            <span class="badge <?= $color ?>"><?= ucfirst($order['estado']) ?></span>
                                        </td>
                                        <td>
                                            <small><?= date('d/m/Y H:i', strtotime($order['fecha_creacion'])) ?></small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-pinche-outline" onclick="viewOrder(<?= $order['id'] ?>)" title="Ver detalles">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-warning" onclick="updateOrderStatus(<?= $order['id'] ?>)" title="Cambiar estado">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-info" onclick="printOrder(<?= $order['id'] ?>)" title="Imprimir">
                                                    <i class="fas fa-print"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <?php if (empty($orders)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No hay pedidos aún</h5>
                            <p class="text-muted">Los pedidos aparecerán aquí cuando los clientes realicen compras.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Variables globales
        let isUploading = false;
        
        // Categorías disponibles (desde PHP)
        const categories = <?= json_encode($categories) ?>;
        
        // ======================
        // FUNCIONES DE UTILIDAD
        // ======================
        
        // Generar options de categorías
        function generateCategoryOptions(selectedId = '') {
            let options = '<option value="">Seleccionar categoría</option>';
            categories.forEach(category => {
                const selected = category.id == selectedId ? 'selected' : '';
                options += `<option value="${category.id}" ${selected}>${category.nombre}</option>`;
            });
            return options;
        }
        
        // Limpiar formulario
        function resetForm() {
            document.querySelector('#addProductForm').reset();
            removeImage();
        }
        
        // Actualizar URL de imagen
        function updateImageUrl(url) {
            if (url) {
                document.getElementById('image_url').value = url;
                document.getElementById('preview_img').src = url;
                document.getElementById('image_preview').style.display = 'block';
                document.getElementById('image_file').value = '';
            }
        }
        
        // Manejar envío del formulario de agregar producto
        function handleAddProductForm() {
            const form = document.getElementById('addProductForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    
                    fetch('add_product.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Producto agregado exitosamente');
                            resetForm();
                            refreshCurrentTab();
                        } else {
                            alert('Error: ' + data.error);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error al agregar el producto');
                    });
                });
            }
        }
        
        // ========================
        // FUNCIONES DE PRODUCTOS
        // ========================
        
        // Subir imagen
        function uploadImage() {
            const fileInput = document.getElementById('image_file');
            const file = fileInput.files[0];
            
            if (!file) {
                alert('Por favor selecciona una imagen');
                return;
            }
            
            if (isUploading) {
                alert('Ya se está subiendo una imagen, espera un momento');
                return;
            }
            
            const formData = new FormData();
            formData.append('image', file);
            
            isUploading = true;
            const uploadBtn = document.querySelector('[onclick="uploadImage()"]');
            const originalText = uploadBtn.innerHTML;
            uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Subiendo...';
            uploadBtn.disabled = true;
            
            fetch('upload_image.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateImageUrl(data.url);
                    alert('Imagen subida exitosamente');
                } else {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al subir la imagen');
            })
            .finally(() => {
                isUploading = false;
                uploadBtn.innerHTML = originalText;
                uploadBtn.disabled = false;
            });
        }
        
        // Remover imagen
        function removeImage() {
            document.getElementById('image_url').value = '';
            document.getElementById('image_preview').style.display = 'none';
            document.getElementById('image_file').value = '';
        }
        
        // Actualizar productos
        function refreshProducts() {
            location.reload();
        }
        
        // Ver producto
        function viewProduct(id) {
            // Implementar modal de vista detallada
            alert('Función de vista detallada en desarrollo');
        }
        
        // Editar producto
        function editProduct(id) {
            // Redirigir a página de edición
            window.open(`manage_product.php?action=edit&id=${id}`, '_blank');
        }
        
        // Eliminar producto
        function deleteProduct(id) {
            if (confirm('¿Estás seguro de que quieres eliminar este producto?')) {
                fetch('delete_product.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id: id })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Producto eliminado exitosamente');
                        refreshCurrentTab();
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al eliminar el producto');
                });
            }
        }
        
        // ========================
        // FUNCIONES DE CATEGORÍAS
        // ========================
        
        // Editar categoría
        function editCategory(id) {
            const category = categories.find(cat => cat.id == id);
            if (category) {
                const newName = prompt('Nuevo nombre de categoría:', category.nombre);
                if (newName && newName !== category.nombre) {
                    // Implementar actualización de categoría
                    alert('Función de edición de categorías en desarrollo');
                }
            }
        }
        
        // Función deleteCategory removida - implementación completa está más abajo
        
        // ======================
        // FUNCIONES DE PEDIDOS
        // ======================
        
        // Actualizar pedidos
        function refreshOrders() {
            location.reload();
        }
        
        // Filtrar pedidos por estado
        function filterOrders(status) {
            const rows = document.querySelectorAll('#orders tbody tr');
            rows.forEach(row => {
                if (!status || row.innerHTML.includes(status)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }
        
        // Ver detalles del pedido
        function viewOrder(id) {
            // Abrir modal con detalles del pedido
            fetch(`get_order_details.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showOrderModal(data.order);
                } else {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al cargar los detalles del pedido');
            });
        }
        
        // Mostrar modal de pedido
        function showOrderModal(order) {
            // Implementar modal detallado
            alert(`Detalles del pedido ${order.codigo_pedido} - Función en desarrollo`);
        }
        
        // Actualizar estado del pedido
        function updateOrderStatus(id) {
            const newStatus = prompt('Nuevo estado (pendiente, confirmado, enviado, entregado, cancelado):');
            const validStatuses = ['pendiente', 'confirmado', 'enviado', 'entregado', 'cancelado'];
            
            if (newStatus && validStatuses.includes(newStatus)) {
                // Implementar actualización de estado
                fetch('update_order_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ id: id, status: newStatus })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Estado actualizado exitosamente');
                        location.reload();
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al actualizar el estado');
                });
            } else if (newStatus) {
                alert('Estado inválido. Usa: pendiente, confirmado, enviado, entregado, cancelado');
            }
        }
        
        // Imprimir pedido
        function printOrder(id) {
            window.open(`print_order.php?id=${id}`, '_blank');
        }
        
        // =====================
        // EVENTOS DEL DOM
        // =====================
        
        document.addEventListener('DOMContentLoaded', function() {
            // Mostrar notificaciones si hay
            <?php if (isset($success)): ?>
                setTimeout(() => {
                    document.querySelector('.alert-success-pinche')?.remove();
                }, 5000);
            <?php endif; ?>
            
            // Inicializar tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            console.log('Panel Administrativo de Pinche Supplies cargado exitosamente');
        });
        
        // =====================
        // GESTIÓN DE PRODUCTOS
        // =====================
        
        // Función para actualizar producto
        function updateProduct(id) {
            // Obtener datos del formulario
            const name = document.getElementById('edit_name').value;
            const description = document.getElementById('edit_description').value;
            const price = document.getElementById('edit_price').value;
            const category_id = document.getElementById('edit_category_id').value;
            const image_url = document.getElementById('edit_image_url').value;
            const stock = document.getElementById('edit_stock').value;
            const featured = document.getElementById('edit_featured').checked;

            const formData = new FormData();
            formData.append('action', 'update');
            formData.append('product_id', id);
            formData.append('name', name);
            formData.append('description', description);
            formData.append('price', price);
            formData.append('category_id', category_id);
            formData.append('image_url', image_url);
            formData.append('stock', stock);
            if (featured) formData.append('featured', '1');

            fetch('manage_product.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Producto actualizado exitosamente');
                    location.reload();
                } else {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al actualizar el producto');
            });
        }
        
        // Función para eliminar producto
        function deleteProduct(id) {
            if (confirm('¿Estás seguro de que quieres eliminar este producto? Esta acción no se puede deshacer.')) {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('product_id', id);
                
                fetch('manage_product.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Producto eliminado exitosamente');
                        refreshCurrentTab();
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al eliminar el producto');
                });
            }
        }
        
        // Función para editar producto (cargar datos en modal)
        function editProduct(id) {
            fetch(`manage_product.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const product = data.product;
                        document.getElementById('edit_product_id').value = product.id;
                        document.getElementById('edit_name').value = product.nombre;
                        document.getElementById('edit_description').value = product.descripcion;
                        document.getElementById('edit_price').value = product.precio;
                        document.getElementById('edit_category_id').value = product.categoria_id;
                        document.getElementById('edit_image_url').value = product.imagen;
                        document.getElementById('edit_stock').value = product.stock;
                        document.getElementById('edit_featured').checked = product.destacado == 1;
                        
                        // Mostrar modal (si usas Bootstrap)
                        const modal = new bootstrap.Modal(document.getElementById('editProductModal'));
                        modal.show();
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al cargar el producto');
                });
        }
        
        // Función para ver producto (vista rápida)
        function viewProduct(id) {
            fetch(`manage_product.php?id=${id}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const product = data.product;
                        let stockInfo = '';
                        if (product.stock > 10) {
                            stockInfo = `<span class="badge badge-success-pinche">${product.stock} unidades</span>`;
                        } else if (product.stock > 0) {
                            stockInfo = `<span class="badge badge-warning-pinche">${product.stock} unidades</span>`;
                        } else {
                            stockInfo = `<span class="badge badge-danger-pinche">Sin stock</span>`;
                        }
                        
                        const featuredInfo = product.destacado == 1 ? 
                            '<span class="badge badge-warning-pinche"><i class="fas fa-star me-1"></i>Producto Destacado</span>' : 
                            '<span class="badge bg-light text-dark">Producto Normal</span>';
                        
                        const imageDisplay = product.imagen ? 
                            `<img src="${product.imagen}" alt="${product.nombre}" style="max-width: 150px; border-radius: 8px;">` :
                            '<div class="text-muted"><i class="fas fa-image fa-2x"></i><br>Sin imagen</div>';
                        
                        const productInfo = `
                            <div class="row">
                                <div class="col-md-4 text-center mb-3">
                                    ${imageDisplay}
                                </div>
                                <div class="col-md-8">
                                    <h5 class="text-pinche-primary">${product.nombre}</h5>
                                    <p class="text-muted">${product.descripcion || 'Sin descripción'}</p>
                                    <table class="table table-sm">
                                        <tr>
                                            <td><strong>ID:</strong></td>
                                            <td>#${product.id}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Precio:</strong></td>
                                            <td class="text-pinche-primary"><strong>$${parseFloat(product.precio).toFixed(2)}</strong></td>
                                        </tr>
                                        <tr>
                                            <td><strong>Stock:</strong></td>
                                            <td>${stockInfo}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Estado:</strong></td>
                                            <td>${featuredInfo}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        `;
                        
                        // Crear modal dinámico
                        const modalHtml = `
                            <div class="modal fade" id="viewProductModal" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header bg-pinche-primary text-white">
                                            <h5 class="modal-title"><i class="fas fa-eye me-2"></i>Detalles del Producto</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            ${productInfo}
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-pinche-outline" onclick="editProduct(${product.id})" data-bs-dismiss="modal">
                                                <i class="fas fa-edit me-2"></i>Editar
                                            </button>
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        // Eliminar modal anterior si existe
                        const existingModal = document.getElementById('viewProductModal');
                        if (existingModal) {
                            existingModal.remove();
                        }
                        
                        // Agregar nuevo modal
                        document.body.insertAdjacentHTML('beforeend', modalHtml);
                        
                        // Mostrar modal
                        const modal = new bootstrap.Modal(document.getElementById('viewProductModal'));
                        modal.show();
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al cargar los detalles del producto');
                });
        }
        
        // Función para actualizar la lista de productos
        function refreshProducts() {
            location.reload();
        }

        // === FUNCIONES DE CATEGORÍAS ===
        function editCategory(id) {
            // Buscar la categoría en la tabla
            const row = event.target.closest('tr');
            const name = row.cells[1].textContent.trim();
            const description = row.cells[2].textContent.trim();
            
            const newName = prompt('Nuevo nombre de la categoría:', name);
            if (newName && newName !== name) {
                const newDescription = prompt('Nueva descripción:', description === 'Sin descripción' ? '' : description);
                
                const formData = new FormData();
                formData.append('action', 'update_category');
                formData.append('category_id', id);
                formData.append('name', newName);
                formData.append('description', newDescription || '');
                
                fetch('manage_category.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Categoría actualizada exitosamente');
                        location.reload();
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al actualizar la categoría');
                });
            }
        }

        function deleteCategory(id) {
            if (confirm('¿Estás seguro de que quieres eliminar esta categoría? Los productos de esta categoría quedarán sin categoría.')) {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('category_id', id);
                
                fetch('manage_category.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Categoría eliminada exitosamente');
                        refreshCurrentTab();
                    } else {
                        alert('Error: ' + data.error);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al eliminar la categoría');
                });
            }
        }

        // === FUNCIONES DE PEDIDOS ===
        function updateOrderStatus(orderId, newStatus) {
            const formData = new FormData();
            formData.append('order_id', orderId);
            formData.append('status', newStatus);
            
            fetch('update_order_status.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Estado del pedido actualizado');
                    location.reload();
                } else {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al actualizar el estado del pedido');
            });
        }

        function viewOrderDetails(orderId) {
            fetch(`get_order_details.php?order_id=${orderId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showOrderModal(data.order);
                } else {
                    alert('Error: ' + data.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al cargar los detalles del pedido');
            });
        }

        function showOrderModal(order) {
            const modalHtml = `
                <div class="modal fade" id="orderModal" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Detalles del Pedido #${order.id}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6>Información del Cliente</h6>
                                        <p><strong>Email:</strong> ${order.email}</p>
                                        <p><strong>Teléfono:</strong> ${order.telefono || 'No especificado'}</p>
                                        <p><strong>Dirección:</strong> ${order.direccion_envio || 'No especificada'}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <h6>Información del Pedido</h6>
                                        <p><strong>Fecha:</strong> ${new Date(order.fecha_pedido).toLocaleDateString()}</p>
                                        <p><strong>Estado:</strong> 
                                            <span class="badge ${getStatusBadgeClass(order.estado)}">${order.estado}</span>
                                        </p>
                                        <p><strong>Total:</strong> $${parseFloat(order.total).toFixed(2)}</p>
                                    </div>
                                </div>
                                ${order.notas ? `<div class="mt-3"><h6>Notas:</h6><p>${order.notas}</p></div>` : ''}
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                <button type="button" class="btn btn-primary" onclick="printOrder(${order.id})">Imprimir</button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Eliminar modal anterior si existe
            const existingModal = document.getElementById('orderModal');
            if (existingModal) {
                existingModal.remove();
            }
            
            document.body.insertAdjacentHTML('beforeend', modalHtml);
            const modal = new bootstrap.Modal(document.getElementById('orderModal'));
            modal.show();
        }

        function getStatusBadgeClass(status) {
            const classes = {
                'pendiente': 'bg-warning',
                'procesando': 'bg-info',
                'enviado': 'bg-primary',
                'entregado': 'bg-success',
                'cancelado': 'bg-danger'
            };
            return classes[status] || 'bg-secondary';
        }

        function printOrder(orderId) {
            window.open(`print_order.php?order_id=${orderId}`, '_blank');
        }

        // === FUNCIONES ADICIONALES ===
        function refreshOrders() {
            location.reload();
        }

        function filterOrders(status) {
            const rows = document.querySelectorAll('#orders tbody tr');
            rows.forEach(row => {
                if (!status) {
                    row.style.display = '';
                } else {
                    const statusCell = row.querySelector('td:nth-child(6)'); // Columna de estado
                    const rowStatus = statusCell.textContent.toLowerCase().trim();
                    row.style.display = rowStatus.includes(status) ? '' : 'none';
                }
            });
        }

        // Funciones de utilidad
        function showSuccessAlert(message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success-pinche fade-in-up';
            alertDiv.innerHTML = `<i class="fas fa-check-circle me-2"></i>${message}`;
            
            const container = document.querySelector('.container');
            container.insertBefore(alertDiv, container.firstChild);
            
            setTimeout(() => {
                alertDiv.remove();
            }, 3000);
        }

        function showErrorAlert(message) {
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-danger-pinche fade-in-up';
            alertDiv.innerHTML = `<i class="fas fa-exclamation-circle me-2"></i>${message}`;
            
            const container = document.querySelector('.container');
            container.insertBefore(alertDiv, container.firstChild);
            
            setTimeout(() => {
                alertDiv.remove();
            }, 3000);
        }

        // Auto-refresh de estadísticas cada 5 minutos
        setInterval(function() {
            if (document.getElementById('dashboard-tab').classList.contains('active')) {
                loadDashboardStats();
            }
        }, 300000); // 5 minutos

        // Dashboard Functions
        async function loadDashboardStats() {
            try {
                // Cargar estadísticas
                const statsResponse = await fetch('get_stats.php');
                const stats = await statsResponse.json();
                
                document.getElementById('total-products').textContent = stats.total_products || 0;
                document.getElementById('total-orders').textContent = stats.total_orders || 0;
                document.getElementById('total-revenue').textContent = '$' + (stats.total_revenue || 0).toLocaleString();
                document.getElementById('low-stock').textContent = stats.low_stock || 0;
                
                // Cargar top productos
                loadTopProducts(stats.top_products || []);
                
                // Cargar gráficos
                loadSalesChart(stats.monthly_sales || []);
                loadCategoryChart(stats.category_distribution || []);
                
            } catch (error) {
                console.error('Error cargando estadísticas:', error);
            }
        }

        function loadTopProducts(topProducts) {
            const container = document.getElementById('top-products');
            container.innerHTML = '';
            
            if (topProducts.length === 0) {
                container.innerHTML = '<p class="text-muted">No hay datos de productos disponibles</p>';
                return;
            }
            
            topProducts.forEach((product, index) => {
                const productItem = `
                    <div class="top-product-item">
                        <div class="rank">#${index + 1}</div>
                        <div class="product-info">
                            <strong>${product.nombre}</strong>
                            <small class="text-muted d-block">Stock: ${product.stock}</small>
                        </div>
                        <div class="product-value">$${parseFloat(product.precio).toLocaleString()}</div>
                    </div>
                `;
                container.insertAdjacentHTML('beforeend', productItem);
            });
        }

        function loadSalesChart(salesData) {
            const ctx = document.getElementById('salesChart').getContext('2d');
            
            // Generar datos de ejemplo si no hay datos
            const labels = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
            const data = salesData.length > 0 ? salesData : [120, 190, 300, 500, 200, 300, 450, 300, 250, 400, 350, 600];
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Ventas ($)',
                        data: data,
                        borderColor: '#8B5CF6',
                        backgroundColor: 'rgba(139, 92, 246, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0,0,0,0.1)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }

        function loadCategoryChart(categoryData) {
            const ctx = document.getElementById('categoryChart').getContext('2d');
            
            // Datos de ejemplo si no hay datos
            const defaultData = {
                labels: ['Máquinas', 'Tintas', 'Agujas', 'Cartuchos', 'Grips', 'Cuidado'],
                data: [15, 25, 20, 18, 12, 10]
            };
            
            const labels = categoryData.length > 0 ? categoryData.map(c => c.nombre) : defaultData.labels;
            const data = categoryData.length > 0 ? categoryData.map(c => c.total) : defaultData.data;
            
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: [
                            '#8B5CF6',
                            '#06B6D4',
                            '#10B981',
                            '#F59E0B',
                            '#EF4444',
                            '#8B5CF6'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 20
                            }
                        }
                    }
                }
            });
        }

        // Cargar dashboard al mostrar la pestaña
        document.addEventListener('DOMContentLoaded', function() {
            loadDashboardStats();
            handleAddProductForm();
            
            // Recargar stats cuando se cambie a la pestaña de dashboard
            document.getElementById('dashboard-tab').addEventListener('click', function() {
                setTimeout(loadDashboardStats, 100);
            });
            
            // Guardar estado de pestañas
            const tabs = document.querySelectorAll('[data-bs-toggle="tab"]');
            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    localStorage.setItem('activeTab', this.getAttribute('data-bs-target'));
                });
            });
            
            // Restaurar pestaña activa al cargar
            const savedTab = localStorage.getItem('activeTab');
            if (savedTab && document.querySelector(savedTab)) {
                const tabTrigger = document.querySelector(`[data-bs-target="${savedTab}"]`);
                if (tabTrigger) {
                    const tab = new bootstrap.Tab(tabTrigger);
                    tab.show();
                }
            }
        });
        
        // Función para refrescar solo la pestaña actual sin cambiar de vista
        function refreshCurrentTab() {
            const activeTab = document.querySelector('.tab-pane.active');
            if (activeTab) {
                // Guarda la pestaña actual antes de recargar
                localStorage.setItem('activeTab', '#' + activeTab.id);
            }
            // Recarga la página, pero mantendrá la pestaña activa gracias al localStorage
            location.reload();
        }
    </script>
</body>
</html>