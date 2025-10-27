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
    
    $input = $_POST; // Cambiar para usar POST en lugar de JSON
    
    if (!isset($input['order_id']) || !isset($input['status'])) {
        throw new Exception('Datos incompletos');
    }
    
    $orderId = $input['order_id'];
    $newStatus = $input['status'];
    
    // Validar estado
    $validStatuses = ['pendiente', 'procesando', 'enviado', 'entregado', 'cancelado'];
    if (!in_array($newStatus, $validStatuses)) {
        throw new Exception('Estado inválido');
    }
    
    // Actualizar estado del pedido
    $stmt = $db->prepare("
        UPDATE pedidos 
        SET estado = ?, fecha_actualizacion = NOW() 
        WHERE id = ?
    ");
    
    $stmt->execute([$newStatus, $orderId]);
    
    if ($stmt->rowCount() > 0) {
        // Obtener datos del pedido para logging
        $stmt = $db->prepare("SELECT email, total FROM pedidos WHERE id = ?");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Log de la acción
        error_log("Admin: Estado del pedido #{$orderId} cambiado a: $newStatus");
        
        echo json_encode([
            'success' => true,
            'message' => 'Estado actualizado exitosamente',
            'new_status' => $newStatus,
            'order_id' => $orderId
        ]);
    } else {
        throw new Exception('No se pudo actualizar el pedido');
    }
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>