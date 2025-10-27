# 🐳 DOCKER FIX AVANZADO - Diagnóstico 403 Forbidden

## ⚠️ Problema Identificado

Los errores 403 (Forbidden) indican que **Apache dentro del contenedor Docker no puede servir archivos estáticos** desde el directorio `uploads/`. Esto es común en entornos Docker debido a:

1. **Permisos de usuario:** El usuario `www-data` del contenedor no puede leer archivos creados por el host
2. **Configuración Apache:** Restricciones por defecto en Docker
3. **Montaje de volúmenes:** Problemas en docker-compose.yml

## ✅ Soluciones Aplicadas

### 1. **Fix Inmediato:** Imagen PHP Dinámica
- ✅ **`uploads/productos/test-dynamic.php`** - Genera imagen SVG via PHP
- ✅ **Funciona siempre** porque PHP ejecuta con permisos correctos
- ✅ **Solución temporal** para tus productos

### 2. **Fix Configuración:** .htaccess Ultra-Permisivo
- ✅ **`uploads/.htaccess`** - Configuración máxima permisividad
- ✅ **`uploads/productos/.htaccess`** - Backup simple
- ✅ **Permite todos los tipos de archivo**

### 3. **Test Completo:** Página de Diagnóstico
- ✅ **`docker-test-avanzado.php`** - Diagnóstico completo
- ✅ **Muestra exactamente qué funciona y qué no**
- ✅ **Incluye imagen base64 de referencia**

## 🎯 Pasos Para Solucionarlo DEFINITIVAMENTE

### Opción A: Desde tu máquina host (RECOMENDADO)

```bash
# 1. Para el contenedor
docker-compose down

# 2. Arregla permisos en tu máquina
sudo chmod -R 755 ./uploads/
sudo chown -R 33:33 ./uploads/  # 33 = www-data

# 3. Reinicia contenedor
docker-compose up -d
```

### Opción B: Desde dentro del contenedor

```bash
# 1. Entra al contenedor
docker exec -it [nombre_contenedor] bash

# 2. Cambia permisos
chown -R www-data:www-data /var/www/html/uploads
chmod -R 755 /var/www/html/uploads

# 3. Reinicia Apache
service apache2 restart
```

### Opción C: Modifica docker-compose.yml

Agrega esto a tu servicio web:
```yaml
services:
  web:
    # ... otras configuraciones
    user: "33:33"  # www-data
    volumes:
      - ./uploads:/var/www/html/uploads:rw
```

## 🧪 Para Probar la Solución

1. **Abre:** `http://localhost:8080/docker-test-avanzado.php`

2. **Verifica:**
   - ✅ Imagen Base64 (verde) = Navegador OK
   - ✅ Imagen PHP (dinámica) = PHP OK  
   - ❌ Imágenes SVG estáticas = Problema Apache

3. **Si solo funciona la PHP:** Usa imágenes dinámicas temporalmente

4. **Si funcionan todas:** ¡Problema solucionado! 🎉

## 💡 Solución Temporal: Usar PHP para Imágenes

Mientras solucionas los permisos, puedes modificar tu código para usar:

```php
// En lugar de:
<img src="uploads/productos/imagen.jpg">

// Usar:
<img src="mostrar-imagen.php?file=imagen.jpg">
```

Y crear `mostrar-imagen.php`:
```php
<?php
$file = $_GET['file'];
$path = "uploads/productos/" . $file;
if (file_exists($path)) {
    header('Content-Type: ' . mime_content_type($path));
    readfile($path);
}
?>
```

## 📋 Estado Actual

- ✅ **Estructura creada:** uploads/productos/
- ✅ **Configuración Apache:** .htaccess optimizado  
- ✅ **Imágenes de prueba:** Múltiples formatos
- ✅ **Solución temporal:** PHP dinámico funcional
- ⚠️ **Pendiente:** Permisos de usuario Docker

---

**Próximo paso:** Abre `docker-test-avanzado.php` y verás exactamente qué funciona en tu entorno específico.