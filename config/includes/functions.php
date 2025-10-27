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

// Obtener categorías dinámicamente (solo desde DB)
function getCategorias($db = null) {
    // Solo obtener de la base de datos, sin fallback fijo
    if ($db) {
        try {
            $query = "SELECT id, nombre FROM categorias ORDER BY id";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            return $categorias; // Devolver array vacío si no hay categorías
        } catch (Exception $e) {
            error_log("Error obteniendo categorías: " . $e->getMessage());
            return []; // Array vacío en caso de error
        }
    }
    
    return []; // Array vacío si no hay conexión DB
}

// Generar HTML del menú de categorías
function generateCategoriesMenu($db = null) {
    $categorias = getCategorias($db);
    $html = '';
    
    // Solo mostrar categorías si existen en la DB
    if (!empty($categorias)) {
        foreach ($categorias as $categoria) {
            $html .= '<a href="productos.php?categoria=' . $categoria['id'] . '">' . htmlspecialchars($categoria['nombre']) . '</a>';
        }
    }
    
    return $html;
}
?>