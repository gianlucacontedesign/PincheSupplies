<?php
/**
 * Script final para preparar Pinche Supplies para producción
 * Incluye limpieza de archivos de prueba y configuración de MercadoPago
 */

echo "🚀 PREPARANDO PINCHE SUPPLIES PARA PRODUCCIÓN\n";
echo "=============================================\n\n";

// 1. Verificar archivos de prueba que se pueden eliminar
echo "📋 ARCHIVOS DE PRUEBA DETECTADOS:\n";
echo "==================================\n";

$test_files = [
    'insertar-productos-prueba.php',
    'test-compra.php', 
    'test-carrito.js',
    'configurar-base-datos.php',
    'crear-carrito-solo.php',
    'crear-tablas-checkout.php',
    'diagnostico.php',
    'verificar-tablas-checkout.php',
    'diagnostico-estructura.php',
    'corregir-estructura-checkout.php',
    'configurar-mercadopago-produccion.php'
];

$found_files = [];
foreach ($test_files as $file) {
    if (file_exists($file)) {
        $found_files[] = $file;
        echo "❌ $file (se puede eliminar)\n";
    }
}

if (empty($found_files)) {
    echo "✅ No se encontraron archivos de prueba\n";
}

echo "\n";

// 2. Verificar configuración de MercadoPago
echo "💳 VERIFICANDO CONFIGURACIÓN DE MERCADOPAGO:\n";
echo "============================================\n";

require_once 'config/mercadopago.php';

if (MercadoPagoConfig::isSandbox()) {
    echo "⚠️  Modo: SANDBOX (Pruebas)\n";
    echo "🔧 Acción requerida: Cambiar a producción\n";
} else {
    echo "✅ Modo: PRODUCCIÓN\n";
}

echo "💰 Alias configurado: " . MercadoPagoConfig::getAlias() . "\n";

$access_token = MercadoPagoConfig::getAccessToken();
if (strpos($access_token, 'TEST-') === 0) {
    echo "🔑 Token: SANDBOX\n";
} elseif (strpos($access_token, 'PROD-') === 0 && strlen($access_token) < 50) {
    echo "❌ Token: Placeholder de producción (no configurado)\n";
} else {
    echo "✅ Token: Producción configurado\n";
}

echo "\n";

// 3. Verificar base de datos
echo "🗄️  VERIFICANDO BASE DE DATOS:\n";
echo "==============================\n";

try {
    require_once 'config/database.php';
    $database = new Database();
    $pdo = $database->getConnection();
    
    $required_tables = ['productos', 'carrito_items', 'pedidos', 'pedido_detalles'];
    $all_tables_ok = true;
    
    foreach ($required_tables as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '$table'");
        if ($stmt->rowCount() > 0) {
            echo "✅ Tabla '$table' existe\n";
        } else {
            echo "❌ Tabla '$table' falta\n";
            $all_tables_ok = false;
        }
    }
    
    if ($all_tables_ok) {
        echo "✅ Todas las tablas necesarias están presentes\n";
    } else {
        echo "⚠️  Faltan tablas - ejecutar script de configuración\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "\n";
}

echo "\n";

// 4. Verificar archivos críticos
echo "📁 VERIFICANDO ARCHIVOS CRÍTICOS:\n";
echo "==================================\n";

$critical_files = [
    'config/mercadopago.php' => 'Configuración MercadoPago',
    'api/checkout.php' => 'API de checkout',
    'webhooks/mercadopago.php' => 'Webhook MercadoPago',
    'pago-exitoso.php' => 'Página pago exitoso',
    'pago-fallido.php' => 'Página pago fallido',
    'pago-pendiente.php' => 'Página pago pendiente'
];

foreach ($critical_files as $file => $description) {
    if (file_exists($file)) {
        echo "✅ $description ($file)\n";
    } else {
        echo "❌ $description ($file) - FALTA\n";
    }
}

echo "\n";

// 5. Resumen y pasos siguientes
echo "📋 RESUMEN Y PASOS SIGUIENTES:\n";
echo "==============================\n\n";

echo "🧹 LIMPIEZA (Opcional):\n";
if (!empty($found_files)) {
    echo "   # Eliminar archivos de prueba:\n";
    foreach ($found_files as $file) {
        echo "   rm $file\n";
    }
} else {
    echo "   ✅ No hay archivos de prueba para limpiar\n";
}

echo "\n💳 MERCADOPAGO (Requerido):\n";
echo "   1. Obtener credenciales reales de MercadoPago\n";
echo "   2. Editar config/mercadopago.php\n";
echo "   3. Cambiar \$sandbox_mode = false\n";
echo "   4. Configurar webhook en MercadoPago Developers\n";
echo "   5. Verificar alias pinche.supplies.mp\n";

echo "\n🌐 PRODUCCIÓN (Requerido):\n";
echo "   1. Configurar dominio real (no localhost)\n";
echo "   2. Configurar HTTPS\n";
echo "   3. Actualizar URLs en MercadoPago\n";
echo "   4. Configurar emails SMTP\n";
echo "   5. Revisar logs y monitoreo\n";

echo "\n🧪 PRUEBAS FINALES:\n";
echo "   1. Hacer compra de prueba real\n";
echo "   2. Verificar que pago llegue a pinche.supplies.mp\n";
echo "   3. Confirmar que webhook actualice estados\n";
echo "   4. Probar todos los métodos de pago\n";

echo "\n📚 DOCUMENTACIÓN:\n";
echo "   • Ver MERCADOPAGO-README.md para instrucciones detalladas\n";
echo "   • Revisar logs después de cada transacción\n";
echo "   • Mantener credenciales seguras\n";

echo "\n🎉 ¡PINCHE SUPPLIES ESTÁ CASI LISTO PARA PRODUCCIÓN!\n";
echo "====================================================\n";
echo "Solo faltan las credenciales reales de MercadoPago y el hosting con HTTPS.\n";
echo "Una vez configurado, todos los pagos llegarán a pinche.supplies.mp 💰\n\n";

// 6. Comando de limpieza rápida
if (!empty($found_files)) {
    echo "🚀 COMANDO RÁPIDO DE LIMPIEZA:\n";
    echo "==============================\n";
    echo "# Para eliminar todos los archivos de prueba de una vez:\n";
    echo "rm " . implode(' ', $found_files) . "\n\n";
}

echo "📞 ¿DUDAS? Revisa MERCADOPAGO-README.md o contacta soporte.\n";
?>