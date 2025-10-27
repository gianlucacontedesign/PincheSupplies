<?php
session_start();
require_once '../config/database.php';

// Verificar autenticación de admin
if (!isset($_SESSION['admin_logged'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

$database = new Database();
$db = $database->getConnection();

header('Content-Type: application/json');

try {
    if ($_POST['action'] === 'update_category') {
        $category_id = (int)$_POST['category_id'];
        $name = trim($_POST['name']);
        $description = trim($_POST['description']);
        
        if (empty($name)) {
            echo json_encode(['success' => false, 'error' => 'El nombre de la categoría es requerido']);
            exit;
        }
        
        // Verificar que no existe otra categoría con el mismo nombre
        $stmt = $db->prepare("SELECT id FROM categorias WHERE nombre = ? AND id != ?");
        $stmt->execute([$name, $category_id]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'error' => 'Ya existe una categoría con ese nombre']);
            exit;
        }
        
        $stmt = $db->prepare("UPDATE categorias SET nombre = ?, descripcion = ? WHERE id = ?");
        $stmt->execute([$name, $description, $category_id]);
        
        echo json_encode(['success' => true, 'message' => 'Categoría actualizada exitosamente']);
        
    } elseif ($_POST['action'] === 'delete') {
        $category_id = (int)$_POST['category_id'];
        
        // Verificar si hay productos en esta categoría
        $stmt = $db->prepare("SELECT COUNT(*) FROM productos WHERE categoria_id = ?");
        $stmt->execute([$category_id]);
        $product_count = $stmt->fetchColumn();
        
        if ($product_count > 0) {
            // Actualizar productos para quitar la categoría
            $stmt = $db->prepare("UPDATE productos SET categoria_id = NULL WHERE categoria_id = ?");
            $stmt->execute([$category_id]);
        }
        
        // Eliminar la categoría
        $stmt = $db->prepare("DELETE FROM categorias WHERE id = ?");
        $stmt->execute([$category_id]);
        
        echo json_encode(['success' => true, 'message' => 'Categoría eliminada exitosamente']);
        
    } else {
        echo json_encode(['success' => false, 'error' => 'Acción no válida']);
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Error al procesar la solicitud: ' . $e->getMessage()]);
}
?>