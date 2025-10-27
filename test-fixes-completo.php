<?php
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
    <title>Test Completo de Fixes - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
    <link href="css/dropdown-fix.css" rel="stylesheet">
    <style>
        .test-section { 
            margin: 2rem 0; 
            padding: 1.5rem; 
            border: 2px solid #ddd; 
            border-radius: 8px; 
        }
        .test-pass { color: #28a745; font-weight: bold; }
        .test-fail { color: #dc3545; font-weight: bold; }
        .test-warn { color: #ffc107; font-weight: bold; }
    </style>
</head>
<body>
    <!-- Header con menú corregido -->
    <?php include 'includes/header.php'; ?>

    <div class="container my-5">
        <div class="text-center mb-5">
            <h1 class="display-4">🧪 Test Completo de Fixes</h1>
            <p class="lead">Verificación de todas las correcciones aplicadas</p>
        </div>

        <!-- Test 1: Dropdown Menu Visual -->
        <div class="test-section">
            <h3><i class="fas fa-eye"></i> Test 1: Menú Desplegable Visual</h3>
            <p>Pasa el mouse sobre "Productos" en el menú superior para verificar que el dropdown aparece.</p>
            
            <div class="alert alert-info">
                <strong>Qué buscar:</strong>
                <ul>
                    <li>✅ El menú desplegable aparece al pasar el mouse</li>
                    <li>✅ Se ve centrado bajo el botón "Productos"</li>
                    <li>✅ Tiene borde violeta en la parte superior</li>
                    <li>✅ Las categorías son clickeables</li>
                    <li>✅ Las subcategorías aparecen al hacer hover</li>
                </ul>
            </div>
        </div>

        <!-- Test 2: User Dropdown -->
        <div class="test-section">
            <h3><i class="fas fa-user"></i> Test 2: Dropdown de Usuario</h3>
            <p>Haz click en "Cuenta" en la esquina superior derecha.</p>
            
            <div class="alert alert-info">
                <strong>Qué buscar:</strong>
                <ul>
                    <li>✅ El dropdown se abre al hacer click</li>
                    <li>✅ Muestra opciones de login/registro</li>
                    <li>✅ Se cierra al hacer click fuera</li>
                </ul>
            </div>
        </div>

        <!-- Test 3: CSS Botones -->
        <div class="test-section">
            <h3><i class="fas fa-palette"></i> Test 3: Estilos CSS</h3>
            <p>Verificación de que los estilos se cargan correctamente.</p>
            
            <div class="row">
                <div class="col-md-6">
                    <button class="btn btn-pinche mb-2 w-100">Botón Pinche (debe ser violeta)</button>
                    <button class="btn btn-outline-pinche mb-2 w-100">Botón Outline Pinche</button>
                </div>
                <div class="col-md-6">
                    <div class="alert alert-primary">
                        Si estos botones se ven violetas/morados, el CSS funciona correctamente.
                    </div>
                </div>
            </div>
        </div>

        <!-- Test 4: Database Queries -->
        <div class="test-section">
            <h3><i class="fas fa-database"></i> Test 4: Consultas de Base de Datos</h3>
            
            <?php
            try {
                // Test 1: Vista categorías
                $stmt = $db->query("SELECT COUNT(*) as total FROM vista_categorias_completa");
                $vista_count = $stmt->fetch()['total'];
                echo "<p class='test-pass'><i class='fas fa-check'></i> Vista vista_categorias_completa: $vista_count registros</p>";
                
                // Test 2: Función generateCategoriesMenu
                $menu_html = generateCategoriesMenu($db);
                if (!empty($menu_html)) {
                    echo "<p class='test-pass'><i class='fas fa-check'></i> generateCategoriesMenu(): Funciona (" . strlen($menu_html) . " chars)</p>";
                } else {
                    echo "<p class='test-warn'><i class='fas fa-exclamation-triangle'></i> generateCategoriesMenu(): HTML vacío</p>";
                }
                
                // Test 3: Categorías principales
                $stmt = $db->query("SELECT COUNT(*) as total FROM categorias WHERE parent_id IS NULL AND activo = 1");
                $main_cats = $stmt->fetch()['total'];
                echo "<p class='test-pass'><i class='fas fa-check'></i> Categorías principales: $main_cats</p>";
                
                // Test 4: Subcategorías
                $stmt = $db->query("SELECT COUNT(*) as total FROM categorias WHERE parent_id IS NOT NULL AND activo = 1");
                $sub_cats = $stmt->fetch()['total'];
                echo "<p class='test-pass'><i class='fas fa-check'></i> Subcategorías: $sub_cats</p>";
                
            } catch (Exception $e) {
                echo "<p class='test-fail'><i class='fas fa-times'></i> Error: " . $e->getMessage() . "</p>";
            }
            ?>
        </div>

        <!-- Test 5: Admin Panel -->
        <div class="test-section">
            <h3><i class="fas fa-user-shield"></i> Test 5: Panel de Admin</h3>
            <p>Verificación del acceso al panel administrativo.</p>
            
            <div class="row">
                <div class="col-md-6">
                    <a href="admin/login.php" class="btn btn-secondary w-100 mb-2" target="_blank">
                        <i class="fas fa-sign-in-alt"></i> Probar Login Admin
                    </a>
                    
                    <div class="alert alert-warning">
                        <strong>Credenciales:</strong><br>
                        Usuario: <code>admin</code><br>
                        Contraseña: <code>password</code>
                    </div>
                </div>
                <div class="col-md-6">
                    <?php
                    if (file_exists('admin/login.php')) {
                        echo "<p class='test-pass'><i class='fas fa-check'></i> admin/login.php existe</p>";
                    } else {
                        echo "<p class='test-fail'><i class='fas fa-times'></i> admin/login.php no encontrado</p>";
                    }
                    
                    if (file_exists('admin/dashboard-simple.php')) {
                        echo "<p class='test-pass'><i class='fas fa-check'></i> admin/dashboard-simple.php existe</p>";
                    } else {
                        echo "<p class='test-fail'><i class='fas fa-times'></i> admin/dashboard-simple.php no encontrado</p>";
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Test 6: JavaScript Console -->
        <div class="test-section">
            <h3><i class="fab fa-js-square"></i> Test 6: JavaScript</h3>
            <div id="js-results">
                <p class="test-warn"><i class="fas fa-clock"></i> Ejecutando tests JavaScript...</p>
            </div>
            
            <button onclick="debugDropdowns()" class="btn btn-info">
                <i class="fas fa-bug"></i> Debug Dropdowns
            </button>
        </div>

        <!-- Test 7: Mobile Responsive -->
        <div class="test-section">
            <h3><i class="fas fa-mobile-alt"></i> Test 7: Mobile Responsive</h3>
            <p>Redimensiona la ventana o usa las herramientas de desarrollador para probar en mobile.</p>
            
            <div class="alert alert-info">
                <strong>En mobile debe verse:</strong>
                <ul>
                    <li>✅ Menú hamburguesa (☰)</li>
                    <li>✅ Dropdowns adaptados</li>
                    <li>✅ Layout responsive</li>
                </ul>
            </div>
        </div>

        <!-- Navegación -->
        <div class="text-center mt-5">
            <a href="index.php" class="btn btn-pinche btn-lg me-2">
                <i class="fas fa-home"></i> Página Principal
            </a>
            <a href="productos.php" class="btn btn-outline-pinche btn-lg me-2">
                <i class="fas fa-box"></i> Ver Productos
            </a>
            <a href="diagnostico-completo.php" class="btn btn-secondary btn-lg">
                <i class="fas fa-stethoscope"></i> Diagnóstico Completo
            </a>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/dropdown-fix.js"></script>
    
    <script>
        // Test específico para esta página
        document.addEventListener('DOMContentLoaded', function() {
            const resultsDiv = document.getElementById('js-results');
            let results = [];
            
            // Test 1: Bootstrap
            if (typeof bootstrap !== 'undefined') {
                results.push('<p class="test-pass"><i class="fas fa-check"></i> Bootstrap JS cargado</p>');
            } else {
                results.push('<p class="test-fail"><i class="fas fa-times"></i> Bootstrap JS no cargado</p>');
            }
            
            // Test 2: Main JS
            if (typeof PincheSupplies !== 'undefined') {
                results.push('<p class="test-pass"><i class="fas fa-check"></i> main.js cargado</p>');
            } else {
                results.push('<p class="test-warn"><i class="fas fa-exclamation-triangle"></i> main.js no detectado</p>');
            }
            
            // Test 3: Dropdown fix
            if (typeof debugDropdowns !== 'undefined') {
                results.push('<p class="test-pass"><i class="fas fa-check"></i> dropdown-fix.js cargado</p>');
            } else {
                results.push('<p class="test-fail"><i class="fas fa-times"></i> dropdown-fix.js no cargado</p>');
            }
            
            // Test 4: CSS Variables
            const primaryColor = getComputedStyle(document.documentElement).getPropertyValue('--primary-color');
            if (primaryColor && primaryColor.trim()) {
                results.push('<p class="test-pass"><i class="fas fa-check"></i> CSS Variables funcionando</p>');
            } else {
                results.push('<p class="test-fail"><i class="fas fa-times"></i> CSS Variables no detectadas</p>');
            }
            
            // Test 5: Elementos del DOM
            const dropdown = document.querySelector('.nav-menu .has-dropdown');
            if (dropdown) {
                results.push('<p class="test-pass"><i class="fas fa-check"></i> Dropdown encontrado en DOM</p>');
            } else {
                results.push('<p class="test-fail"><i class="fas fa-times"></i> Dropdown no encontrado</p>');
            }
            
            resultsDiv.innerHTML = results.join('');
        });
    </script>
</body>
</html>
