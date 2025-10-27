<?php
session_start();
include_once '../config/database.php';
include_once '../includes/functions.php';

header('Content-Type: application/json');

$database = new Database();
$db = $database->getConnection();

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'add':
        $product_id = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        if ($product_id > 0 && $quantity > 0) {
            // Verificar que el producto existe y está activo
            $query = "SELECT id, nombre, stock FROM productos WHERE id = ? AND activo = 1";
            $stmt = $db->prepare($query);
            $stmt->bindParam(1, $product_id);
            $stmt->execute();
            $product = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($product) {
                // Verificar stock
                $current_quantity = $_SESSION['carrito'][$product_id] ?? 0;
                if (($current_quantity + $quantity) <= $product['stock']) {
                    addToCart($product_id, $quantity);
                    echo json_encode([
                        'success' => true,
                        'message' => 'Producto agregado al carrito',
                        'count' => getCartItemCount()
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Stock insuficiente'
                    ]);
                }
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Producto no encontrado'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Datos inválidos'
            ]);
        }
        break;
        
    case 'remove':
        $product_id = (int)($_POST['product_id'] ?? 0);
        
        if ($product_id > 0) {
            removeFromCart($product_id);
            echo json_encode([
                'success' => true,
                'message' => 'Producto removido del carrito',
                'count' => getCartItemCount()
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'ID de producto inválido'
            ]);
        }
        break;
        
    case 'update':
        $product_id = (int)($_POST['product_id'] ?? 0);
        $quantity = (int)($_POST['quantity'] ?? 0);
        
        if ($product_id > 0) {
            if ($quantity > 0) {
                // Verificar stock
                $query = "SELECT stock FROM productos WHERE id = ? AND activo = 1";
                $stmt = $db->prepare($query);
                $stmt->bindParam(1, $product_id);
                $stmt->execute();
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($product && $quantity <= $product['stock']) {
                    $_SESSION['carrito'][$product_id] = $quantity;
                    echo json_encode([
                        'success' => true,
                        'message' => 'Cantidad actualizada',
                        'count' => getCartItemCount()
                    ]);
                } else {
                    echo json_encode([
                        'success' => false,
                        'message' => 'Stock insuficiente'
                    ]);
                }
            } else {
                removeFromCart($product_id);
                echo json_encode([
                    'success' => true,
                    'message' => 'Producto removido',
                    'count' => getCartItemCount()
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'ID de producto inválido'
            ]);
        }
        break;
        
    case 'count':
        echo json_encode([
            'success' => true,
            'count' => getCartItemCount(),
            'total' => getCartTotal()
        ]);
        break;
        
    case 'clear':
        $_SESSION['carrito'] = array();
        echo json_encode([
            'success' => true,
            'message' => 'Carrito vaciado',
            'count' => 0
        ]);
        break;
        
    default:
        echo json_encode([
            'success' => false,
            'message' => 'Acción no válida'
        ]);
        break;
}
?>