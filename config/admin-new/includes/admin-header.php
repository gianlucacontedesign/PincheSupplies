<?php
// Verificar sesión de administrador
if (!isset($_SESSION)) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Panel Admin - Pinche Supplies</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Admin Style - Consistent with main site -->
    <link rel="stylesheet" href="assets/css/admin-style.css">
    
    <!-- Chart.js for reports -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <?php if (isset($additional_css)): ?>
        <?php echo $additional_css; ?>
    <?php endif; ?>
</head>
<body>

<!-- Announcement Bar - Same as main site -->
<div class="announcement-bar">
    <div class="marquee">
        PANEL DE ADMINISTRACIÓN • PINCHE SUPPLIES • GESTIÓN COMPLETA DE PRODUCTOS Y PEDIDOS
    </div>
</div>

<!-- Main Header -->
<header class="main-header">
    <div class="header-container">
        <div class="logo-section">
            <h1>🎨 PINCHE SUPPLIES</h1>
            <div class="subtitle">Panel de Administración</div>
        </div>
        
        <div class="header-actions">
            <!-- User Dropdown - Consistent with main site -->
            <div class="user-dropdown">
                <button type="button" class="dropdown-btn">
                    <i class="fas fa-user-shield"></i> 
                    Administrador
                    <i class="fas fa-chevron-down"></i>
                </button>
                <div class="dropdown-content">
                    <div class="dropdown-header">
                        <i class="fas fa-cog"></i> Panel Admin
                    </div>
                    <hr class="dropdown-divider">
                    
                    <a href="dashboard-simple.php" class="dropdown-item">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a href="estructura-db.php" class="dropdown-item">
                        <i class="fas fa-database"></i> Diagnóstico DB
                    </a>
                    <hr class="dropdown-divider">
                    <a href="../index.php" class="dropdown-item">
                        <i class="fas fa-home"></i> Ir al Sitio Web
                    </a>
                    <a href="logout.php" class="dropdown-item text-danger">
                        <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                    </a>
                </div>
            </div>
            
            <a href="../index.php" class="btn btn-outline-primary">
                <i class="fas fa-home"></i> Sitio Web
            </a>
        </div>
    </div>
</header>

<!-- Admin Navigation Menu -->
<nav class="admin-navigation">
    <ul class="nav-menu">
        <li><a href="dashboard-simple.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard-simple.php') ? 'class="active"' : ''; ?>>
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a></li>
        <li><a href="categorias.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'categorias.php') ? 'class="active"' : ''; ?>>
            <i class="fas fa-tags"></i> Categorías
        </a></li>
        <li><a href="productos.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'productos.php') ? 'class="active"' : ''; ?>>
            <i class="fas fa-box"></i> Productos
        </a></li>
        <li><a href="pedidos.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'pedidos.php') ? 'class="active"' : ''; ?>>
            <i class="fas fa-shopping-cart"></i> Pedidos
        </a></li>
        <li><a href="reportes.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'reportes.php') ? 'class="active"' : ''; ?>>
            <i class="fas fa-chart-line"></i> Reportes
        </a></li>
        <li><a href="configuracion.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'configuracion.php') ? 'class="active"' : ''; ?>>
            <i class="fas fa-cog"></i> Configuración
        </a></li>
        <li><a href="backup.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'backup.php') ? 'class="active"' : ''; ?>>
            <i class="fas fa-download"></i> Backup
        </a></li>
        <li><a href="demo-diseño.php" <?php echo (basename($_SERVER['PHP_SELF']) == 'demo-diseño.php') ? 'class="active"' : ''; ?>>
            <i class="fas fa-paint-brush"></i> Demo Diseño
        </a></li>
    </ul>
</nav>

<!-- Main Content Container -->
<div class="container">
    <div class="main-content">