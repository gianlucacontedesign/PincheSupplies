<?php
session_start();
require_once '../config/database.php';

// Verificar autenticación
if (!isset($_SESSION['admin_logged'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

header('Content-Type: application/json');

$database = new Database();
$db = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    // Obtener información del producto
    $stmt = $db->prepare("SELECT * FROM productos WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $product = $stmt->fetch();
    
    if ($product) {
        echo json_encode(['success' => true, 'product' => $product]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Producto no encontrado']);
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update') {
        // Actualizar producto
        $stmt = $db->prepare("UPDATE productos SET nombre = ?, descripcion = ?, precio = ?, categoria_id = ?, imagen = ?, stock = ?, destacado = ? WHERE id = ?");
        $result = $stmt->execute([
            $_POST['name'],
            $_POST['description'],
            $_POST['price'],
            $_POST['category_id'],
            $_POST['image_url'],
            $_POST['stock'],
            isset($_POST['featured']) ? 1 : 0,
            $_POST['product_id']
        ]);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Producto actualizado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al actualizar el producto']);
        }
    }
    
    if ($action === 'delete') {
        // Eliminar producto y su imagen
        $stmt = $db->prepare("SELECT imagen FROM productos WHERE id = ?");
        $stmt->execute([$_POST['product_id']]);
        $product = $stmt->fetch();
        
        if ($product && $product['imagen'] && strpos($product['imagen'], 'images/products/') === 0) {
            $image_path = '../' . $product['imagen'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        
        $stmt = $db->prepare("DELETE FROM productos WHERE id = ?");
        $result = $stmt->execute([$_POST['product_id']]);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Producto eliminado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al eliminar el producto']);
        }
    }
    exit;
}

echo json_encode(['success' => false, 'error' => 'Acción no válida']);
?>