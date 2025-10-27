<?php
/**
 * Script para configurar MercadoPago en modo producción para pinche.supplies.mp
 * 
 * PASOS PARA ACTIVAR MERCADOPAGO EN PRODUCCIÓN:
 * ==========================================
 * 
 * 1. OBTENER CREDENCIALES DE PRODUCCIÓN:
 *    - Ingresar a https://www.mercadopago.com.ar/developers
 *    - Ir a "Tus aplicaciones" > "Crear aplicación"
 *    - Completar los datos de la aplicación
 *    - En la sección "Credenciales", obtener:
 *      * Access Token de Producción
 *      * Public Key de Producción
 * 
 * 2. VERIFICAR ALIAS:
 *    - Asegurarse de que pinche.supplies.mp esté configurado en tu cuenta
 *    - El alias debe estar vinculado a la cuenta que generó las credenciales
 * 
 * 3. CONFIGURAR WEBHOOKS:
 *    - En MercadoPago Developers, configurar URL de webhook:
 *      https://tudominio.com/webhooks/mercadopago.php
 * 
 * 4. EJECUTAR ESTE SCRIPT PARA ACTIVAR PRODUCCIÓN
 */

require_once 'config/mercadopago.php';

echo "🚀 CONFIGURADOR DE MERCADOPAGO - PINCHE SUPPLIES\n";
echo "===============================================\n\n";

// Verificar modo actual
if (MercadoPagoConfig::isSandbox()) {
    echo "📋 Estado actual: SANDBOX (Pruebas)\n";
    echo "💰 Alias configurado: " . MercadoPagoConfig::getAlias() . "\n\n";
} else {
    echo "✅ Estado actual: PRODUCCIÓN\n";
    echo "💰 Alias configurado: " . MercadoPagoConfig::getAlias() . "\n\n";
}

echo "🔧 PASOS NECESARIOS PARA ACTIVAR PRODUCCIÓN:\n";
echo "============================================\n\n";

echo "1. 📝 OBTENER CREDENCIALES DE PRODUCCIÓN:\n";
echo "   • Ir a: https://www.mercadopago.com.ar/developers\n";
echo "   • Crear/acceder a tu aplicación\n";
echo "   • Copiar Access Token y Public Key de PRODUCCIÓN\n\n";

echo "2. ⚙️  EDITAR ARCHIVO DE CONFIGURACIÓN:\n";
echo "   • Abrir: config/mercadopago.php\n";
echo "   • Reemplazar PROD-ACCESS-TOKEN con tu token real\n";
echo "   • Reemplazar PROD-PUBLIC-KEY con tu key real\n";
echo "   • Cambiar \$sandbox_mode = false;\n\n";

echo "3. 🌐 CONFIGURAR WEBHOOK:\n";
echo "   • URL del webhook: https://tudominio.com/webhooks/mercadopago.php\n";
echo "   • Configurar en MercadoPago Developers > Tu App > Webhooks\n\n";

echo "4. ✅ VERIFICAR ALIAS:\n";
echo "   • Alias actual: pinche.supplies.mp\n";
echo "   • Debe estar activo en tu cuenta de MercadoPago\n\n";

// Función para probar la configuración
function testMercadoPagoConfig() {
    echo "🧪 PROBANDO CONFIGURACIÓN:\n";
    echo "==========================\n";
    
    $access_token = MercadoPagoConfig::getAccessToken();
    
    if (strpos($access_token, 'TEST-') === 0) {
        echo "⚠️  Usando token de SANDBOX\n";
    } elseif (strpos($access_token, 'PROD-') === 0) {
        echo "❌ Token de producción no configurado (aún es placeholder)\n";
        return false;
    } else {
        echo "✅ Token de producción configurado\n";
    }
    
    // Probar conexión a API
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
        return true;
    } else {
        echo "❌ Error conectando con MercadoPago (código: $http_code)\n";
        return false;
    }
}

// Probar configuración actual
testMercadoPagoConfig();

echo "\n📋 COMANDOS PARA ACTIVAR PRODUCCIÓN:\n";
echo "====================================\n\n";

echo "# 1. Editar configuración (después de obtener tus credenciales reales):\n";
echo "docker compose exec web nano config/mercadopago.php\n\n";

echo "# 2. Probar configuración:\n";
echo "docker compose exec web php configurar-mercadopago-produccion.php\n\n";

echo "# 3. Verificar que todo funcione:\n";
echo "# - Hacer una compra de prueba\n";
echo "# - Verificar que redirija a MercadoPago\n";
echo "# - Confirmar que el pago llega al alias pinche.supplies.mp\n\n";

echo "⚠️  IMPORTANTE:\n";
echo "===============\n";
echo "• Los tokens de producción son SECRETOS - no los compartas\n";
echo "• Prueba primero con una compra pequeña\n";
echo "• Verifica que los webhooks funcionen correctamente\n";
echo "• El alias pinche.supplies.mp debe estar configurado en tu cuenta\n\n";

echo "🎯 RESULTADO ESPERADO:\n";
echo "======================\n";
echo "✅ Pagos procesados en vivo\n";
echo "✅ Dinero llega a pinche.supplies.mp\n";
echo "✅ Estados de pedido se actualizan automáticamente\n";
echo "✅ Emails de confirmación enviados\n\n";

// Mostrar ejemplo de credenciales
echo "📝 EJEMPLO DE CONFIGURACIÓN EN config/mercadopago.php:\n";
echo "======================================================\n";
echo "private static \$access_token_prod = 'APP_USR-1234567890123456-010100-abcdef1234567890abcdef1234567890-123456789';\n";
echo "private static \$public_key_prod = 'APP_USR-12345678-abcd-1234-efgh-123456789012';\n";
echo "private static \$sandbox_mode = false; // ← CAMBIAR A FALSE PARA PRODUCCIÓN\n\n";
?>