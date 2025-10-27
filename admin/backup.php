<?php
require_once 'includes/auth-simple.php';
require_once 'includes/database.php';

// Requerir autenticación
requireAuth();

$page_title = "Backup de Base de Datos";
$message = '';
$error = '';

// Procesar backup
if (isset($_POST['crear_backup'])) {
    try {
        $db = getDB();
        
        // Crear directorio de backups si no existe
        $backupDir = 'backups/';
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0777, true);
        }
        
        // Nombre del archivo de backup
        $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
        $filepath = $backupDir . $filename;
        
        // Obtener todas las tablas
        $stmt = $db->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        $backup = "-- Backup generado el " . date('Y-m-d H:i:s') . "\n";
        $backup .= "-- Base de datos: pinche_supplies\n";
        $backup .= "-- Generado por: Panel Admin Pinche Supplies\n\n";
        $backup .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
        
        foreach ($tables as $table) {
            // Estructura de la tabla
            $stmt = $db->query("SHOW CREATE TABLE `$table`");
            $create = $stmt->fetch();
            $backup .= "-- Estructura de la tabla `$table`\n";
            $backup .= "DROP TABLE IF EXISTS `$table`;\n";
            $backup .= $create['Create Table'] . ";\n\n";
            
            // Datos de la tabla
            $stmt = $db->query("SELECT * FROM `$table`");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (!empty($rows)) {
                $backup .= "-- Datos de la tabla `$table`\n";
                $backup .= "INSERT INTO `$table` VALUES\n";
                
                $values = [];
                foreach ($rows as $row) {
                    $rowValues = array_map(function($value) use ($db) {
                        return $value === null ? 'NULL' : $db->quote($value);
                    }, array_values($row));
                    $values[] = '(' . implode(', ', $rowValues) . ')';
                }
                
                $backup .= implode(",\n", $values) . ";\n\n";
            }
        }
        
        $backup .= "SET FOREIGN_KEY_CHECKS=1;\n";
        
        // Guardar archivo
        if (file_put_contents($filepath, $backup)) {
            $message = "Backup creado exitosamente: $filename";
            
            // Si se solicita descarga directa
            if (isset($_POST['descargar_directo'])) {
                header('Content-Type: application/octet-stream');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                header('Content-Length: ' . filesize($filepath));
                readfile($filepath);
                exit;
            }
        } else {
            $error = 'Error al crear el archivo de backup';
        }
        
    } catch (Exception $e) {
        $error = 'Error al crear backup: ' . $e->getMessage();
    }
}

// Descargar backup existente
if (isset($_GET['download'])) {
    $filename = basename($_GET['download']);
    $filepath = 'backups/' . $filename;
    
    if (file_exists($filepath) && pathinfo($filename, PATHINFO_EXTENSION) === 'sql') {
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    } else {
        $error = 'Archivo no encontrado';
    }
}

// Eliminar backup
if (isset($_GET['delete'])) {
    $filename = basename($_GET['delete']);
    $filepath = 'backups/' . $filename;
    
    if (file_exists($filepath) && pathinfo($filename, PATHINFO_EXTENSION) === 'sql') {
        if (unlink($filepath)) {
            $message = 'Backup eliminado: ' . $filename;
        } else {
            $error = 'Error al eliminar el backup';
        }
    } else {
        $error = 'Archivo no encontrado';
    }
}

// Obtener lista de backups existentes
$backups = [];
$backupDir = 'backups/';
if (is_dir($backupDir)) {
    $files = glob($backupDir . '*.sql');
    foreach ($files as $file) {
        $backups[] = [
            'filename' => basename($file),
            'size' => filesize($file),
            'date' => filemtime($file)
        ];
    }
    // Ordenar por fecha (más reciente primero)
    usort($backups, function($a, $b) {
        return $b['date'] - $a['date'];
    });
}

