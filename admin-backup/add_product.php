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

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $price = $_POST['price'] ?? 0;
        $category_id = $_POST['category_id'] ?? null;
        $image_url = trim($_POST['image_url'] ?? '');
        $stock = $_POST['stock'] ?? 0;
        $featured = isset($_POST['featured']) ? 1 : 0;
        
        // Validaciones básicas
        if (empty($name)) {
            echo json_encode(['success' => false, 'error' => 'El nombre del producto es requerido']);
            exit;
        }
        
        if ($price <= 0) {
            echo json_encode(['success' => false, 'error' => 'El precio debe ser mayor a 0']);
            exit;
        }
        
        // Verificar que no existe otro producto con el mismo nombre
        $stmt = $db->prepare("SELECT id FROM productos WHERE nombre = ?");
        $stmt->execute([$name]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'error' => 'Ya existe un producto con ese nombre']);
            exit;
        }
        
        // Insertar producto
        $stmt = $db->prepare("INSERT INTO productos (nombre, descripcion, precio, categoria_id, imagen, stock, destacado) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([
            $name,
            $description,
            $price,
            $category_id ?: null,
            $image_url,
            $stock,
            $featured
        ]);
        
        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Producto agregado exitosamente']);
        } else {
            echo json_encode(['success' => false, 'error' => 'Error al agregar el producto']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Error al procesar la solicitud: ' . $e->getMessage()]);
}
?>