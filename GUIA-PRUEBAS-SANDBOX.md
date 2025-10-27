# 🧪 GUÍA DE PRUEBAS SANDBOX - PINCHE SUPPLIES

## ✅ Estado: LISTO PARA PROBAR

El sistema está configurado en **modo sandbox** con tokens válidos de prueba.

## 🚀 Proceso de Prueba Paso a Paso

### 1. **🛒 Agregar Productos al Carrito**
```
📍 URL: http://localhost:8080/productos.php
🎯 Acción: Agregar algunos productos
✅ Verificar: Los productos aparecen en el carrito
```

### 2. **🛍️ Revisar el Carrito**
```
📍 URL: http://localhost:8080/carrito.php
🎯 Acción: Verificar productos y cantidades
✅ Verificar: Totales correctos, botón de checkout activo
```

### 3. **💳 Proceso de Checkout**
```
📍 URL: http://localhost:8080/checkout.php
🎯 Acción: Completar formulario de datos personales
📋 Datos sugeridos:
   • Nombre: Juan
   • Apellido: Pérez  
   • Email: test@example.com
   • Teléfono: 1123456789
   • Dirección: Calle Falsa 123
   • Ciudad: Buenos Aires
   • Provincia: Buenos Aires
🎯 Método de pago: Seleccionar "MercadoPago"
```

### 4. **🏦 Pago en MercadoPago Sandbox**
```
🎯 Te redirigirá automáticamente a MercadoPago
💳 Datos de tarjeta de prueba:
   • Número: 4170 0688 1010 8020
   • Vencimiento: 11/25  
   • CVV: 123
   • Nombre: APRO (para aprobar el pago)
   • Email: test_user_123456@testuser.com
```

### 5. **✅ Verificar Resultado**
```
🎯 Deberías ser redirigido a: pago-exitoso.php
✅ Verificar: Mensaje de confirmación con código de pedido
```

## 💡 Datos de Prueba Importantes

### Para **APROBAR** pagos:
- **Nombre**: `APRO`
- **Email**: `test_user_123456@testuser.com`

### Para **RECHAZAR** pagos (si quieres probar errores):
- **Nombre**: `CONT`  
- **Email**: `test_user_123456@testuser.com`

### Tarjetas de prueba válidas:
- **Visa**: `4170 0688 1010 8020`
- **Mastercard**: `5031 7557 3453 0604`
- **American Express**: `3711 803032 57522`

## 🔍 Comandos de Monitoreo

### Ver pedidos creados:
```bash
docker compose exec db mysql -u root -p pinche_supplies -e "SELECT codigo_pedido, estado, total, metodo_pago, fecha_creacion FROM pedidos ORDER BY fecha_creacion DESC LIMIT 5;"
```

### Ver carrito actual:
```bash
docker compose exec db mysql -u root -p pinche_supplies -e "SELECT * FROM carrito_items;"
```

### Ver logs en tiempo real:
```bash
docker compose logs -f web
```

## 🎯 URLs Importantes

- **🏠 Inicio**: http://localhost:8080/
- **🛒 Productos**: http://localhost:8080/productos.php
- **🛍️ Carrito**: http://localhost:8080/carrito.php
- **💳 Checkout**: http://localhost:8080/checkout.php
- **✅ Éxito**: http://localhost:8080/pago-exitoso.php
- **❌ Error**: http://localhost:8080/pago-fallido.php
- **⏳ Pendiente**: http://localhost:8080/pago-pendiente.php

## 🔧 Troubleshooting

### Si hay errores:
1. **Ejecutar verificación**: `docker compose exec web php test-sandbox.php`
2. **Verificar logs**: `docker compose logs web`
3. **Revisar consola** del navegador (F12)
4. **Verificar base de datos** con los comandos de monitoreo

### Errores comunes:
- **Tabla no existe**: Ejecutar `docker compose exec web php corregir-estructura-checkout.php`
- **Error 500**: Revisar logs de PHP
- **No redirige a MP**: Verificar que no haya errores de JavaScript

## ✨ Flujo Esperado

```
🛒 Agregar producto → 🛍️ Ver carrito → 💳 Checkout → 
🏦 MercadoPago → ✅ Pago exitoso → 🎉 Confirmación
```

## 🎉 ¡LISTO!

Ejecuta primero: `docker compose exec web php test-sandbox.php`

Luego ve a: **http://localhost:8080/productos.php** y comienza a probar.

---
**💡 Recuerda**: En sandbox el dinero NO es real, puedes probar todo sin riesgo.