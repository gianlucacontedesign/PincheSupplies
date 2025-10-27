<?php
session_start();
header('Content-Type: application/json');

// Verificar autenticación
if (!isset($_SESSION['admin_logged'])) {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

require_once '../config/database.php';

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!isset($_GET['order_id'])) {
        throw new Exception('ID de pedido requerido');
    }
    
    $orderId = $_GET['order_id'];
    
    // Obtener datos del pedido
    $stmt = $db->prepare("
        SELECT * FROM pedidos 
        WHERE id = ?
    ");
    $stmt->execute([$orderId]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$order) {
        throw new Exception('Pedido no encontrado');
    }
    
    // Obtener detalles del pedido (productos)
    $stmt = $db->prepare("
        SELECT pd.*, p.imagen 
        FROM pedido_detalles pd
        LEFT JOIN productos p ON pd.producto_id = p.id
        WHERE pd.pedido_id = ?
    ");
    $stmt->execute([$orderId]);
    $orderDetails = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'success' => true,
        'order' => $order,
        'details' => $orderDetails
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>