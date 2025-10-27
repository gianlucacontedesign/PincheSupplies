<?php
session_start();
require_once '../config/database.php';

// Verificar autenticación de admin
if (!isset($_SESSION['admin_logged'])) {
    http_response_code(401);
    exit('No autorizado');
}

$database = new Database();
$db = $database->getConnection();

try {
    $stats = [];

    // Total de productos
    $stmt = $db->query("SELECT COUNT(*) as total FROM productos WHERE activo = 1");
    $stats['total_products'] = $stmt->fetch()['total'];

    // Total de pedidos (asumiendo que existe una tabla de pedidos)
    $stmt = $db->query("SELECT COUNT(*) as total FROM pedidos");
    $result = $stmt->fetch();
    $stats['total_orders'] = $result ? $result['total'] : 0;

    // Ingresos totales (simulado - en una implementación real se calcularía desde pedidos)
    $stmt = $db->query("SELECT SUM(precio * stock) as total FROM productos WHERE activo = 1");
    $result = $stmt->fetch();
    $stats['total_revenue'] = $result ? round($result['total'], 2) : 0;

    // Productos con stock bajo (menos de 5 unidades)
    $stmt = $db->query("SELECT COUNT(*) as total FROM productos WHERE stock < 5 AND activo = 1");
    $stats['low_stock'] = $stmt->fetch()['total'];

    // Top productos (por precio y stock)
    $stmt = $db->query("SELECT nombre, precio, stock FROM productos WHERE activo = 1 ORDER BY (precio * stock) DESC LIMIT 5");
    $stats['top_products'] = $stmt->fetchAll();

    // Distribución por categorías
    $stmt = $db->query("
        SELECT c.nombre, COUNT(p.id) as total 
        FROM categorias c 
        LEFT JOIN productos p ON c.id = p.categoria_id AND p.activo = 1
        GROUP BY c.id, c.nombre 
        ORDER BY total DESC
    ");
    $stats['category_distribution'] = $stmt->fetchAll();

    // Ventas mensuales (simuladas - en una implementación real vendría de la tabla de pedidos)
    $stats['monthly_sales'] = [
        rand(100, 200), rand(150, 250), rand(200, 300), rand(180, 280),
        rand(220, 320), rand(190, 290), rand(240, 340), rand(210, 310),
        rand(230, 330), rand(200, 300), rand(250, 350), rand(280, 380)
    ];

    header('Content-Type: application/json');
    echo json_encode($stats);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Error al obtener estadísticas: ' . $e->getMessage()]);
}
?>