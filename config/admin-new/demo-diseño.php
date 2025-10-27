<?php
require_once 'includes/auth-simple.php';

// Requerir autenticación
requireAuth();

$page_title = "Demostración de Diseño";

// Include header
include 'includes/admin-header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">
            <i class="fas fa-paint-brush"></i> Demostración de Diseño
        </h1>
        <p class="text-muted">Vista previa de todos los componentes del nuevo diseño</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="dashboard-simple.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Demo Diseño</li>
        </ol>
    </nav>
</div>

<!-- Alerts Demo -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-bell"></i> Alertas y Mensajes</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <strong>¡Éxito!</strong> Operación completada correctamente.
        </div>
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> <strong>Advertencia</strong> Revisa los datos antes de continuar.
        </div>
        <div class="alert alert-danger">
            <i class="fas fa-times-circle"></i> <strong>Error</strong> No se pudo completar la operación.
        </div>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> <strong>Información</strong> Este es un mensaje informativo.
        </div>
    </div>
</div>

<!-- Buttons Demo -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-hand-pointer"></i> Botones y Controles</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Botones Principales</h6>
                <div class="d-flex gap-2 mb-3 flex-wrap">
                    <button class="btn btn-primary"><i class="fas fa-plus"></i> Primario</button>
                    <button class="btn btn-secondary"><i class="fas fa-edit"></i> Secundario</button>
                    <button class="btn btn-success"><i class="fas fa-check"></i> Éxito</button>
                    <button class="btn btn-warning"><i class="fas fa-exclamation"></i> Advertencia</button>
                    <button class="btn btn-danger"><i class="fas fa-trash"></i> Peligro</button>
                </div>
                
                <h6>Botones Outline</h6>
                <div class="d-flex gap-2 mb-3 flex-wrap">
                    <button class="btn btn-outline-primary">Outline Primario</button>
                    <button class="btn btn-outline-secondary">Outline Secundario</button>
                    <button class="btn btn-outline-success">Outline Éxito</button>
                </div>
                
                <h6>Tamaños</h6>
                <div class="d-flex gap-2 mb-3 align-items-center flex-wrap">
                    <button class="btn btn-primary btn-sm">Pequeño</button>
                    <button class="btn btn-primary">Normal</button>
                    <button class="btn btn-primary btn-lg">Grande</button>
                </div>
            </div>
            
            <div class="col-md-6">
                <h6>Badges</h6>
                <div class="mb-3">
                    <span class="badge bg-primary me-1">Primario</span>
                    <span class="badge bg-secondary me-1">Secundario</span>
                    <span class="badge bg-success me-1">Éxito</span>
                    <span class="badge bg-warning me-1">Advertencia</span>
                    <span class="badge bg-danger me-1">Peligro</span>
                </div>
                
                <h6>Colores de Texto</h6>
                <div class="mb-3">
                    <p class="text-primary">Texto primario</p>
                    <p class="text-success">Texto de éxito</p>
                    <p class="text-warning">Texto de advertencia</p>
                    <p class="text-danger">Texto de peligro</p>
                    <p class="text-muted">Texto silenciado</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Cards Demo -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Cards de Estadísticas</h5>
    </div>
    <div class="card-body">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-number">124</div>
                        <div class="stat-label">Productos</div>
                    </div>
                    <div class="text-primary">
                        <i class="fas fa-box fa-3x"></i>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-number">56</div>
                        <div class="stat-label">Categorías</div>
                    </div>
                    <div class="text-success">
                        <i class="fas fa-tags fa-3x"></i>
                    </div>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-number">89</div>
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
                        <div class="stat-number">$12,450</div>
                        <div class="stat-label">Ingresos</div>
                    </div>
                    <div class="text-warning">
                        <i class="fas fa-dollar-sign fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Forms Demo -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-edit"></i> Formularios</h5>
    </div>
    <div class="card-body">
        <form class="row g-3">
            <div class="col-md-6">
                <label for="demoInput1" class="form-label">Input Normal</label>
                <input type="text" class="form-control" id="demoInput1" placeholder="Escribir aquí...">
            </div>
            
            <div class="col-md-6">
                <label for="demoSelect" class="form-label">Select</label>
                <select class="form-select" id="demoSelect">
                    <option selected>Elegir opción...</option>
                    <option value="1">Opción 1</option>
                    <option value="2">Opción 2</option>
                    <option value="3">Opción 3</option>
                </select>
            </div>
            
            <div class="col-md-6">
                <label for="demoInputGroup" class="form-label">Input con Icono</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                    <input type="text" class="form-control" id="demoInputGroup" placeholder="Usuario">
                </div>
            </div>
            
            <div class="col-md-6">
                <label for="demoMoney" class="form-label">Input con Símbolo</label>
                <div class="input-group">
                    <span class="input-group-text">$</span>
                    <input type="number" class="form-control" id="demoMoney" placeholder="0.00">
                </div>
            </div>
            
            <div class="col-12">
                <label for="demoTextarea" class="form-label">Textarea</label>
                <textarea class="form-control" id="demoTextarea" rows="3" placeholder="Escribir descripción..."></textarea>
            </div>
            
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="demoCheck">
                    <label class="form-check-label" for="demoCheck">
                        Acepto los términos y condiciones
                    </label>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Table Demo -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-table"></i> Tabla de Datos</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Estado</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td><strong>Producto Demo 1</strong></td>
                        <td><span class="badge bg-success">Activo</span></td>
                        <td><strong class="text-success">$29.99</strong></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-primary"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td><strong>Producto Demo 2</strong></td>
                        <td><span class="badge bg-secondary">Inactivo</span></td>
                        <td><strong class="text-success">$49.99</strong></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-primary"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td><strong>Producto Demo 3</strong></td>
                        <td><span class="badge bg-warning">Pendiente</span></td>
                        <td><strong class="text-success">$19.99</strong></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-primary"><i class="fas fa-edit"></i></button>
                                <button class="btn btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Colors Demo -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-palette"></i> Paleta de Colores Pinche Supplies</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6>Colores Principales</h6>
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <div class="p-3 text-white text-center" style="background: #8B5CF6; border-radius: 8px;">
                        <small><strong>Violeta Primario</strong><br>#8B5CF6</small>
                    </div>
                    <div class="p-3 text-white text-center" style="background: #1a1a1a; border-radius: 8px;">
                        <small><strong>Negro Principal</strong><br>#1a1a1a</small>
                    </div>
                    <div class="p-3 text-dark text-center border" style="background: #ffffff; border-radius: 8px;">
                        <small><strong>Blanco</strong><br>#ffffff</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <h6>Colores de Estado</h6>
                <div class="d-flex flex-wrap gap-2">
                    <div class="p-3 text-white text-center" style="background: #10b981; border-radius: 8px;">
                        <small><strong>Éxito</strong><br>#10b981</small>
                    </div>
                    <div class="p-3 text-white text-center" style="background: #f59e0b; border-radius: 8px;">
                        <small><strong>Advertencia</strong><br>#f59e0b</small>
                    </div>
                    <div class="p-3 text-white text-center" style="background: #dc3545; border-radius: 8px;">
                        <small><strong>Peligro</strong><br>#dc3545</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="text-center">
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i>
        <strong>¡Diseño Completo!</strong> Este es el nuevo diseño unificado del panel de administración de Pinche Supplies.
        Todos los componentes mantienen la consistencia visual con el sitio principal.
    </div>
</div>

<?php
// Include footer
include 'includes/admin-footer.php';
?>