<!-- Announcement Bar -->
<div class="announcement-bar">
    <div class="marquee">
        MERCADOPAGO & TARJETAS DE DÉBITO • ENVÍOS A TODO EL PAÍS • ENTREGA RÁPIDA EN CABA/GBA • PRODUCTOS ORIGINALES
    </div>
</div>

<!-- Main Header -->
<header class="main-header">
    <div class="container">
        <div class="row align-items-center header-container">
            <div class="col-md-3 logo-section">
                <h1>🎨 PINCHE SUPPLIES</h1>
            </div>
            <div class="col-md-6">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" class="form-control" placeholder="Buscar productos, marcas, categorías...">
                </div>
            </div>
            <div class="col-md-3">
                <div class="header-actions">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <!-- Usuario logueado -->
                        <div class="user-dropdown">
                            <button type="button" class="btn dropdown-btn">
                                <i class="fas fa-user-circle"></i> 
                                <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Usuario'); ?>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="dropdown-content">
                                <div class="dropdown-header">
                                    <i class="fas fa-info-circle"></i> 
                                    <?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>
                                </div>
                                <hr class="dropdown-divider">
                                
                                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                                    <a href="admin/" class="dropdown-item">
                                        <i class="fas fa-cog"></i> Panel Admin
                                    </a>
                                    <hr class="dropdown-divider">
                                <?php endif; ?>
                                
                                <a href="profile.php" class="dropdown-item">
                                    <i class="fas fa-user-edit"></i> Mi Perfil
                                </a>
                                <a href="pedidos.php" class="dropdown-item">
                                    <i class="fas fa-shopping-bag"></i> Mis Pedidos
                                </a>
                                <hr class="dropdown-divider">
                                <a href="logout.php" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Usuario no logueado -->
                        <div class="user-dropdown">
                            <button type="button" class="btn dropdown-btn">
                                <i class="fas fa-user"></i> Cuenta
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="dropdown-content">
                                <a href="login.php" class="dropdown-item">
                                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                                </a>
                                <a href="register.php" class="dropdown-item">
                                    <i class="fas fa-user-plus"></i> Registrarse
                                </a>
                                <hr class="dropdown-divider">
                                <a href="admin/" class="dropdown-item">
                                    <i class="fas fa-cog"></i> Panel Admin
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <a href="carrito.php" class="btn position-relative">
                        <i class="fas fa-shopping-cart"></i> Carrito
                        <span class="cart-counter" id="cart-count">0</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Navigation Menu -->
<nav class="main-navigation">
    <div class="container">
        <ul class="nav-menu">
            <li><a href="index.php">Inicio</a></li>
            <li class="has-dropdown">
                <a href="productos.php">Productos <i class="fas fa-chevron-down"></i></a>
                <div class="dropdown-menu">
                    <?php 
                        // Asegurar que tenemos conexión DB para el menú
                        $db_for_menu = null;
                        if (isset($db)) {
                            $db_for_menu = $db;
                        } elseif (isset($database) && is_object($database)) {
                            $db_for_menu = $database->getConnection();
                        }
                        echo generateCategoriesMenu($db_for_menu); 
                    ?>
                </div>
            </li>
            <li><a href="servicios.php">Servicios</a></li>
            <li><a href="sobre-nosotros.php">Sobre Nosotros</a></li>
            <li><a href="contacto.php">Contacto</a></li>
        </ul>
    </div>
</nav>