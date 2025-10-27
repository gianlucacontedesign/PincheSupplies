<?php
require_once 'config/database.php';
require_once 'config/mercadopago.php';

echo "🧪 VERIFICANDO CONFIGURACIÓN PARA PRUEBAS SANDBOX\n";
echo "=================================================\n\n";

// 1. Verificar modo sandbox
echo "🔧 CONFIGURACIÓN DE MERCADOPAGO:\n";
echo "================================\n";

if (MercadoPagoConfig::isSandbox()) {
    echo "✅ Modo: SANDBOX (Perfecto para pruebas)\n";
} else {
    echo "⚠️  Modo: PRODUCCIÓN (Cambiar a sandbox para pruebas)\n";
}

echo "🔑 Access Token: " . substr(MercadoPagoConfig::getAccessToken(), 0, 20) . "...\n";
echo "🗝️  Public Key: " . substr(MercadoPagoConfig::getPublicKey(), 0, 20) . "...\n";
echo "💰 Alias: " . MercadoPagoConfig::getAlias() . "\n\n";

// 2. Probar conexión con MercadoPago
echo "🌐 PROBANDO CONEXIÓN CON MERCADOPAGO:\n";
echo "====================================\n";

$access_token = MercadoPagoConfig::getAccessToken();

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.mercadopago.com/users/me');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $access_token
]);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code === 200) {
    $user_data = json_decode($response, true);
    echo "✅ Conexión exitosa con MercadoPago\n";
    echo "👤 Usuario: " . ($user_data['nickname'] ?? 'N/A') . "\n";
    echo "📧 Email: " . ($user_data['email'] ?? 'N/A') . "\n";
    echo "🆔 User ID: " . ($user_data['id'] ?? 'N/A') . "\n";
} else {
    echo "❌ Error conectando con MercadoPago\n";
    echo "📄 Código HTTP: $http_code\n";
    echo "📄 Respuesta: " . substr($response, 0, 200) . "\n";
}

echo "\n";

// 3. Verificar base de datos
echo "🗄️  VERIFICANDO BASE DE DATOS:\n";
echo "==============================\n";

try {
    $database = new Database();
    $pdo = $database->getConnection();
    
    echo "✅ Conexión a base de datos establecida\n";
    
    // Verificar tablas críticas
    $tables = ['productos', 'carrito_items', 'pedidos', 'pedido_detalles'];
    
    foreach ($tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            $stmt = $pdo->query("SELECT COUNT(*) as count FROM $table");
            $count = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
            echo "✅ Tabla '$table': $count registros\n";
        } else {
            echo "❌ Tabla '$table': NO EXISTE\n";
        }
    }
    
} catch (Exception $e) {
    echo "❌ Error de base de datos: " . $e->getMessage() . "\n";
}

echo "\n";

// 4. Probar creación de preferencia de pago
echo "💳 PROBANDO CREACIÓN DE PREFERENCIA DE PAGO:\n";
echo "============================================\n";

$test_order = [
    'pedido_id' => 999,
    'codigo_pedido' => 'TEST-' . date('Ymd-His'),
    'items' => [
        [
            'nombre' => 'Producto de Prueba',
            'cantidad' => 1,
            'precio' => 1000.00
        ]
    ],
    'costo_envio' => 500.00,
    'total' => 1500.00,
    'nombre_cliente' => 'Juan',
    'apellido_cliente' => 'Pérez',
    'email_cliente' => 'test@example.com',
    'telefono_cliente' => '1234567890',
    'direccion_envio' => 'Calle Test 123',
    'codigo_postal_envio' => '1000'
];

try {
    $preference = createPincheSuppliesPayment($test_order);
    
    if (isset($preference['error'])) {
        echo "❌ Error creando preferencia: " . $preference['error'] . "\n";
        if (isset($preference['details'])) {
            echo "📄 Detalles: " . substr($preference['details'], 0, 300) . "\n";
        }
    } else {
        echo "✅ Preferencia de pago creada exitosamente\n";
        echo "🆔 Preference ID: " . $preference['id'] . "\n";
        echo "🔗 Sandbox URL: " . ($preference['sandbox_init_point'] ?? 'N/A') . "\n";
        echo "🔗 Init Point: " . ($preference['init_point'] ?? 'N/A') . "\n";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}

echo "\n";

// 5. Verificar archivos críticos
echo "📁 VERIFICANDO ARCHIVOS DEL SISTEMA:\n";
echo "====================================\n";

$files = [
    'api/checkout.php' => 'API de checkout',
    'checkout.php' => 'Página de checkout',
    'carrito.php' => 'Página del carrito',
    'productos.php' => 'Página de productos',
    'pago-exitoso.php' => 'Página éxito',
    'pago-fallido.php' => 'Página error',
    'pago-pendiente.php' => 'Página pendiente',
    'webhooks/mercadopago.php' => 'Webhook'
];

foreach ($files as $file => $desc) {
    if (file_exists($file)) {
        echo "✅ $desc ($file)\n";
    } else {
        echo "❌ $desc ($file) - FALTA\n";
    }
}

echo "\n";

// 6. Instrucciones para pruebas
echo "🚀 LISTO PARA PRUEBAS - PASOS A SEGUIR:\n";
echo "======================================\n\n";

echo "1. 🛒 AGREGAR PRODUCTOS AL CARRITO:\n";
echo "   • Ve a: http://localhost:8080/productos.php\n";
echo "   • Agrega algunos productos al carrito\n\n";

echo "2. 🛍️  IR AL CARRITO:\n";
echo "   • Ve a: http://localhost:8080/carrito.php\n";
echo "   • Verifica que los productos estén correctos\n\n";

echo "3. 💳 HACER CHECKOUT:\n";
echo "   • Clic en 'Proceder al Checkout'\n";
echo "   • Completa el formulario de datos\n";
echo "   • Selecciona 'MercadoPago' como método de pago\n\n";

echo "4. 🧪 DATOS DE PRUEBA PARA SANDBOX:\n";
echo "   Email: test_user_123456@testuser.com\n";
echo "   Tarjeta: 4170 0688 1010 8020\n";
echo "   Vencimiento: 11/25\n";
echo "   CVV: 123\n";
echo "   Nombre: APRO (para aprobar) o CONT (para rechazar)\n\n";

echo "5. ✅ VERIFICAR RESULTADOS:\n";
echo "   • El pago debería procesarse en sandbox\n";
echo "   • Deberías ser redirigido a la página de éxito\n";
echo "   • El estado del pedido debería actualizarse\n\n";

echo "🎯 URL PARA EMPEZAR: http://localhost:8080/productos.php\n\n";

echo "💡 TIPS:\n";
echo "========\n";
echo "• En sandbox puedes usar datos ficticios\n";
echo "• El dinero NO es real\n";
echo "• Usa 'APRO' como nombre para aprobar pagos\n";
echo "• Usa 'CONT' como nombre para rechazar pagos\n";
echo "• Revisa la consola del navegador si hay errores\n\n";

echo "📊 MONITOREO:\n";
echo "=============\n";
echo "# Ver pedidos creados:\n";
echo "docker compose exec db mysql -u root -p pinche_supplies -e \"SELECT codigo_pedido, estado, total, metodo_pago, fecha_creacion FROM pedidos ORDER BY fecha_creacion DESC LIMIT 5;\"\n\n";

echo "# Ver items del carrito:\n";
echo "docker compose exec db mysql -u root -p pinche_supplies -e \"SELECT * FROM carrito_items;\"\n\n";

echo "🎉 ¡TODO LISTO PARA PROBAR EN SANDBOX!\n";
?>