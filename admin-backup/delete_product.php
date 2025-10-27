<?php
session_start();
require_once '../config/database.php';

// Check admin authentication
if (!isset($_SESSION['admin_logged'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

header('Content-Type: application/json');

$database = new Database();
$db = $database->getConnection();

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $id = $input['id'] ?? null;
        
        if (!$id) {
            echo json_encode(['success' => false, 'error' => 'ID del producto requerido']);
            exit;
        }
        
        // Obtener información del producto para eliminar imagen
        $stmt = $db->prepare("SELECT imagen FROM productos WHERE id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        
        // Eliminar archivo de imagen si existe
        if ($product && $product['imagen'] && strpos($product['imagen'], 'images/products/') === 0) {
            $image_path = '../' . $product['imagen'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        
        // Eliminar producto de la base de datos
        $stmt = $db->prepare("DELETE FROM productos WHERE id = ?");
        if ($stmt->execute([$id])) {
            echo json_encode(['success' => true, 'message' => 'Producto eliminado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al eliminar el producto']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Error al procesar la solicitud: ' . $e->getMessage()]);
}
?>