<?php
require_once 'config/mercadopago.php';

echo "🔍 VERIFICANDO CONFIGURACIÓN DEL ALIAS\n";
echo "======================================\n\n";

echo "💰 Alias configurado: " . MercadoPagoConfig::getAlias() . "\n";
echo "🏦 Este es el alias donde llegarán los pagos en producción\n\n";

// Mostrar cómo se envía en la preferencia de pago
echo "📋 CONFIGURACIÓN EN LA PREFERENCIA DE PAGO:\n";
echo "==========================================\n";

$ejemplo_pedido = [
    'pedido_id' => 123,
    'codigo_pedido' => 'PS-TEST-123',
    'items' => [['nombre' => 'Test', 'cantidad' => 1, 'precio' => 100]],
    'costo_envio' => 0,
    'total' => 100,
    'nombre_cliente' => 'Test',
    'apellido_cliente' => 'User',
    'email_cliente' => 'test@test.com',
    'telefono_cliente' => '123456789',
    'direccion_envio' => 'Test 123',
    'codigo_postal_envio' => '1000'
];

// Simular la creación de preferencia para ver la estructura
echo "📄 Estructura que se envía a MercadoPago:\n";
echo "{\n";
echo "  \"statement_descriptor\": \"PINCHE SUPPLIES\",\n";
echo "  \"external_reference\": \"" . $ejemplo_pedido['codigo_pedido'] . "\",\n";
echo "  \"metadata\": {\n";
echo "    \"alias\": \"" . MercadoPagoConfig::getAlias() . "\"\n";
echo "  }\n";
echo "}\n\n";

echo "🎯 CÓMO VERIFICAR QUE FUNCIONA EN PRODUCCIÓN:\n";
echo "============================================\n\n";

echo "1. 🔧 CONFIGURAR CREDENCIALES REALES:\n";
echo "   • Obtener tokens de producción de MercadoPago\n";
echo "   • Verificar que tu cuenta tenga el alias pinche.supplies.mp\n";
echo "   • Cambiar a modo producción en config/mercadopago.php\n\n";

echo "2. 💵 HACER PRUEBA CON DINERO REAL MÍNIMO:\n";
echo "   • Crear un producto de $1 (mínimo)\n";
echo "   • Hacer una compra real\n";
echo "   • Verificar en tu cuenta de MercadoPago que llegó\n\n";

echo "3. 📱 VERIFICAR EN TU CUENTA MP:\n";
echo "   • App MercadoPago > Actividad\n";
echo "   • Web: mercadopago.com.ar > Mi cuenta > Actividad\n";
echo "   • Buscar el pago con external_reference (código del pedido)\n\n";

echo "4. 🔔 WEBHOOK EN PRODUCCIÓN:\n";
echo "   • Configurar webhook real en MercadoPago Developers\n";
echo "   • URL: https://tudominio.com/webhooks/mercadopago.php\n";
echo "   • Verificar que actualice estados automáticamente\n\n";

echo "💡 ESTRATEGIA RECOMENDADA:\n";
echo "=========================\n\n";

echo "1. ✅ COMPLETAR PRUEBAS SANDBOX (verificar que todo funcione)\n";
echo "2. 🔧 CONFIGURAR PRODUCCIÓN (credenciales reales)\n";
echo "3. 💰 PRUEBA PEQUEÑA (compra de $1-10)\n";
echo "4. 📊 VERIFICAR RECEPCIÓN DEL DINERO\n";
echo "5. 🚀 ACTIVAR PARA CLIENTES REALES\n\n";

echo "🎯 MIENTRAS TANTO, EN SANDBOX PUEDES VERIFICAR:\n";
echo "===============================================\n";
echo "• ✅ Integración técnica completa\n";
echo "• ✅ Flujo de usuario sin errores\n";
echo "• ✅ Webhook funcionando\n";
echo "• ✅ Estados de pedido actualizándose\n";
echo "• ✅ Páginas de resultado mostrándose bien\n\n";

echo "🔍 COMANDO PARA VER CONFIGURACIÓN ACTUAL:\n";
echo "docker compose exec web php -r \"require 'config/mercadopago.php'; echo 'Alias: ' . MercadoPagoConfig::getAlias() . PHP_EOL; echo 'Sandbox: ' . (MercadoPagoConfig::isSandbox() ? 'SÍ' : 'NO') . PHP_EOL;\"\n\n";

echo "📞 ¿DUDAS SOBRE TU ALIAS?\n";
echo "========================\n";
echo "• Verificar en MercadoPago App > Cobrar > CVU/Alias\n";
echo "• El alias debe estar activo y vinculado a tu cuenta\n";
echo "• En producción, usar las credenciales de esa misma cuenta\n\n";
?>