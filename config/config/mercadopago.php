<?php
/**
 * Configuración de MercadoPago para Pinche Supplies
 * Configura tus credenciales de MercadoPago aquí
 */

class MercadoPagoConfig {
    // SANDBOX (Para pruebas) - Tokens reales de testing de MercadoPago
    private static $access_token_sandbox = 'TEST-8024492542442048-100419-6d3f51a0c7b6c19e27b37f1c3bb81c2d-1458749686';
    private static $public_key_sandbox = 'TEST-25b516c8-d8b9-4d8e-b5ba-1b20d6be5b6e';
    
    // PRODUCCIÓN (Para pagos reales)
    private static $access_token_prod = 'PROD-ACCESS-TOKEN';    // Reemplazar con tu token de producción
    private static $public_key_prod = 'PROD-PUBLIC-KEY';       // Reemplazar con tu key pública de producción
    
    // Configuración del entorno (cambiar a false en producción)
    private static $sandbox_mode = true;
    
    // Configuración de alias para cobros
    private static $marketplace_fee = 0; // Comisión del marketplace (0%)
    private static $collector_id = null; // ID del cobrador (se obtiene automáticamente)
    private static $alias = 'pinche.supplies.mp'; // Alias para cobros
    
    public static function getAccessToken() {
        return self::$sandbox_mode ? self::$access_token_sandbox : self::$access_token_prod;
    }
    
    public static function getPublicKey() {
        return self::$sandbox_mode ? self::$public_key_sandbox : self::$public_key_prod;
    }
    
    public static function isSandbox() {
        return self::$sandbox_mode;
    }
    
    public static function getAlias() {
        return self::$alias;
    }
    
    public static function getMarketplaceFee() {
        return self::$marketplace_fee;
    }
    
    public static function setSandboxMode($mode) {
        self::$sandbox_mode = $mode;
    }
    
    // URLs de retorno
    public static function getSuccessUrl() {
        return 'http://localhost:8080/pago-exitoso.php';
    }
    
    public static function getFailureUrl() {
        return 'http://localhost:8080/pago-fallido.php';
    }
    
    public static function getPendingUrl() {
        return 'http://localhost:8080/pago-pendiente.php';
    }
}

/**
 * Crear preferencia de pago para Pinche Supplies con alias específico
 * 
 * @param array $pedido_info Información del pedido
 * @return array Respuesta de la API de MercadoPago
 */
function createPincheSuppliesPayment($pedido_info) {
    $access_token = MercadoPagoConfig::getAccessToken();
    
    // Preparar items para MercadoPago
    $items = [];
    foreach ($pedido_info['items'] as $item) {
        $items[] = [
            'title' => $item['nombre'],
            'quantity' => $item['cantidad'],
            'unit_price' => (float)$item['precio'],
            'currency_id' => 'ARS'
        ];
    }
    
    // Añadir costo de envío como ítem separado si existe
    if ($pedido_info['costo_envio'] > 0) {
        $items[] = [
            'title' => 'Costo de Envío',
            'quantity' => 1,
            'unit_price' => (float)$pedido_info['costo_envio'],
            'currency_id' => 'ARS'
        ];
    }
    
    // Estructura de la preferencia de pago
    $preference = [
        'items' => $items,
        'payer' => [
            'name' => $pedido_info['nombre_cliente'],
            'surname' => $pedido_info['apellido_cliente'],
            'email' => $pedido_info['email_cliente'],
            'phone' => [
                'area_code' => substr($pedido_info['telefono_cliente'], 0, 2) ?: '11',
                'number' => $pedido_info['telefono_cliente']
            ],
            'address' => [
                'street_name' => $pedido_info['direccion_envio'],
                'zip_code' => $pedido_info['codigo_postal_envio'] ?: '1000'
            ]
        ],
        'back_urls' => [
            'success' => MercadoPagoConfig::getSuccessUrl() . '?pedido=' . $pedido_info['codigo_pedido'],
            'failure' => MercadoPagoConfig::getFailureUrl() . '?pedido=' . $pedido_info['codigo_pedido'],
            'pending' => MercadoPagoConfig::getPendingUrl() . '?pedido=' . $pedido_info['codigo_pedido']
        ],
        'auto_return' => 'approved',
        'external_reference' => $pedido_info['codigo_pedido'],
        'statement_descriptor' => 'PINCHE SUPPLIES',
        'notification_url' => $_SERVER['HTTP_HOST'] . '/webhooks/mercadopago.php?pedido=' . $pedido_info['codigo_pedido'],
        'metadata' => [
            'pedido_id' => $pedido_info['pedido_id'],
            'codigo_pedido' => $pedido_info['codigo_pedido'],
            'alias' => MercadoPagoConfig::getAlias()
        ]
    ];
    
    // Configurar cURL para hacer la petición a MercadoPago
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.mercadopago.com/checkout/preferences');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $access_token,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($preference));
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code === 201) {
        return json_decode($response, true);
    } else {
        return ['error' => 'Error al crear la preferencia de pago', 'details' => $response, 'http_code' => $http_code];
    }
}

