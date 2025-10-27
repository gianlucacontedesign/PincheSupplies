<?php
/**
 * DIAGNÓSTICO COMPLETO DE LA APLICACIÓN
 * Identifica problemas críticos que impiden el funcionamiento
 */

session_start();
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnóstico Completo - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .diagnostic-pass { color: #28a745; font-weight: bold; }
        .diagnostic-fail { color: #dc3545; font-weight: bold; }
        .diagnostic-warn { color: #ffc107; font-weight: bold; }
        .code-block { background: #f8f9fa; padding: 1rem; border-left: 4px solid #007bff; }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-4"><i class="fas fa-stethoscope"></i> Diagnóstico Completo</h1>
            <p class="lead">Análisis exhaustivo para identificar problemas</p>
        </div>

        <!-- Test 1: CSS Loading -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-palette"></i> Test 1: Carga de CSS y JavaScript</h5>
            </div>
            <div class="card-body">
                <?php
                $css_files = [
                    'css/main.css' => 'CSS Principal',
                    'js/main.js' => 'JavaScript Principal'
                ];
                
                foreach ($css_files as $file => $desc) {
                    if (file_exists($file)) {
                        $size = filesize($file);
                        echo "<p class='diagnostic-pass'><i class='fas fa-check'></i> $desc: ✅ Existe ($size bytes)</p>";
                    } else {
                        echo "<p class='diagnostic-fail'><i class='fas fa-times'></i> $desc: ❌ No encontrado</p>";
                    }
                }
                ?>
                
                <!-- Test de CSS en vivo -->
                <div class="alert alert-info">
                    <h6>Test de estilos CSS:</h6>
                    <div class="btn btn-pinche mb-2">Botón Pinche (debe ser violeta)</div><br>
                    <div class="dropdown">
                        <div class="dropdown-menu" style="position: static; display: block; opacity: 1;">
                            <div class="dropdown-item">Item de menú (debe ser visible)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Test 2: Base de Datos -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-database"></i> Test 2: Base de Datos</h5>
            </div>
            <div class="card-body">
                <?php
                if ($db) {
                    echo "<p class='diagnostic-pass'><i class='fas fa-check'></i> Conexión DB: ✅ Conectada</p>";
                    
                    // Test tablas principales
                    $tables = ['usuarios_admin', 'categorias', 'productos', 'pedidos'];
                    foreach ($tables as $table) {
                        try {
                            $stmt = $db->query("SELECT COUNT(*) as count FROM $table");
                            $count = $stmt->fetch()['count'];
                            echo "<p class='diagnostic-pass'><i class='fas fa-table'></i> Tabla $table: ✅ $count registros</p>";
                        } catch (Exception $e) {
                            echo "<p class='diagnostic-fail'><i class='fas fa-times'></i> Tabla $table: ❌ Error: " . $e->getMessage() . "</p>";
                        }
                    }
                    
                    // Test vista
                    try {
                        $stmt = $db->query("SELECT COUNT(*) as count FROM vista_categorias_completa");
                        $count = $stmt->fetch()['count'];
                        echo "<p class='diagnostic-pass'><i class='fas fa-eye'></i> Vista vista_categorias_completa: ✅ $count registros</p>";
                    } catch (Exception $e) {
                        echo "<p class='diagnostic-fail'><i class='fas fa-times'></i> Vista vista_categorias_completa: ❌ " . $e->getMessage() . "</p>";
                    }
                } else {
                    echo "<p class='diagnostic-fail'><i class='fas fa-times'></i> Conexión DB: ❌ Sin conexión</p>";
                }
                ?>
            </div>
        </div>

        <!-- Test 3: Funciones PHP -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-code"></i> Test 3: Funciones PHP</h5>
            </div>
            <div class="card-body">
                <?php
                // Test función generateCategoriesMenu
                try {
                    $menu_html = generateCategoriesMenu($db);
                    if (!empty($menu_html)) {
                        echo "<p class='diagnostic-pass'><i class='fas fa-check'></i> generateCategoriesMenu(): ✅ Genera HTML (" . strlen($menu_html) . " chars)</p>";
                        echo "<details><summary>Ver HTML generado (primeros 500 chars)</summary>";
                        echo "<pre class='code-block'>" . htmlspecialchars(substr($menu_html, 0, 500)) . "...</pre>";
                        echo "</details>";
                    } else {
                        echo "<p class='diagnostic-warn'><i class='fas fa-exclamation-triangle'></i> generateCategoriesMenu(): ⚠️ Retorna HTML vacío</p>";
                    }
                } catch (Exception $e) {
                    echo "<p class='diagnostic-fail'><i class='fas fa-times'></i> generateCategoriesMenu(): ❌ " . $e->getMessage() . "</p>";
                }
                
                // Test otras funciones críticas
                $functions = ['formatPrice', 'getCartItemCount', 'isLoggedIn'];
                foreach ($functions as $func) {
                    if (function_exists($func)) {
                        echo "<p class='diagnostic-pass'><i class='fas fa-check'></i> Función $func(): ✅ Existe</p>";
                    } else {
                        echo "<p class='diagnostic-fail'><i class='fas fa-times'></i> Función $func(): ❌ No encontrada</p>";
                    }
                }
                ?>
            </div>
        </div>

        <!-- Test 4: Header Rendering -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-heading"></i> Test 4: Renderizado del Header</h5>
            </div>
            <div class="card-body">
                <?php
                try {
                    ob_start();
                    include 'includes/header.php';
                    $header_content = ob_get_clean();
                    
                    if (!empty($header_content)) {
                        echo "<p class='diagnostic-pass'><i class='fas fa-check'></i> Header include: ✅ Renderiza correctamente</p>";
                        echo "<p><strong>Tamaño del output:</strong> " . strlen($header_content) . " caracteres</p>";
                        
                        // Verificar elementos clave en el header
                        $key_elements = [
                            'nav-menu' => 'Menú de navegación',
                            'dropdown-menu' => 'Menú desplegable',
                            'user-dropdown' => 'Dropdown de usuario',
                            'search-box' => 'Caja de búsqueda'
                        ];
                        
                        foreach ($key_elements as $class => $desc) {
                            if (strpos($header_content, $class) !== false) {
                                echo "<p class='diagnostic-pass'><i class='fas fa-check'></i> $desc: ✅ Presente</p>";
                            } else {
                                echo "<p class='diagnostic-fail'><i class='fas fa-times'></i> $desc: ❌ Ausente</p>";
                            }
                        }
                    } else {
                        echo "<p class='diagnostic-fail'><i class='fas fa-times'></i> Header include: ❌ Output vacío</p>";
                    }
                } catch (Exception $e) {
                    echo "<p class='diagnostic-fail'><i class='fas fa-times'></i> Header include: ❌ Error: " . $e->getMessage() . "</p>";
                }
                ?>
            </div>
        </div>

        <!-- Test 5: Admin Panel -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-user-shield"></i> Test 5: Panel de Admin</h5>
            </div>
            <div class="card-body">
                <?php
                $admin_files = [
                    'admin/login.php' => 'Login Admin',
                    'admin/dashboard-simple.php' => 'Dashboard Simple',
                    'admin/includes/auth.php' => 'Auth Principal',
                    'admin/includes/auth-simple.php' => 'Auth Simple',
                    'admin/includes/database.php' => 'Database Admin'
                ];
                
                foreach ($admin_files as $file => $desc) {
                    if (file_exists($file)) {
                        echo "<p class='diagnostic-pass'><i class='fas fa-check'></i> $desc: ✅ Existe</p>";
                    } else {
                        echo "<p class='diagnostic-fail'><i class='fas fa-times'></i> $desc: ❌ No encontrado</p>";
                    }
                }
                
                // Test credenciales admin
                if (file_exists('admin/includes/auth-simple.php')) {
                    echo "<div class='alert alert-warning'>";
                    echo "<h6>Credenciales de prueba:</h6>";
                    echo "<p><strong>Usuario:</strong> admin<br>";
                    echo "<strong>Contraseña:</strong> password</p>";
                    echo "</div>";
                }
                ?>
            </div>
        </div>

        <!-- Test 6: JavaScript Console Errors -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fab fa-js-square"></i> Test 6: JavaScript y Interactividad</h5>
            </div>
            <div class="card-body">
                <div id="js-test-results">
                    <p class="diagnostic-warn"><i class="fas fa-clock"></i> Ejecutando tests JavaScript...</p>
                </div>
                
                <!-- Test interactivo del dropdown -->
                <div class="alert alert-info">
                    <h6>Test de Dropdown Interactivo:</h6>
                    <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="testDropdown" data-bs-toggle="dropdown">
                            Test Dropdown Bootstrap
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Opción 1</a></li>
                            <li><a class="dropdown-item" href="#">Opción 2</a></li>
                        </ul>
                    </div>
                    <p class="mt-2"><em>Si este dropdown funciona, Bootstrap JS está cargado correctamente.</em></p>
                </div>
            </div>
        </div>

        <!-- Test 7: Permisos de Archivos -->
        <div class="card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-lock"></i> Test 7: Permisos de Archivos</h5>
            </div>
            <div class="card-body">
                <?php
                $critical_files = [
                    'database.sqlite' => 'Base de datos',
                    'uploads/' => 'Directorio uploads',
                    'css/main.css' => 'CSS principal',
                    'js/main.js' => 'JavaScript principal'
                ];
                
                foreach ($critical_files as $path => $desc) {
                    if (file_exists($path)) {
                        if (is_readable($path)) {
                            echo "<p class='diagnostic-pass'><i class='fas fa-check'></i> $desc: ✅ Legible</p>";
                        } else {
                            echo "<p class='diagnostic-fail'><i class='fas fa-times'></i> $desc: ❌ No legible</p>";
                        }
                        
                        if (is_dir($path)) {
                            if (is_writable($path)) {
                                echo "<p class='diagnostic-pass'><i class='fas fa-check'></i> $desc: ✅ Escribible</p>";
                            } else {
                                echo "<p class='diagnostic-warn'><i class='fas fa-exclamation-triangle'></i> $desc: ⚠️ No escribible</p>";
                            }
                        }
                    } else {
                        echo "<p class='diagnostic-fail'><i class='fas fa-times'></i> $desc: ❌ No existe</p>";
                    }
                }
                ?>
            </div>
        </div>

        <!-- Navegación -->
        <div class="text-center mt-5">
            <a href="index.php" class="btn btn-primary btn-lg me-2">
                <i class="fas fa-home"></i> Ir al Inicio
            </a>
            <a href="admin/login.php" class="btn btn-secondary btn-lg me-2">
                <i class="fas fa-user-shield"></i> Login Admin
            </a>
            <a href="productos.php" class="btn btn-success btn-lg">
                <i class="fas fa-box"></i> Ver Productos
            </a>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script>
        // Test JavaScript
        document.addEventListener('DOMContentLoaded', function() {
            const resultsDiv = document.getElementById('js-test-results');
            let results = [];
            
            // Test 1: Bootstrap JS
            if (typeof bootstrap !== 'undefined') {
                results.push('<p class="diagnostic-pass"><i class="fas fa-check"></i> Bootstrap JS: ✅ Cargado</p>');
            } else {
                results.push('<p class="diagnostic-fail"><i class="fas fa-times"></i> Bootstrap JS: ❌ No cargado</p>');
            }
            
            // Test 2: Main.js
            if (typeof PincheSupplies !== 'undefined') {
                results.push('<p class="diagnostic-pass"><i class="fas fa-check"></i> PincheSupplies Class: ✅ Disponible</p>');
            } else {
                results.push('<p class="diagnostic-warn"><i class="fas fa-exclamation-triangle"></i> PincheSupplies Class: ⚠️ No encontrada</p>');
            }
            
            // Test 3: Dropdown functionality
            const dropdown = document.querySelector('.nav-menu .has-dropdown');
            if (dropdown) {
                results.push('<p class="diagnostic-pass"><i class="fas fa-check"></i> Dropdown nav: ✅ Elemento encontrado</p>');
            } else {
                results.push('<p class="diagnostic-fail"><i class="fas fa-times"></i> Dropdown nav: ❌ Elemento no encontrado</p>');
            }
            
            // Test 4: CSS Variables
            const style = getComputedStyle(document.documentElement);
            const primaryColor = style.getPropertyValue('--primary-color');
            if (primaryColor && primaryColor.trim()) {
                results.push('<p class="diagnostic-pass"><i class="fas fa-check"></i> CSS Variables: ✅ Funcionando (' + primaryColor.trim() + ')</p>');
            } else {
                results.push('<p class="diagnostic-fail"><i class="fas fa-times"></i> CSS Variables: ❌ No detectadas</p>');
            }
            
            resultsDiv.innerHTML = results.join('');
        });
        
        // Test de errores en consola
        window.addEventListener('error', function(e) {
            console.error('Error detectado:', e.error);
        });
    </script>
</body>
</html>
