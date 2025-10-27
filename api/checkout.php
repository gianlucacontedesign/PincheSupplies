<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

try {
    require_once '../config/database.php';
    
    $database = new Database();
    $db = $database->getConnection();
    
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    // Validar datos requeridos
    $required_fields = ['nombre', 'apellido', 'email', 'telefono', 'direccion', 'ciudad', 'provincia', 'metodo_pago'];
    foreach ($required_fields as $field) {
        if (empty($input[$field])) {
            throw new Exception("El campo {$field} es requerido");
        }
    }
    
    // Obtener items del carrito
    if (!isset($_SESSION['cart_session_id'])) {
        throw new Exception('Carrito vacío');
    }
    
    $session_id = $_SESSION['cart_session_id'];
    
    $stmt = $db->prepare("
        SELECT ci.*, p.nombre, p.precio, p.stock 
        FROM carrito_items ci 
        JOIN productos p ON ci.producto_id = p.id 
        WHERE ci.session_id = ?
    ");
    $stmt->execute([$session_id]);
    $cart_items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($cart_items)) {
        throw new Exception('El carrito está vacío');
    }
    
    // Verificar stock
    foreach ($cart_items as $item) {
        if ($item['cantidad'] > $item['stock']) {
            throw new Exception("Stock insuficiente para: {$item['nombre']}");
        }
    }
    
    // Calcular totales
    $subtotal = 0;
    foreach ($cart_items as $item) {
        $subtotal += $item['precio'] * $item['cantidad'];
    }
    
    $costo_envio = ($subtotal >= 100000) ? 0 : 5000; // Envío gratis sobre $100k
    $total = $subtotal + $costo_envio;
    
    // Generar código de pedido
    $codigo_pedido = 'PS-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    
    // Iniciar transacción
    $db->beginTransaction();
    
    try {
        // Crear el pedido
        $stmt = $db->prepare("
            INSERT INTO pedidos (
                codigo_pedido, usuario_id, nombre_cliente, apellido_cliente, email_cliente, 
                telefono_cliente, direccion_envio, ciudad_envio, provincia_envio, 
                codigo_postal_envio, subtotal, costo_envio, total, metodo_pago, estado
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pendiente')
        ");
        
        $user_id = $_SESSION['user_id'] ?? null;
        
        $stmt->execute([
            $codigo_pedido,
            $user_id,
            $input['nombre'],
            $input['apellido'],
            $input['email'],
            $input['telefono'],
            $input['direccion'],
            $input['ciudad'],
            $input['provincia'],
            $input['codigo_postal'] ?? '',
            $subtotal,
            $costo_envio,
            $total,
            $input['metodo_pago']
        ]);
        
        $pedido_id = $db->lastInsertId();
        
        // Agregar detalles del pedido
        $stmt = $db->prepare("
            INSERT INTO pedido_detalles (
                pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal
            ) VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        foreach ($cart_items as $item) {
            $item_subtotal = $item['precio'] * $item['cantidad'];
            $stmt->execute([
                $pedido_id,
                $item['producto_id'],
                $item['nombre'],
                $item['precio'],
                $item['cantidad'],
                $item_subtotal
            ]);
            
            // Reducir stock
            $stmt_stock = $db->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
            $stmt_stock->execute([$item['cantidad'], $item['producto_id']]);
        }
        
        // Limpiar carrito
        $stmt = $db->prepare("DELETE FROM carrito_items WHERE session_id = ?");
        $stmt->execute([$session_id]);
        
        // Confirmar transacción
        $db->commit();
        
        // Procesar método de pago
        $response_data = [
            'success' => true,
            'pedido_id' => $pedido_id,
            'codigo_pedido' => $codigo_pedido,
            'total' => $total,
            'message' => 'Pedido creado exitosamente'
        ];
        
        // Si es MercadoPago, crear preferencia de pago
        if ($input['metodo_pago'] === 'mercadopago') {
            require_once '../config/mercadopago.php';
            
            $pedido_data = [
                'pedido_id' => $pedido_id,
                'codigo_pedido' => $codigo_pedido,
                'items' => $cart_items,
                'costo_envio' => $costo_envio,
                'total' => $total,
                'nombre_cliente' => $input['nombre'],
                'apellido_cliente' => $input['apellido'],
                'email_cliente' => $input['email'],
                'telefono_cliente' => $input['telefono'],
                'direccion_envio' => $input['direccion'],
                'codigo_postal_envio' => $input['codigo_postal'] ?? ''
            ];
            
            $mp_preference = createPincheSuppliesPayment($pedido_data);
            
            if (isset($mp_preference['error'])) {
                // Si hay error con MercadoPago, mantener el pedido como pendiente
                $response_data['warning'] = 'Pedido creado, pero error al generar link de pago: ' . $mp_preference['error'];
                $response_data['payment_method'] = 'manual'; // Cambiar a manual
            } else {
                $response_data['mercadopago'] = [
                    'preference_id' => $mp_preference['id'],
                    'init_point' => $mp_preference['init_point'],
                    'sandbox_init_point' => $mp_preference['sandbox_init_point'] ?? null
                ];
                $response_data['payment_method'] = 'mercadopago';
            }
        }
        
        // Respuesta exitosa
        echo json_encode($response_data);
        
    } catch (Exception $e) {
        $db->rollBack();
        throw $e;
    }
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>