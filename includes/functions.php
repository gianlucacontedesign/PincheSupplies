<?php
// Funciones generales del sistema

// Formatear precio
function formatPrice($price) {
    return '$' . number_format($price, 2, ',', '.');
}

// Limpiar input
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Verificar si usuario está logueado
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Obtener información del usuario
function getUserInfo($user_id) {
    global $db;
    $query = "SELECT * FROM usuarios WHERE id = ? AND activo = 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $user_id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Agregar producto al carrito
function addToCart($product_id, $quantity = 1) {
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = array();
    }
    
    if (isset($_SESSION['carrito'][$product_id])) {
        $_SESSION['carrito'][$product_id] += $quantity;
    } else {
        $_SESSION['carrito'][$product_id] = $quantity;
    }
    
    return true;
}

// Remover producto del carrito
function removeFromCart($product_id) {
    if (isset($_SESSION['carrito'][$product_id])) {
        unset($_SESSION['carrito'][$product_id]);
        return true;
    }
    return false;
}

// Obtener total de items en carrito
function getCartItemCount() {
    if (!isset($_SESSION['carrito'])) {
        return 0;
    }
    return array_sum($_SESSION['carrito']);
}

// Obtener total del carrito
function getCartTotal() {
    if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
        return 0;
    }
    
    global $db;
    $total = 0;
    
    foreach ($_SESSION['carrito'] as $product_id => $quantity) {
        $query = "SELECT precio, precio_oferta, en_oferta FROM productos WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $product_id);
        $stmt->execute();
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product) {
            $price = $product['en_oferta'] ? $product['precio_oferta'] : $product['precio'];
            $total += $price * $quantity;
        }
    }
    
    return $total;
}

// Obtener productos del carrito
function getCartProducts() {
    if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
        return array();
    }
    
    global $db;
    $products = array();
    
    foreach ($_SESSION['carrito'] as $product_id => $quantity) {
        $query = "SELECT * FROM productos WHERE id = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $product_id);
        $stmt->execute();
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product) {
            $product['quantity'] = $quantity;
            $product['total'] = ($product['en_oferta'] ? $product['precio_oferta'] : $product['precio']) * $quantity;
            $products[] = $product;
        }
    }
    
    return $products;
}

// Generar código de pedido
function generateOrderCode() {
    return 'PS' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
}

// Enviar email
function sendEmail($to, $subject, $message, $from = 'info@pinchesupplies.com') {
    $headers = "From: " . $from . "\r\n";
    $headers .= "Reply-To: " . $from . "\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return mail($to, $subject, $message, $headers);
}

// Validar email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Generar hash de contraseña
function hashPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Verificar contraseña
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Redireccionar
function redirect($url) {
    header("Location: " . $url);
    exit();
}

// Mostrar mensaje de error/éxito
function showMessage($message, $type = 'info') {
    $_SESSION['message'] = array(
        'text' => $message,
        'type' => $type
    );
}

// Obtener y limpiar mensaje
function getMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        unset($_SESSION['message']);
        return $message;
    }
    return null;
}

// Verificar permisos de admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Proteger página (requiere login)
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('login.php');
    }
}

// Proteger página de admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        redirect('index.php');
    }
}

// Obtener categorías con estructura jerárquica (solo desde DB)
function getCategorias($db = null) {
    // Solo obtener de la base de datos, sin fallback fijo
    if ($db) {
        try {
            // Obtener todas las categorías con información de jerarquía
            $query = "SELECT id, nombre, parent_id, activo FROM categorias WHERE activo = 1 ORDER BY COALESCE(parent_id, id), orden, nombre";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            return $categorias;
        } catch (Exception $e) {
            error_log("Error obteniendo categorías: " . $e->getMessage());
            return []; // Array vacío en caso de error
        }
    }
    
    return []; // Array vacío si no hay conexión DB
}

// Organizar categorías en estructura de árbol
function organizarCategoriasEnArbol($categorias) {
    $arbol = [];
    $subcategorias = [];
    
    // Separar categorías principales de subcategorías
    foreach ($categorias as $categoria) {
        if ($categoria['parent_id'] === null) {
            $categoria['subcategorias'] = [];
            $arbol[$categoria['id']] = $categoria;
        } else {
            $subcategorias[] = $categoria;
        }
    }
    
    // Asignar subcategorías a sus categorías padre
    foreach ($subcategorias as $subcategoria) {
        if (isset($arbol[$subcategoria['parent_id']])) {
            $arbol[$subcategoria['parent_id']]['subcategorias'][] = $subcategoria;
        }
    }
    
    return array_values($arbol);
}

