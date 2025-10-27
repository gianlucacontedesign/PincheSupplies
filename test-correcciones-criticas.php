<?php
/**
 * VERIFICACIÓN DE CORRECCIONES CRÍTICAS
 * Prueba que todos los errores críticos fueron corregidos
 */

session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

// Inicializar base de datos
$database = new Database();
$db = $database->getConnection();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test de Correcciones Críticas - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
    <style>
        .test-container { margin: 2rem 0; }
        .test-success { color: #28a745; font-weight: bold; }
        .test-error { color: #dc3545; font-weight: bold; }
        .test-warning { color: #ffc107; font-weight: bold; }
        .test-card { border-left: 4px solid #007bff; }
        .status-badge { font-size: 0.8rem; padding: 0.25rem 0.5rem; border-radius: 0.25rem; }
        .bg-success-light { background-color: #d4edda; color: #155724; }
        .bg-danger-light { background-color: #f8d7da; color: #721c24; }
        .bg-warning-light { background-color: #fff3cd; color: #856404; }
    </style>
</head>
<body>
    <div class="container my-4">
        <div class="text-center mb-4">
            <h1 class="display-4"><i class="fas fa-cogs"></i> Test de Correcciones Críticas</h1>
            <p class="lead">Verificación automática de errores corregidos</p>
            <small class="text-muted">Fecha: <?= date('Y-m-d H:i:s') ?></small>
        </div>

        <div class="row">
            <div class="col-12">
                
                <!-- Test 1: Vista vista_categorias_completa -->
                <div class="card test-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-database"></i> Test 1: Vista vista_categorias_completa</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            $stmt = $db->query("SELECT COUNT(*) as total FROM vista_categorias_completa");
                            $result = $stmt->fetch();
                            echo '<span class="status-badge bg-success-light"><i class="fas fa-check"></i> PASÓ</span>';
                            echo '<p class="mt-2">✅ Vista existe y funciona correctamente. Total de registros: ' . $result['total'] . '</p>';
                            
                            // Probar la consulta específica de productos.php
                            $test_query = "SELECT * FROM vista_categorias_completa WHERE activo = 1 ORDER BY COALESCE(parent_id, id), orden, nombre";
                            $test_stmt = $db->query($test_query);
                            $test_results = $test_stmt->fetchAll();
                            echo '<p class="text-success">✅ Consulta de productos.php funciona correctamente (' . count($test_results) . ' categorías activas)</p>';
                            
                        } catch (Exception $e) {
                            echo '<span class="status-badge bg-danger-light"><i class="fas fa-times"></i> FALLÓ</span>';
                            echo '<p class="mt-2 test-error">❌ Error: ' . $e->getMessage() . '</p>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Test 2: Referencias CSS corregidas -->
                <div class="card test-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-file-css"></i> Test 2: Referencias CSS</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $css_files = [
                            'carrito.php' => 'css/main.css',
                            'contacto.php' => 'css/main.css',
                            'index.php' => 'css/main.css',
                            'productos.php' => 'css/main.css'
                        ];
                        
                        $all_css_ok = true;
                        
                        foreach ($css_files as $file => $expected_css) {
                            if (file_exists($file)) {
                                $content = file_get_contents($file);
                                if (strpos($content, $expected_css) !== false) {
                                    echo '<p class="text-success">✅ ' . $file . ' → referencia ' . $expected_css . ' correctamente</p>';
                                } else {
                                    echo '<p class="test-error">❌ ' . $file . ' → NO referencia ' . $expected_css . '</p>';
                                    $all_css_ok = false;
                                }
                            } else {
                                echo '<p class="test-warning">⚠️ ' . $file . ' → archivo no encontrado</p>';
                            }
                        }
                        
                        if ($all_css_ok) {
                            echo '<span class="status-badge bg-success-light"><i class="fas fa-check"></i> PASÓ</span>';
                        } else {
                            echo '<span class="status-badge bg-danger-light"><i class="fas fa-times"></i> FALLÓ</span>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Test 3: Header y función generateCategoriesMenu -->
                <div class="card test-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-code"></i> Test 3: Header y generateCategoriesMenu</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            // Probar la función directamente
                            $menu_html = generateCategoriesMenu($db);
                            
                            if (!empty($menu_html)) {
                                echo '<span class="status-badge bg-success-light"><i class="fas fa-check"></i> PASÓ</span>';
                                echo '<p class="mt-2 text-success">✅ Función generateCategoriesMenu() ejecuta correctamente</p>';
                                echo '<p class="text-success">✅ HTML generado: ' . strlen($menu_html) . ' caracteres</p>';
                                
                                // Mostrar una muestra del HTML generado
                                echo '<details class="mt-2">';
                                echo '<summary>Ver muestra del HTML generado</summary>';
                                echo '<pre class="bg-light p-2 mt-2" style="font-size: 0.8rem;">' . htmlspecialchars(substr($menu_html, 0, 300)) . '...</pre>';
                                echo '</details>';
                            } else {
                                echo '<span class="status-badge bg-warning-light"><i class="fas fa-exclamation-triangle"></i> ADVERTENCIA</span>';
                                echo '<p class="mt-2 test-warning">⚠️ Función ejecuta pero retorna HTML vacío (posiblemente no hay categorías)</p>';
                            }
                            
                        } catch (Exception $e) {
                            echo '<span class="status-badge bg-danger-light"><i class="fas fa-times"></i> FALLÓ</span>';
                            echo '<p class="mt-2 test-error">❌ Error en generateCategoriesMenu(): ' . $e->getMessage() . '</p>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Test 4: Conexión de base de datos -->
                <div class="card test-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-database"></i> Test 4: Conexión de Base de Datos</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            if ($db) {
                                // Probar consulta básica
                                $stmt = $db->query("SELECT COUNT(*) as total FROM usuarios_admin");
                                $admin_count = $stmt->fetch()['total'];
                                
                                $stmt2 = $db->query("SELECT COUNT(*) as total FROM categorias");
                                $cat_count = $stmt2->fetch()['total'];
                                
                                $stmt3 = $db->query("SELECT COUNT(*) as total FROM productos");
                                $prod_count = $stmt3->fetch()['total'];
                                
                                echo '<span class="status-badge bg-success-light"><i class="fas fa-check"></i> PASÓ</span>';
                                echo '<div class="mt-2">';
                                echo '<p class="text-success">✅ Conexión exitosa a SQLite</p>';
                                echo '<p class="text-info">📊 Usuarios admin: ' . $admin_count . '</p>';
                                echo '<p class="text-info">📊 Categorías: ' . $cat_count . '</p>';
                                echo '<p class="text-info">📊 Productos: ' . $prod_count . '</p>';
                                echo '</div>';
                                
                            } else {
                                echo '<span class="status-badge bg-danger-light"><i class="fas fa-times"></i> FALLÓ</span>';
                                echo '<p class="mt-2 test-error">❌ No se pudo establecer conexión con la base de datos</p>';
                            }
                            
                        } catch (Exception $e) {
                            echo '<span class="status-badge bg-danger-light"><i class="fas fa-times"></i> FALLÓ</span>';
                            echo '<p class="mt-2 test-error">❌ Error de conexión: ' . $e->getMessage() . '</p>';
                        }
                        ?>
                    </div>
                </div>

                <!-- Test 5: Estructura del header -->
                <div class="card test-card mb-3">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-heading"></i> Test 5: Inclusión del Header</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        try {
                            ob_start();
                            include 'includes/header.php';
                            $header_output = ob_get_clean();
                            
                            if (!empty($header_output)) {
                                echo '<span class="status-badge bg-success-light"><i class="fas fa-check"></i> PASÓ</span>';
                                echo '<p class="mt-2 text-success">✅ Header incluido correctamente sin errores PHP</p>';
                                echo '<p class="text-success">✅ Tamaño del output: ' . strlen($header_output) . ' caracteres</p>';
                            } else {
                                echo '<span class="status-badge bg-warning-light"><i class="fas fa-exclamation-triangle"></i> ADVERTENCIA</span>';
                                echo '<p class="mt-2 test-warning">⚠️ Header incluido pero con output vacío</p>';
                            }
                            
                        } catch (Exception $e) {
                            echo '<span class="status-badge bg-danger-light"><i class="fas fa-times"></i> FALLÓ</span>';
                            echo '<p class="mt-2 test-error">❌ Error al incluir header: ' . $e->getMessage() . '</p>';
                        }
                        ?>
                    </div>
                </div>

            </div>
        </div>

        <!-- Resumen Final -->
        <div class="alert alert-info mt-4">
            <h4 class="alert-heading"><i class="fas fa-info-circle"></i> Resultado del Test</h4>
            <p>Si todos los tests muestran <span class="status-badge bg-success-light"><i class="fas fa-check"></i> PASÓ</span>, entonces las correcciones críticas fueron aplicadas exitosamente.</p>
            <hr>
            <p class="mb-0">
                <strong>Archivos corregidos:</strong>
                <code>carrito.php</code>, 
                <code>contacto.php</code>, 
                <code>includes/header.php</code>,
                <strong>Vista DB:</strong> <code>vista_categorias_completa</code>
            </p>
        </div>
        
        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-pinche">
                <i class="fas fa-home"></i> Volver a Inicio
            </a>
            <a href="productos.php" class="btn btn-outline-pinche ms-2">
                <i class="fas fa-box"></i> Probar Productos
            </a>
            <a href="admin/" class="btn btn-outline-secondary ms-2">
                <i class="fas fa-cog"></i> Panel Admin
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