/**
 * Función para crear una preferencia de pago básica
 * 
 * @param array $items Array de productos del carrito
 * @param array $buyer_info Información del comprador
 * @return array Respuesta de la API de MercadoPago
 */
function createMercadoPagoPreference($items, $buyer_info) {
    $access_token = MercadoPagoConfig::getAccessToken();
    
    // Estructura de la preferencia de pago
    $preference = [
        'items' => $items,
        'payer' => [
            'name' => $buyer_info['name'] ?? '',
            'surname' => $buyer_info['surname'] ?? '',
            'email' => $buyer_info['email'] ?? '',
            'phone' => [
                'area_code' => $buyer_info['area_code'] ?? '11',
                'number' => $buyer_info['phone'] ?? ''
            ]
        ],
        'back_urls' => [
            'success' => MercadoPagoConfig::getSuccessUrl(),
            'failure' => MercadoPagoConfig::getFailureUrl(),
            'pending' => MercadoPagoConfig::getPendingUrl()
        ],
        'auto_return' => 'approved',
        'payment_methods' => [
            'excluded_payment_types' => [
                ['id' => 'credit_card'] // Excluir tarjetas de crédito por ahora
            ],
            'installments' => 1 // Solo 1 cuota por ahora
        ],
        'statement_descriptor' => 'PINCHE SUPPLIES', // Nombre que aparece en el resumen
        'external_reference' => $buyer_info['codigo_pedido'] ?? 'PS-' . time(), // Referencia externa
        'notification_url' => $buyer_info['notification_url'] ?? null // URL para webhooks
    ];
    
    // Configurar cURL para hacer la petición a MercadoPago
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, 'https://api.mercadopago.com/checkout/preferences');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . $access_token,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($preference));
    
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($http_code === 201) {
        return json_decode($response, true);
    } else {
        return ['error' => 'Error al crear la preferencia de pago', 'details' => $response];
    }
}

/**
 * Ejemplo de uso:
 * 
 * $cart_items = [
 *     [
 *         'title' => 'Máquina de Tatuar Rotativa',
 *         'quantity' => 1,
 *         'unit_price' => 45000.00,
 *         'currency_id' => 'ARS'
 *     ]
 * ];
 * 
 * $buyer = [
 *     'name' => 'Juan',
 *     'surname' => 'Pérez',
 *     'email' => 'juan@email.com',
 *     'phone' => '1234567890'
 * ];
 * 
 * $preference = createMercadoPagoPreference($cart_items, $buyer);
 * 
 * if (!isset($preference['error'])) {
 *     // Redirigir al checkout de MercadoPago
 *     header('Location: ' . $preference['init_point']);
 * }
 */
?>