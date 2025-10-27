<?php
/**
 * Webhook para recibir notificaciones de MercadoPago
 * Este archivo maneja las notificaciones IPN (Instant Payment Notification)
 */

// Log de debug - eliminar en producción
error_log("MercadoPago Webhook - " . date('Y-m-d H:i:s') . " - " . $_SERVER['REQUEST_METHOD']);

require_once '../config/database.php';
require_once '../config/mercadopago.php';

// Verificar que sea POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

// Obtener el contenido del webhook
$input = file_get_contents('php://input');
$data = json_decode($input, true);

// Log del contenido recibido
error_log("Webhook data: " . $input);

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Verificar que tengamos los datos necesarios
    if (!isset($data['type']) || !isset($data['data']['id'])) {
        error_log("Webhook: Datos insuficientes");
        http_response_code(400);
        exit('Bad request');
    }
    
    $notification_type = $data['type'];
    $payment_id = $data['data']['id'];
    
    // Solo procesar notificaciones de pago
    if ($notification_type !== 'payment') {
        error_log("Webhook: Tipo de notificación no soportado: " . $notification_type);
        http_response_code(200);
        exit('OK');
    }
    
    // Obtener información del pago desde MercadoPago
    $access_token = MercadoPagoConfig::getAccessToken();
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://api.mercadopago.com/v1/payments/{$payment_id}");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $access_token
    ]);
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code !== 200) {
        error_log("Webhook: Error al obtener información del pago: " . $response);
        http_response_code(500);
        exit('Error getting payment info');
    }
    
    $payment_info = json_decode($response, true);
    
    if (!$payment_info) {
        error_log("Webhook: Respuesta de pago inválida");
        http_response_code(500);
        exit('Invalid payment response');
    }
    
    // Obtener referencia externa (código de pedido)
    $external_reference = $payment_info['external_reference'] ?? null;
    
    if (!$external_reference) {
        error_log("Webhook: Sin referencia externa en el pago");
        http_response_code(400);
        exit('No external reference');
    }
    
    // Buscar el pedido en nuestra base de datos
    $stmt = $db->prepare("SELECT id, estado, total FROM pedidos WHERE codigo_pedido = ?");
    $stmt->execute([$external_reference]);
    $pedido = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$pedido) {
        error_log("Webhook: Pedido no encontrado: " . $external_reference);
        http_response_code(404);
        exit('Order not found');
    }
    
    // Mapear estados de MercadoPago a nuestros estados
    $payment_status = $payment_info['status'];
    $nuevo_estado = 'pendiente';
    
    switch ($payment_status) {
        case 'approved':
            $nuevo_estado = 'confirmado';
            break;
        case 'pending':
        case 'in_process':
            $nuevo_estado = 'pendiente';
            break;
        case 'rejected':
        case 'cancelled':
            $nuevo_estado = 'cancelado';
            break;
        case 'refunded':
        case 'charged_back':
            $nuevo_estado = 'cancelado';
            break;
    }
    
    // Solo actualizar si el estado cambió
    if ($pedido['estado'] !== $nuevo_estado) {
        // Actualizar estado del pedido
        $stmt = $db->prepare("UPDATE pedidos SET estado = ?, fecha_actualizacion = NOW() WHERE codigo_pedido = ?");
        $stmt->execute([$nuevo_estado, $external_reference]);
        
        // Registrar el pago en una tabla de transacciones (si existe)
        try {
            $stmt = $db->prepare("
                INSERT INTO transacciones_mp (
                    pedido_id, payment_id, status, amount, external_reference, 
                    payment_method, payment_type, date_created, date_approved, webhook_data
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE 
                    status = VALUES(status),
                    date_approved = VALUES(date_approved),
                    webhook_data = VALUES(webhook_data)
            ");
            
            $stmt->execute([
                $pedido['id'],
                $payment_id,
                $payment_status,
                $payment_info['transaction_amount'] ?? 0,
                $external_reference,
                $payment_info['payment_method_id'] ?? '',
                $payment_info['payment_type_id'] ?? '',
                $payment_info['date_created'] ?? null,
                $payment_info['date_approved'] ?? null,
                json_encode($payment_info)
            ]);
        } catch (Exception $e) {
            // La tabla de transacciones puede no existir, no es crítico
            error_log("Webhook: No se pudo registrar transacción: " . $e->getMessage());
        }
        
        error_log("Webhook: Pedido {$external_reference} actualizado a estado: {$nuevo_estado}");
        
        // Aquí podrías agregar lógica adicional como:
        // - Enviar email de confirmación
        // - Actualizar stock
        // - Notificar al sistema de envíos
        
        if ($nuevo_estado === 'confirmado') {
            // Pago aprobado - podrías enviar email de confirmación
            error_log("Webhook: Pago aprobado para pedido {$external_reference}");
        }
    }
    
    // Respuesta exitosa
    http_response_code(200);
    echo "OK";
    
} catch (Exception $e) {
    error_log("Webhook Error: " . $e->getMessage());
    http_response_code(500);
    echo "Internal server error";
}
?>