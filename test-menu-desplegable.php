<?php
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
    <title>Test - Menú Desplegable - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="css/main.css" rel="stylesheet">
    <style>
        .test-banner {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 20px 0;
            text-align: center;
            margin-bottom: 30px;
        }
        .test-instructions {
            background: #f8f9fa;
            border-left: 4px solid var(--primary-color);
            padding: 20px;
            margin-bottom: 30px;
        }
        .test-debug {
            background: #1a1a1a;
            color: #00ff00;
            padding: 20px;
            border-radius: 8px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            margin-bottom: 30px;
        }
        .spacer {
            height: 500px;
            background: linear-gradient(45deg, #f8f9fa, #e9ecef);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6c757d;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <!-- Test Banner -->
    <div class="test-banner">
        <div class="container">
            <h1><i class="fas fa-bug"></i> Test - Menú Desplegable</h1>
            <p>Página de prueba para verificar el funcionamiento del menú de productos</p>
        </div>
    </div>

    <div class="container">
        <!-- Instrucciones -->
        <div class="test-instructions">
            <h4><i class="fas fa-clipboard-check"></i> Instrucciones de Prueba</h4>
            <ol>
                <li><strong>Hover sobre "Productos":</strong> Coloca el cursor sobre el enlace "Productos" en la navegación superior</li>
                <li><strong>Verifica la aparición:</strong> El menú desplegable debe aparecer con una animación suave</li>
                <li><strong>Navega por las categorías:</strong> Los elementos deben tener efectos hover</li>
                <li><strong>Prueba los enlaces:</strong> Haz click en cualquier categoría para verificar navegación</li>
                <li><strong>Test de salida:</strong> Mueve el cursor fuera del menú para verificar que se oculte</li>
            </ol>
        </div>

        <!-- Debug Info -->
        <div class="test-debug">
            <h5><i class="fas fa-terminal"></i> Información de Debug</h5>
            <div class="row">
                <div class="col-md-6">
                    <h6>Estado de la Base de Datos:</h6>
                    <?php
                    try {
                        $test_query = "SELECT COUNT(*) as total FROM categorias WHERE activo = 1";
                        $stmt = $db->prepare($test_query);
                        $stmt->execute();
                        $result = $stmt->fetch();
                        echo "✓ Conexión exitosa<br>";
                        echo "✓ Categorías activas: " . $result['total'] . "<br>";
                        
                        $test_query2 = "SELECT COUNT(*) as total FROM categorias WHERE activo = 1 AND parent_id IS NULL";
                        $stmt2 = $db->prepare($test_query2);
                        $stmt2->execute();
                        $result2 = $stmt2->fetch();
                        echo "✓ Categorías principales: " . $result2['total'] . "<br>";
                        
                        $test_query3 = "SELECT COUNT(*) as total FROM categorias WHERE activo = 1 AND parent_id IS NOT NULL";
                        $stmt3 = $db->prepare($test_query3);
                        $stmt3->execute();
                        $result3 = $stmt3->fetch();
                        echo "✓ Subcategorías: " . $result3['total'] . "<br>";
                        
                    } catch (Exception $e) {
                        echo "✗ Error: " . $e->getMessage();
                    }
                    ?>
                </div>
                <div class="col-md-6">
                    <h6>Función de Menú:</h6>
                    <?php
                    $menu_html = generateCategoriesMenu($db);
                    if (!empty($menu_html)) {
                        echo "✓ Función generateCategoriesMenu() ejecutada<br>";
                        echo "✓ HTML generado: " . strlen($menu_html) . " caracteres<br>";
                        echo "✓ Contiene elementos: " . substr_count($menu_html, '<a ') . " enlaces<br>";
                    } else {
                        echo "✗ No se generó contenido del menú<br>";
                    }
                    ?>
                </div>
            </div>
        </div>

        <!-- Contenido de prueba para scroll -->
        <div class="spacer">
            <div class="text-center">
                <i class="fas fa-mouse-pointer fa-3x mb-3"></i><br>
                Scroll hacia arriba y prueba el menú "Productos"<br>
                <small>Esta área es solo para dar altura a la página</small>
            </div>
        </div>

        <!-- Links de navegación -->
        <div class="text-center mb-5">
            <h4>Enlaces de Prueba</h4>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="productos.php" class="btn btn-primary">
                    <i class="fas fa-shopping-bag"></i> Productos Completo
                </a>
                <a href="demo-productos-mejorados.php" class="btn btn-pinche">
                    <i class="fas fa-eye"></i> Demo Productos
                </a>
                <a href="admin/" class="btn btn-secondary">
                    <i class="fas fa-cog"></i> Panel Admin
                </a>
                <a href="index.php" class="btn btn-outline-primary">
                    <i class="fas fa-home"></i> Inicio
                </a>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/dropdown.js"></script>
    <script>
        // Script para monitorear el funcionamiento del menú
        document.addEventListener('DOMContentLoaded', function() {
            const productosLink = document.querySelector('.nav-menu .has-dropdown');
            const dropdownMenu = document.querySelector('.nav-menu .dropdown-menu');
            
            if (productosLink && dropdownMenu) {
                console.log('✓ Elementos del menú encontrados');
                
                productosLink.addEventListener('mouseenter', function() {
                    console.log('👆 Mouse sobre Productos');
                });
                
                productosLink.addEventListener('mouseleave', function() {
                    console.log('👋 Mouse salió de Productos');
                });
                
                // Monitor de cambios en el dropdown
                const observer = new MutationObserver(function(mutations) {
                    mutations.forEach(function(mutation) {
                        if (mutation.type === 'attributes' && mutation.attributeName === 'style') {
                            const target = mutation.target;
                            if (target.classList.contains('dropdown-menu')) {
                                const isVisible = window.getComputedStyle(target).opacity > 0;
                                console.log(isVisible ? '✅ Menú visible' : '❌ Menú oculto');
                            }
                        }
                    });
                });
                
                observer.observe(dropdownMenu, {
                    attributes: true,
                    attributeFilter: ['style']
                });
                
            } else {
                console.log('❌ No se encontraron elementos del menú');
            }
        });
    </script>
</body>
</html>
