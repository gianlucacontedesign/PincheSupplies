<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

try {
    require_once '../config/database.php';
    
    $database = new Database();
    $db = $database->getConnection();
    
    // Consulta corregida con nombres de tablas en español
    $stmt = $db->query("SELECT p.*, c.nombre as category_name 
                        FROM productos p 
                        LEFT JOIN categorias c ON p.categoria_id = c.id 
                        WHERE p.destacado = 1 
                        ORDER BY p.id DESC 
                        LIMIT 6");
    $products = $stmt->fetchAll();
    
    // Actualizar las URLs de imágenes para usar el proxy
    foreach ($products as &$product) {
        if (!empty($product['image_url'])) {
            // Extraer el nombre del archivo de la URL original
            $imageName = basename($product['image_url']);
            // Crear la nueva URL usando el proxy
            $product['image_url'] = '../mostrar-imagen.php?file=' . urlencode($imageName);
        }
    }
    
    echo json_encode($products);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>