// Generar HTML del menú de categorías jerárquico mejorado
function generateCategoriesMenu($db = null) {
    $categorias = getCategorias($db);
    $html = '';
    
    // Solo mostrar categorías si existen en la DB
    if (!empty($categorias)) {
        // Organizar en estructura de árbol
        $arbol_categorias = organizarCategoriasEnArbol($categorias);
        
        // Agregar header del menú
        $html .= '<div class="dropdown-menu-header">';
        $html .= '  <h6 class="menu-title"><i class="fas fa-tags"></i> Nuestras Categorías</h6>';
        $html .= '  <p class="menu-subtitle">Explora toda nuestra gama de productos</p>';
        $html .= '</div>';
        
        foreach ($arbol_categorias as $categoria) {
            $categoria_url = 'productos.php?categoria=' . $categoria['id'];
            
            // Si tiene subcategorías, crear submenu expandido
            if (!empty($categoria['subcategorias'])) {
                $html .= '<div class="mega-menu-category">';
                $html .= '  <div class="category-header">';
                $html .= '    <a href="' . $categoria_url . '" class="category-main-link">';
                $html .= '      <i class="fas fa-layer-group"></i> ' . htmlspecialchars($categoria['nombre']);
                $html .= '      <span class="category-count">(' . count($categoria['subcategorias']) . ' subcategorías)</span>';
                $html .= '    </a>';
                $html .= '    <i class="fas fa-chevron-right category-arrow"></i>';
                $html .= '  </div>';
                $html .= '  <div class="subcategories-menu">';
                
                // Agregar subcategorías con información adicional
                foreach ($categoria['subcategorias'] as $subcategoria) {
                    $subcategoria_url = 'productos.php?categoria=' . $subcategoria['id'];
                    $html .= '    <a href="' . $subcategoria_url . '" class="subcategory-link">';
                    $html .= '      <div class="subcategory-info">';
                    $html .= '        <i class="fas fa-tag"></i>';
                    $html .= '        <span class="subcategory-name">' . htmlspecialchars($subcategoria['nombre']) . '</span>';
                    $html .= '      </div>';
                    $html .= '      <i class="fas fa-arrow-right subcategory-arrow"></i>';
                    $html .= '    </a>';
                }
                
                $html .= '    <hr class="subcategory-divider">';
                $html .= '    <a href="' . $categoria_url . '" class="view-all-link">';
                $html .= '      <i class="fas fa-th-large"></i>';
                $html .= '      <span>Ver todo en ' . htmlspecialchars($categoria['nombre']) . '</span>';
                $html .= '      <i class="fas fa-external-link-alt"></i>';
                $html .= '    </a>';
                $html .= '  </div>';
                $html .= '</div>';
            } else {
                // Categoría simple sin subcategorías con mejor diseño
                $html .= '<a href="' . $categoria_url . '" class="simple-category-link">';
                $html .= '  <div class="simple-category-content">';
                $html .= '    <i class="fas fa-folder"></i>';
                $html .= '    <span class="category-name">' . htmlspecialchars($categoria['nombre']) . '</span>';
                $html .= '  </div>';
                $html .= '  <i class="fas fa-arrow-right simple-arrow"></i>';
                $html .= '</a>';
            }
        }
        
        // Agregar footer del menú
        $html .= '<div class="dropdown-menu-footer">';
        $html .= '  <a href="productos.php" class="view-all-products">';
        $html .= '    <i class="fas fa-shopping-bag"></i>';
        $html .= '    <span>Ver Todos los Productos</span>';
        $html .= '  </a>';
        $html .= '</div>';
    } else {
        // Mensaje cuando no hay categorías
        $html .= '<div class="empty-menu">';
        $html .= '  <i class="fas fa-box-open"></i>';
        $html .= '  <p>Categorías próximamente</p>';
        $html .= '  <a href="productos.php" class="btn-outline-pinche btn-sm">Ver Productos</a>';
        $html .= '</div>';
    }
    
    return $html;
}
?>