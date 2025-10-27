<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

try {
    require_once '../config/database.php';
    
    $database = new Database();
    $db = $database->getConnection();
    
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        // Obtener productos
        $page = $_GET['page'] ?? 1;
        $per_page = $_GET['per_page'] ?? 12;
        $sort = $_GET['sort'] ?? 'name';
        $category = $_GET['category'] ?? null;
        $id = $_GET['id'] ?? null;
        
        $offset = ($page - 1) * $per_page;
        
        // Si se solicita un producto específico
        if ($id) {
            $stmt = $db->prepare("SELECT p.*, c.nombre as category_name FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id WHERE p.id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch();
            echo json_encode($product ?: null);
            exit;
        }
        
        // Construir query
        $where = "";
        $params = [];
        
        if ($category) {
            $where = "WHERE p.categoria_id = ?";
            $params[] = $category;
        }
        
        // Orden
        $order = "ORDER BY ";
        switch ($sort) {
            case 'price_asc':
                $order .= "p.precio ASC";
                break;
            case 'price_desc':
                $order .= "p.precio DESC";
                break;
            case 'newest':
                $order .= "p.id DESC";
                break;
            default:
                $order .= "p.nombre ASC";
        }
        
        // Contar total
        $count_sql = "SELECT COUNT(*) FROM productos p $where";
        $count_stmt = $db->prepare($count_sql);
        $count_stmt->execute($params);
        $total = $count_stmt->fetchColumn();
        
        // Obtener productos
        $sql = "SELECT p.*, c.nombre as category_name FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id $where $order LIMIT ? OFFSET ?";
        $params[] = (int)$per_page;
        $params[] = (int)$offset;
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();
        
        echo json_encode([
            'products' => $products,
            'total' => (int)$total,
            'current_page' => (int)$page,
            'per_page' => (int)$per_page,
            'total_pages' => ceil($total / $per_page)
        ]);
        
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>