// Obtener información de la base de datos
$dbInfo = [];
try {
    $db = getDB();
    
    // Número de tablas
    $stmt = $db->query("SHOW TABLES");
    $dbInfo['tablas'] = $stmt->rowCount();
    
    // Tamaño de la base de datos
    $stmt = $db->query("
        SELECT 
            ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb
        FROM information_schema.tables 
        WHERE table_schema = 'pinche_supplies'
    ");
    $result = $stmt->fetch();
    $dbInfo['tamaño'] = $result['size_mb'] ?? 0;
    
    // Número de registros totales aproximados
    $stmt = $db->query("
        SELECT SUM(table_rows) as total_rows
        FROM information_schema.tables 
        WHERE table_schema = 'pinche_supplies'
    ");
    $result = $stmt->fetch();
    $dbInfo['registros'] = $result['total_rows'] ?? 0;
    
} catch (Exception $e) {
    $dbInfo = ['tablas' => 0, 'tamaño' => 0, 'registros' => 0];
}

// Include header
include 'includes/admin-header.php';
?>

<!-- Page Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0">
            <i class="fas fa-download"></i> Backup de Base de Datos
        </h1>
        <p class="text-muted">Crear y gestionar respaldos de la base de datos</p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="dashboard-simple.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Backup</li>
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

<div class="row">
    <!-- Información de la Base de Datos -->
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-database"></i> Información de la BD
                </h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span>Número de Tablas</span>
                        <span class="badge bg-primary rounded-pill"><?php echo $dbInfo['tablas']; ?></span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span>Tamaño de BD</span>
                        <span class="badge bg-info rounded-pill"><?php echo $dbInfo['tamaño']; ?> MB</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span>Total Registros</span>
                        <span class="badge bg-success rounded-pill"><?php echo number_format($dbInfo['registros']); ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Crear Nuevo Backup -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-plus-circle"></i> Crear Nuevo Backup
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">
                    Crea un respaldo completo de la base de datos incluyendo estructura y datos.
                </p>
                
                <form method="POST">
                    <div class="d-grid gap-2">
                        <button type="submit" name="crear_backup" class="btn btn-primary">
                            <i class="fas fa-save"></i> Crear Backup
                        </button>
                        
                        <button type="submit" name="crear_backup" onclick="document.querySelector('input[name=descargar_directo]').value='1'" class="btn btn-success">
                            <i class="fas fa-download"></i> Crear y Descargar
                        </button>
                    </div>
                    <input type="hidden" name="descargar_directo" value="">
                </form>
                
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i>
                        El backup incluye todas las tablas y datos de la base de datos.
                    </small>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Lista de Backups -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list"></i> Backups Disponibles
                </h5>
                <span class="badge bg-primary"><?php echo count($backups); ?> archivos</span>
            </div>
            <div class="card-body">
                <?php if (!empty($backups)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Archivo</th>
                                    <th>Fecha</th>
                                    <th>Tamaño</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($backups as $backup): ?>
                                    <tr>
                                        <td>
                                            <i class="fas fa-file-code text-primary me-2"></i>
                                            <strong><?php echo htmlspecialchars($backup['filename']); ?></strong>
                                        </td>
                                        <td>
                                            <span class="text-muted">
                                                <?php echo date('d/m/Y H:i:s', $backup['date']); ?>
                                            </span>
                                            <br>
                                            <small class="text-muted">
                                                <?php 
                                                $diff = time() - $backup['date'];
                                                if ($diff < 3600) {
                                                    echo 'Hace ' . round($diff / 60) . ' min';
                                                } elseif ($diff < 86400) {
                                                    echo 'Hace ' . round($diff / 3600) . ' horas';
                                                } else {
                                                    echo 'Hace ' . round($diff / 86400) . ' días';
                                                }
                                                ?>
                                            </small>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?php 
                                                $size = $backup['size'];
                                                if ($size > 1024 * 1024) {
                                                    echo round($size / (1024 * 1024), 2) . ' MB';
                                                } elseif ($size > 1024) {
                                                    echo round($size / 1024, 2) . ' KB';
                                                } else {
                                                    echo $size . ' B';
                                                }
                                                ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="?download=<?php echo urlencode($backup['filename']); ?>" 
                                                   class="btn btn-outline-primary" title="Descargar">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                                <a href="?delete=<?php echo urlencode($backup['filename']); ?>" 
                                                   class="btn btn-outline-danger" title="Eliminar"
                                                   onclick="return confirm('¿Estás seguro de eliminar este backup?')">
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
                        <i class="fas fa-download fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No hay backups disponibles</p>
                        <p class="text-muted">Crea tu primer backup usando el botón de arriba</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Información Adicional -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-info-circle"></i> Información Importante
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6><i class="fas fa-shield-alt text-success"></i> Recomendaciones de Seguridad</h6>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check text-success me-2"></i> Realiza backups regularmente</li>
                    <li><i class="fas fa-check text-success me-2"></i> Almacena backups en ubicaciones seguras</li>
                    <li><i class="fas fa-check text-success me-2"></i> Verifica la integridad de los backups</li>
                    <li><i class="fas fa-check text-success me-2"></i> Mantén múltiples copias de seguridad</li>
                </ul>
            </div>
            
            <div class="col-md-6">
                <h6><i class="fas fa-exclamation-triangle text-warning"></i> Consideraciones</h6>
                <ul class="list-unstyled">
                    <li><i class="fas fa-info text-info me-2"></i> Los backups incluyen TODOS los datos</li>
                    <li><i class="fas fa-info text-info me-2"></i> El proceso puede tomar tiempo en BD grandes</li>
                    <li><i class="fas fa-info text-info me-2"></i> Los archivos se almacenan en la carpeta /backups</li>
                    <li><i class="fas fa-info text-info me-2"></i> Elimina backups antiguos para liberar espacio</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
include 'includes/admin-footer.php';
?>