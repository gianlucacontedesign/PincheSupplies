<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demo - Menú Jerárquico Estilo RosaMonkey</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <!-- CSS Variables (Similar a main.css) -->
    <style>
        :root {
            --primary-color: #e91e63;
            --primary-color-rgb: 233, 30, 99;
            --text-dark: #2c3e50;
            --text-medium: #7f8c8d;
            --bg-white: #ffffff;
            --bg-light: #f8f9fa;
            --bg-medium: #ecf0f1;
            --bg-dark: #34495e;
            --border-color: #dee2e6;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* Header básico para la demo */
        .demo-header {
            background: var(--bg-white);
            border-bottom: 2px solid var(--border-color);
            padding: 1rem 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        .demo-logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        /* Navigation - Pinche Supplies Style */
        .main-navigation {
            background: var(--bg-white);
            border-bottom: 1px solid var(--border-color);
            padding: 0;
        }

        .nav-menu {
            display: flex;
            justify-content: center;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-menu li {
            position: relative;
        }

        .nav-menu a {
            display: block;
            padding: 1rem 1.5rem;
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.875rem;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .nav-menu a:hover {
            color: var(--primary-color);
            background-color: var(--bg-light);
        }

        .nav-menu .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 0;
            background: var(--bg-white);
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            min-width: 250px;
            display: none;
            z-index: 1000;
        }

        .nav-menu li:hover .dropdown-menu {
            display: block;
        }

        /* Menú Jerárquico Estilo RosaMonkey */
        .mega-menu-category {
            border-bottom: 1px solid var(--border-color);
        }

        .mega-menu-category:last-child {
            border-bottom: none;
        }

        .category-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0;
            position: relative;
        }

        .category-main-link {
            flex-grow: 1;
            padding: 12px 16px !important;
            font-weight: 600;
            color: var(--text-dark) !important;
            text-transform: none;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .category-main-link:hover {
            background-color: var(--bg-light) !important;
            color: var(--primary-color) !important;
        }

        .category-arrow {
            padding: 12px 16px;
            color: var(--text-medium);
            font-size: 0.8rem;
            transition: transform 0.3s ease;
        }

        .mega-menu-category:hover .category-arrow {
            transform: translateX(3px);
            color: var(--primary-color);
        }

        .subcategories-menu {
            background: var(--bg-light);
            border-top: 1px solid var(--border-color);
            padding: 8px 0;
            display: none;
        }

        .mega-menu-category:hover .subcategories-menu {
            display: block;
        }

        .subcategory-link {
            display: block;
            padding: 8px 24px !important;
            color: var(--text-medium) !important;
            font-weight: 400 !important;
            text-transform: none !important;
            font-size: 0.875rem !important;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .subcategory-link:hover {
            background-color: var(--bg-white) !important;
            color: var(--primary-color) !important;
            padding-left: 28px !important;
        }

        .subcategory-divider {
            margin: 8px 16px;
            border-color: var(--border-color);
        }

        .view-all-link {
            display: block;
            padding: 10px 24px !important;
            color: var(--primary-color) !important;
            font-weight: 600 !important;
            text-transform: none !important;
            font-size: 0.875rem !important;
            display: flex;
            align-items: center;
            gap: 8px;
            background-color: rgba(var(--primary-color-rgb), 0.1);
        }

        .view-all-link:hover {
            background-color: var(--primary-color) !important;
            color: var(--bg-white) !important;
        }

        .simple-category-link {
            display: block;
            padding: 12px 16px !important;
            color: var(--text-dark) !important;
            font-weight: 500;
            text-transform: none;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
            border-bottom: 1px solid var(--border-color);
        }

        .simple-category-link:hover {
            background-color: var(--bg-light) !important;
            color: var(--primary-color) !important;
        }

        .simple-category-link:last-child {
            border-bottom: none;
        }

        /* Mejorar el dropdown principal */
        .nav-menu .dropdown-menu {
            min-width: 280px;
            padding: 0;
            border-radius: 8px;
            overflow: hidden;
        }

        /* Iconos del menú */
        .category-main-link i,
        .subcategory-link i,
        .view-all-link i,
        .simple-category-link i {
            width: 16px;
            text-align: center;
        }

        /* Estilos adicionales para la demo */
        .demo-content {
            padding: 3rem 0;
            background: var(--bg-light);
            min-height: 50vh;
        }

        .demo-instruction {
            background: var(--bg-white);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 2rem;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <!-- Header Demo -->
    <header class="demo-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4">
                    <div class="demo-logo">
                        🎨 PINCHE SUPPLIES
                    </div>
                </div>
                <div class="col-md-8 text-end">
                    <small class="text-muted">
                        <i class="fas fa-eye"></i> Demo del Menú Jerárquico
                    </small>
                </div>
            </div>
        </div>
    </header>

    <!-- Navigation Menu -->
    <nav class="main-navigation">
        <div class="container">
            <ul class="nav-menu">
                <li><a href="#inicio">Inicio</a></li>
                <li>
                    <a href="#productos">Productos</a>
                    <div class="dropdown-menu">
                        <!-- Menú jerárquico generado dinámicamente -->
                        <div class="mega-menu-category">
                            <div class="category-header">
                                <a href="#maquinas" class="category-main-link">
                                    <i class="fas fa-layer-group"></i> Máquinas
                                </a>
                                <i class="fas fa-chevron-right category-arrow"></i>
                            </div>
                            <div class="subcategories-menu">
                                <a href="#pen-inalambricas" class="subcategory-link">
                                    <i class="fas fa-tag"></i> Pen inalámbricas
                                </a>
                                <a href="#rotativas" class="subcategory-link">
                                    <i class="fas fa-tag"></i> Rotativas
                                </a>
                                <a href="#electromagneticas" class="subcategory-link">
                                    <i class="fas fa-tag"></i> Electromagnéticas
                                </a>
                                <a href="#repuestos" class="subcategory-link">
                                    <i class="fas fa-tag"></i> Repuestos y Accesorios
                                </a>
                                <hr class="subcategory-divider">
                                <a href="#todas-maquinas" class="view-all-link">
                                    <i class="fas fa-th-large"></i> Ver todo en Máquinas
                                </a>
                            </div>
                        </div>

                        <div class="mega-menu-category">
                            <div class="category-header">
                                <a href="#equipamiento" class="category-main-link">
                                    <i class="fas fa-layer-group"></i> Equipamiento
                                </a>
                                <i class="fas fa-chevron-right category-arrow"></i>
                            </div>
                            <div class="subcategories-menu">
                                <a href="#fuentes-cables" class="subcategory-link">
                                    <i class="fas fa-tag"></i> Fuentes, Cables y Pedales
                                </a>
                                <a href="#termo-copiadoras" class="subcategory-link">
                                    <i class="fas fa-tag"></i> Termo Copiadoras
                                </a>
                                <a href="#mobiliario" class="subcategory-link">
                                    <i class="fas fa-tag"></i> Mobiliario y Luces
                                </a>
                                <hr class="subcategory-divider">
                                <a href="#todo-equipamiento" class="view-all-link">
                                    <i class="fas fa-th-large"></i> Ver todo en Equipamiento
                                </a>
                            </div>
                        </div>

                        <div class="mega-menu-category">
                            <div class="category-header">
                                <a href="#agujas-cartuchos" class="category-main-link">
                                    <i class="fas fa-layer-group"></i> Agujas y Cartuchos
                                </a>
                                <i class="fas fa-chevron-right category-arrow"></i>
                            </div>
                            <div class="subcategories-menu">
                                <a href="#agujas" class="subcategory-link">
                                    <i class="fas fa-tag"></i> Agujas
                                </a>
                                <a href="#cartuchos" class="subcategory-link">
                                    <i class="fas fa-tag"></i> Cartuchos
                                </a>
                                <a href="#punteras-grips" class="subcategory-link">
                                    <i class="fas fa-tag"></i> Punteras, Grips y Tips
                                </a>
                                <hr class="subcategory-divider">
                                <a href="#todas-agujas" class="view-all-link">
                                    <i class="fas fa-th-large"></i> Ver todo en Agujas y Cartuchos
                                </a>
                            </div>
                        </div>

                        <a href="#tintas" class="simple-category-link">
                            <i class="fas fa-folder"></i> Tintas y Pigmentos
                        </a>

                        <a href="#kits" class="simple-category-link">
                            <i class="fas fa-folder"></i> Kits
                        </a>

                        <a href="#artistica" class="simple-category-link">
                            <i class="fas fa-folder"></i> Artística
                        </a>

                        <hr style="margin: 0; border-color: var(--border-color);">
                        
                        <a href="#todos-productos" style="padding: 12px 16px; display: block; color: var(--primary-color); font-weight: 600; text-transform: none;">
                            <i class="fas fa-th-large"></i> Ver todos los productos
                        </a>
                    </div>
                </li>
                <li><a href="#servicios">Servicios</a></li>
                <li><a href="#sobre-nosotros">Sobre Nosotros</a></li>
                <li><a href="#contacto">Contacto</a></li>
            </ul>
        </div>
    </nav>

    <!-- Contenido de Demo -->
    <div class="demo-content">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="demo-instruction">
                        <h2 class="h3 mb-3">
                            <i class="fas fa-sitemap text-primary"></i> 
                            ¡Menú Jerárquico Implementado!
                        </h2>
                        
                        <p class="lead">
                            Pasa el mouse sobre <strong>"Productos"</strong> en el menú superior para ver el nuevo diseño jerárquico estilo RosaMonkey.
                        </p>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <h5 class="text-primary">
                                    <i class="fas fa-layer-group"></i> Categorías Principales
                                </h5>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-check text-success"></i> Máquinas</li>
                                    <li><i class="fas fa-check text-success"></i> Equipamiento</li>
                                    <li><i class="fas fa-check text-success"></i> Agujas y Cartuchos</li>
                                    <li><i class="fas fa-check text-success"></i> Tintas y Pigmentos</li>
                                    <li><i class="fas fa-check text-success"></i> Kits</li>
                                </ul>
                            </div>
                            
                            <div class="col-md-6">
                                <h5 class="text-success">
                                    <i class="fas fa-tags"></i> Subcategorías
                                </h5>
                                <ul class="list-unstyled">
                                    <li><i class="fas fa-angle-right text-primary"></i> Pen inalámbricas</li>
                                    <li><i class="fas fa-angle-right text-primary"></i> Rotativas</li>
                                    <li><i class="fas fa-angle-right text-primary"></i> Electromagnéticas</li>
                                    <li><i class="fas fa-angle-right text-primary"></i> Fuentes y Cables</li>
                                    <li><i class="fas fa-angle-right text-primary"></i> Y muchas más...</li>
                                </ul>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="alert alert-info">
                            <h6 class="alert-heading">
                                <i class="fas fa-info-circle"></i> Funcionalidades Implementadas
                            </h6>
                            <ul class="mb-0">
                                <li><strong>Hover interactivo:</strong> Submenu se despliega al pasar el mouse</li>
                                <li><strong>Navegación breadcrumb:</strong> Enlaces directos a categorías y subcategorías</li>
                                <li><strong>Enlace "Ver todo":</strong> Acceso rápido a toda la categoría principal</li>
                                <li><strong>Iconografía consistente:</strong> Iconos distintivos para cada elemento</li>
                                <li><strong>Responsive design:</strong> Se adapta a diferentes tamaños de pantalla</li>
                            </ul>
                        </div>

                        <div class="alert alert-success">
                            <h6 class="alert-heading">
                                <i class="fas fa-check-circle"></i> ¡Listo para Producción!
                            </h6>
                            <p class="mb-0">
                                El menú jerárquico está completamente integrado con tu sistema de categorías. 
                                Cuando crees categorías y subcategorías en el admin, aparecerán automáticamente organizadas en este menú.
                            </p>
                        </div>

                        <div class="text-center mt-4">
                            <a href="admin/categorias.php" class="btn btn-primary">
                                <i class="fas fa-cog"></i> Ir al Admin de Categorías
                            </a>
                            <a href="index.php" class="btn btn-outline-secondary ms-2">
                                <i class="fas fa-home"></i> Ver Sitio Principal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>