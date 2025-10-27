<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

try {
    require_once '../config/database.php';
    
    $database = new Database();
    $db = $database->getConnection();
    
    // Generar session_id si no existe
    if (!isset($_SESSION['cart_session_id'])) {
        $_SESSION['cart_session_id'] = uniqid('cart_', true);
    }
    $session_id = $_SESSION['cart_session_id'];
    
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // Obtener items del carrito
        $stmt = $db->prepare("
            SELECT c.*, p.nombre as name, p.descripcion as description, p.precio as price, 
                   p.imagen as image_url, p.stock 
            FROM carrito_items c 
            JOIN productos p ON c.producto_id = p.id 
            WHERE c.session_id = ?
        ");
        $stmt->execute([$session_id]);
        $items = $stmt->fetchAll();
        
        // Calcular resumen
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['price'] * $item['cantidad'];
        }
        
        $shipping = $subtotal > 0 ? ($subtotal >= 100 ? 0 : 15) : 0;
        $tax = $subtotal * 0.19; // 19% IVA
        $total = $subtotal + $shipping + $tax;
        
        $summary = [
            'items_count' => count($items),
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'tax' => $tax,
            'total' => $total
        ];
        
        echo json_encode([
            'items' => $items,
            'summary' => $summary
        ]);
        
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $action = $input['action'] ?? '';
        
        switch ($action) {
            case 'add':
                $product_id = $input['product_id'];
                $quantity = $input['quantity'] ?? 1;
                
                // Verificar si el producto existe y tiene stock
                $stmt = $db->prepare("SELECT * FROM productos WHERE id = ?");
                $stmt->execute([$product_id]);
                $product = $stmt->fetch();
                
                if (!$product) {
                    throw new Exception('Producto no encontrado');
                }
                
                if (!isset($product['precio']) || $product['precio'] <= 0) {
                    throw new Exception('Precio del producto no válido');
                }
                
                // Verificar stock
                $stmt = $db->prepare("SELECT SUM(cantidad) as total_in_cart FROM carrito_items WHERE producto_id = ? AND session_id = ?");
                $stmt->execute([$product_id, $session_id]);
                $result = $stmt->fetch();
                $current_in_cart = $result['total_in_cart'] ?: 0;
                
                if ($current_in_cart + $quantity > $product['stock']) {
                    throw new Exception('Stock insuficiente');
                }
                
                // Agregar o actualizar
                $stmt = $db->prepare("SELECT * FROM carrito_items WHERE producto_id = ? AND session_id = ?");
                $stmt->execute([$product_id, $session_id]);
                $existing = $stmt->fetch();
                
                if ($existing) {
                    $stmt = $db->prepare("UPDATE carrito_items SET cantidad = cantidad + ? WHERE id = ?");
                    $stmt->execute([$quantity, $existing['id']]);
                } else {
                    $stmt = $db->prepare("INSERT INTO carrito_items (session_id, producto_id, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$session_id, $product_id, $quantity, $product['precio']]);
                }
                
                echo json_encode(['success' => true, 'message' => 'Producto agregado al carrito']);
                break;
                
            case 'update':
                $product_id = $input['product_id'];
                $quantity = $input['quantity'];
                
                if ($quantity <= 0) {
                    $stmt = $db->prepare("DELETE FROM carrito_items WHERE producto_id = ? AND session_id = ?");
                    $stmt->execute([$product_id, $session_id]);
                } else {
                    $stmt = $db->prepare("UPDATE carrito_items SET cantidad = ? WHERE producto_id = ? AND session_id = ?");
                    $stmt->execute([$quantity, $product_id, $session_id]);
                }
                
                echo json_encode(['success' => true, 'message' => 'Carrito actualizado']);
                break;
                
            case 'remove':
                $product_id = $input['product_id'];
                
                $stmt = $db->prepare("DELETE FROM carrito_items WHERE producto_id = ? AND session_id = ?");
                $stmt->execute([$product_id, $session_id]);
                
                echo json_encode(['success' => true, 'message' => 'Producto eliminado del carrito']);
                break;
                
            case 'clear':
                $stmt = $db->prepare("DELETE FROM carrito_items WHERE session_id = ?");
                $stmt->execute([$session_id]);
                
                echo json_encode(['success' => true, 'message' => 'Carrito vaciado']);
                break;
                
            default:
                throw new Exception('Acción no válida');
        }
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>