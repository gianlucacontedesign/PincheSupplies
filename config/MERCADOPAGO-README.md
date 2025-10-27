# 💳 Configuración MercadoPago - Pinche Supplies

## 🎯 Objetivo
Configurar los pagos para que lleguen al alias **pinche.supplies.mp**

## 📋 Estado Actual
- ✅ Integración implementada
- ✅ Webhook configurado
- ✅ Páginas de resultado creadas
- ⚠️ **Pendiente**: Activar modo producción

## 🚀 Pasos para Activar Producción

### 1. Obtener Credenciales de MercadoPago

1. Ve a [MercadoPago Developers](https://www.mercadopago.com.ar/developers)
2. Crea o accede a tu aplicación
3. En la sección **"Credenciales"**, copia:
   - **Access Token de Producción** (empieza con `APP_USR-`)
   - **Public Key de Producción** (empieza con `APP_USR-`)

### 2. Configurar Credenciales

Edita el archivo `config/mercadopago.php`:

```php
// Reemplazar estos valores:
private static $access_token_prod = 'TU_ACCESS_TOKEN_REAL';
private static $public_key_prod = 'TU_PUBLIC_KEY_REAL';

// Cambiar a producción:
private static $sandbox_mode = false; // ← CAMBIAR A FALSE
```

### 3. Configurar Webhook

En MercadoPago Developers:
- Ve a tu aplicación > **Webhooks**
- Configura la URL: `https://tudominio.com/webhooks/mercadopago.php`
- Selecciona eventos: **Pagos**

### 4. Verificar Alias

Asegúrate de que:
- El alias `pinche.supplies.mp` esté activo en tu cuenta
- La cuenta que generó las credenciales tenga acceso al alias

## 🧪 Comandos de Prueba

```bash
# Probar configuración actual
docker compose exec web php configurar-mercadopago-produccion.php

# Verificar estructura de base de datos
docker compose exec web php verificar-tablas-checkout.php

# Arreglar estructura si es necesario
docker compose exec web php corregir-estructura-checkout.php
```

## 📁 Archivos Involucrados

### Configuración
- `config/mercadopago.php` - Configuración principal
- `api/checkout.php` - Procesamiento de pagos

### Páginas de Resultado
- `pago-exitoso.php` - Pago confirmado
- `pago-fallido.php` - Pago rechazado
- `pago-pendiente.php` - Pago en proceso

### Webhooks
- `webhooks/mercadopago.php` - Notificaciones automáticas

## 🔄 Flujo de Pago

1. **Usuario completa checkout** → `checkout.php`
2. **Sistema crea pedido** → `api/checkout.php`
3. **Si es MercadoPago** → Redirige a MP
4. **Usuario paga** → MercadoPago procesa
5. **Webhook notifica** → `webhooks/mercadopago.php`
6. **Estado se actualiza** → Base de datos
7. **Usuario regresa** → Página de resultado

## ⚙️ Configuraciones Importantes

### Métodos de Pago Habilitados
- ✅ Tarjetas de débito
- ✅ Transferencias bancarias (Mercado Pago)
- ❌ Tarjetas de crédito (deshabilitadas por ahora)

### URLs de Retorno
- **Éxito**: `pago-exitoso.php?pedido=CODIGO`
- **Error**: `pago-fallido.php?pedido=CODIGO`
- **Pendiente**: `pago-pendiente.php?pedido=CODIGO`

### Alias Configurado
- **Alias**: `pinche.supplies.mp`
- **Descripción**: Aparece como "PINCHE SUPPLIES" en resúmenes

## 🛡️ Seguridad

### Datos Sensibles
- ❌ **NUNCA** commitear tokens reales al repositorio
- ✅ Usar variables de entorno en producción
- ✅ Verificar que webhooks usen HTTPS

### Validaciones
- ✅ Verificación de firma en webhooks
- ✅ Validación de montos
- ✅ Verificación de estados

## 📊 Monitoreo

### Logs a Revisar
```bash
# Logs de webhooks
tail -f /var/log/apache2/error.log | grep "MercadoPago Webhook"

# Estado de pedidos
docker compose exec db mysql -u root -p pinche_supplies -e "SELECT codigo_pedido, estado, total, fecha_creacion FROM pedidos ORDER BY fecha_creacion DESC LIMIT 10;"
```

### Verificar Pagos
```sql
-- Ver últimos pedidos
SELECT codigo_pedido, estado, metodo_pago, total, fecha_creacion 
FROM pedidos 
ORDER BY fecha_creacion DESC 
LIMIT 10;

-- Ver transacciones de MercadoPago (si existe la tabla)
SELECT payment_id, status, amount, date_approved 
FROM transacciones_mp 
ORDER BY date_created DESC 
LIMIT 10;
```

## 🔧 Troubleshooting

### Problemas Comunes

1. **Error 400 en checkout**
   ```bash
   docker compose exec web php diagnostico-estructura.php
   ```

2. **Webhook no funciona**
   - Verificar URL en MercadoPago Developers
   - Revisar logs de Apache
   - Confirmar que use HTTPS

3. **Pagos no llegan al alias**
   - Verificar credenciales de producción
   - Confirmar que alias esté activo
   - Revisar configuración de aplicación en MP

### Estados de Pedido
- `pendiente` - Recién creado o pago en proceso
- `confirmado` - Pago aprobado
- `enviado` - En camino al cliente
- `entregado` - Completado
- `cancelado` - Cancelado o pago rechazado

## ✅ Checklist de Producción

- [ ] Credenciales de producción configuradas
- [ ] `sandbox_mode = false`
- [ ] Webhook configurado en MercadoPago
- [ ] Alias `pinche.supplies.mp` activo
- [ ] Prueba de pago real exitosa
- [ ] Webhook responde correctamente
- [ ] Estados de pedido se actualizan
- [ ] URLs de retorno funcionan

## 📞 Soporte

Si necesitas ayuda:
1. Revisar logs de error
2. Verificar configuración con el script de prueba
3. Contactar soporte de MercadoPago si el problema es de su lado

---

**¡Una vez configurado, todos los pagos llegarán automáticamente al alias pinche.supplies.mp!** 🎉