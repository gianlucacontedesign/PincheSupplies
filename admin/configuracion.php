<?php
require_once 'includes/auth-simple.php';
require_once 'includes/database.php';

// Requerir autenticación
requireAuth();

$page_title = "Configuración del Sistema";
$message = '';
$error = '';

// Procesar configuración
if ($_POST) {
    $configuracion = [
        'nombre_sitio' => trim($_POST['nombre_sitio'] ?? ''),
        'email_contacto' => trim($_POST['email_contacto'] ?? ''),
        'telefono_contacto' => trim($_POST['telefono_contacto'] ?? ''),
        'direccion' => trim($_POST['direccion'] ?? ''),
        'moneda' => trim($_POST['moneda'] ?? 'USD'),
        'zona_horaria' => trim($_POST['zona_horaria'] ?? 'America/Mexico_City'),
        'productos_por_pagina' => intval($_POST['productos_por_pagina'] ?? 12),
        'permitir_stock_negativo' => isset($_POST['permitir_stock_negativo']),
        'notificar_stock_bajo' => isset($_POST['notificar_stock_bajo']),
        'stock_minimo_alerta' => intval($_POST['stock_minimo_alerta'] ?? 5)
    ];
    
    // Guardar en archivo JSON (en un sistema real usarías base de datos)
    $configFile = 'config/configuracion.json';
    if (!is_dir('config')) {
        mkdir('config', 0777, true);
    }
    
    if (file_put_contents($configFile, json_encode($configuracion, JSON_PRETTY_PRINT))) {
        $message = 'Configuración guardada exitosamente';
    } else {
        $error = 'Error al guardar la configuración';
    }
}

// Cargar configuración actual
$configFile = 'config/configuracion.json';
$configuracion = [];
if (file_exists($configFile)) {
    $configuracion = json_decode(file_get_contents($configFile), true) ?? [];
}

// Configuración por defecto
$configuracion = array_merge([
    'nombre_sitio' => 'Pinche Supplies',
    'email_contacto' => 'admin@pinchesupplies.com',
    'telefono_contacto' => '',
    'direccion' => '',
    'moneda' => 'USD',
    'zona_horaria' => 'America/Mexico_City',
    'productos_por_pagina' => 12,
    'permitir_stock_negativo' => false,
    'notificar_stock_bajo' => true,
    'stock_minimo_alerta' => 5
], $configuracion);

// Include header
include 'includes/admin-header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">
            <i class="fas fa-cog"></i> Configuración del Sistema
        </h1>
        <p class="text-muted">Administra la configuración general del sitio</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="dashboard-simple.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Configuración</li>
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

<form method="POST">
    <div class="row">
        <!-- Información General -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle"></i> Información General
                    </h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="nombre_sitio" class="form-label">Nombre del Sitio *</label>
                        <input type="text" class="form-control" id="nombre_sitio" name="nombre_sitio" 
                               value="<?php echo htmlspecialchars($configuracion['nombre_sitio']); ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email_contacto" class="form-label">Email de Contacto</label>
                        <input type="email" class="form-control" id="email_contacto" name="email_contacto" 
                               value="<?php echo htmlspecialchars($configuracion['email_contacto']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="telefono_contacto" class="form-label">Teléfono de Contacto</label>
                        <input type="text" class="form-control" id="telefono_contacto" name="telefono_contacto" 
                               value="<?php echo htmlspecialchars($configuracion['telefono_contacto']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="direccion" class="form-label">Dirección</label>
                        <textarea class="form-control" id="direccion" name="direccion" rows="3"><?php echo htmlspecialchars($configuracion['direccion']); ?></textarea>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Configuración de Tienda -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-store"></i> Configuración de Tienda
                    </h5>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label for="moneda" class="form-label">Moneda</label>
                        <select class="form-select" id="moneda" name="moneda">
                            <option value="USD" <?php echo $configuracion['moneda'] === 'USD' ? 'selected' : ''; ?>>USD - Dólar Americano</option>
                            <option value="MXN" <?php echo $configuracion['moneda'] === 'MXN' ? 'selected' : ''; ?>>MXN - Peso Mexicano</option>
                            <option value="EUR" <?php echo $configuracion['moneda'] === 'EUR' ? 'selected' : ''; ?>>EUR - Euro</option>
                            <option value="ARS" <?php echo $configuracion['moneda'] === 'ARS' ? 'selected' : ''; ?>>ARS - Peso Argentino</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="zona_horaria" class="form-label">Zona Horaria</label>
                        <select class="form-select" id="zona_horaria" name="zona_horaria">
                            <option value="America/Mexico_City" <?php echo $configuracion['zona_horaria'] === 'America/Mexico_City' ? 'selected' : ''; ?>>Ciudad de México</option>
                            <option value="America/Buenos_Aires" <?php echo $configuracion['zona_horaria'] === 'America/Buenos_Aires' ? 'selected' : ''; ?>>Buenos Aires</option>
                            <option value="America/New_York" <?php echo $configuracion['zona_horaria'] === 'America/New_York' ? 'selected' : ''; ?>>Nueva York</option>
                            <option value="Europe/Madrid" <?php echo $configuracion['zona_horaria'] === 'Europe/Madrid' ? 'selected' : ''; ?>>Madrid</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="productos_por_pagina" class="form-label">Productos por Página</label>
                        <input type="number" class="form-control" id="productos_por_pagina" name="productos_por_pagina" 
                               min="1" max="100" value="<?php echo $configuracion['productos_por_pagina']; ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Configuración de Inventario -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-boxes"></i> Configuración de Inventario
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="permitir_stock_negativo" 
                               name="permitir_stock_negativo" 
                               <?php echo $configuracion['permitir_stock_negativo'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="permitir_stock_negativo">
                            Permitir Stock Negativo
                        </label>
                        <small class="form-text text-muted">Permite vender productos aunque no haya stock disponible</small>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="notificar_stock_bajo" 
                               name="notificar_stock_bajo" 
                               <?php echo $configuracion['notificar_stock_bajo'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="notificar_stock_bajo">
                            Notificar Stock Bajo
                        </label>
                        <small class="form-text text-muted">Envía alertas cuando el stock esté bajo</small>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <label for="stock_minimo_alerta" class="form-label">Stock Mínimo para Alerta</label>
                    <input type="number" class="form-control" id="stock_minimo_alerta" name="stock_minimo_alerta" 
                           min="0" value="<?php echo $configuracion['stock_minimo_alerta']; ?>">
                    <small class="form-text text-muted">Cantidad mínima antes de mostrar alerta</small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Información del Sistema -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-server"></i> Información del Sistema
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6>Información del Servidor</h6>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>PHP Version:</span>
                            <strong><?php echo PHP_VERSION; ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Servidor Web:</span>
                            <strong><?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'No disponible'; ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Memoria PHP:</span>
                            <strong><?php echo ini_get('memory_limit'); ?></strong>
                        </li>
                    </ul>
                </div>
                
                <div class="col-md-6">
                    <h6>Información de la Base de Datos</h6>
                    <?php
                    try {
                        $db = getDB();
                        $version = $db->query('SELECT VERSION() as version')->fetch();
                        ?>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Estado Conexión:</span>
                                <strong class="text-success">Conectado</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Versión MySQL:</span>
                                <strong><?php echo $version['version'] ?? 'No disponible'; ?></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Base de Datos:</span>
                                <strong>pinche_supplies</strong>
                            </li>
                        </ul>
                        <?php
                    } catch (Exception $e) {
                        ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            Error de conexión: <?php echo htmlspecialchars($e->getMessage()); ?>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Botones de Acción -->
    <div class="card">
        <div class="card-body text-center">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-save"></i> Guardar Configuración
            </button>
            
            <a href="dashboard-simple.php" class="btn btn-secondary btn-lg">
                <i class="fas fa-arrow-left"></i> Volver al Dashboard
            </a>
        </div>
    </div>
</form>

<?php
// Include footer
include 'includes/admin-footer.php';
?>