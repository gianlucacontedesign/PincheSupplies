#!/bin/bash

# 🐳 SOLUCIÓN DOCKER - Imágenes No Aparecen
# Script para corregir permisos y configuración de Docker

echo "🐳 INICIANDO SOLUCIÓN DOCKER PARA IMÁGENES..."
echo "================================================="

# 1. Crear directorios necesarios
echo "📁 1. Creando directorios necesarios..."
mkdir -p uploads/productos
mkdir -p admin/uploads
mkdir -p images/products

# 2. Establecer permisos correctos
echo "🔐 2. Configurando permisos..."
chmod -R 755 uploads/
chmod -R 755 admin/uploads/
chmod -R 755 images/

# 3. Cambiar propietario (si estamos en el contenedor)
if [ "$USER" = "root" ] || groups | grep -q "docker"; then
    echo "👤 3. Cambiando propietario a www-data..."
    chown -R www-data:www-data uploads/
    chown -R www-data:www-data admin/uploads/
    chown -R www-data:www-data images/
else
    echo "⚠️  3. Saltando cambio de propietario (no eres root/docker)"
fi

# 4. Crear archivo .htaccess para uploads
echo "📄 4. Creando .htaccess para uploads..."
cat > uploads/.htaccess << 'EOF'
# Permitir acceso a imágenes
<Files "*.jpg">
    Allow from all
</Files>
<Files "*.jpeg">
    Allow from all
</Files>
<Files "*.png">
    Allow from all
</Files>
<Files "*.gif">
    Allow from all
</Files>
<Files "*.webp">
    Allow from all
</Files>

# Denegar acceso a otros archivos
<Files "*">
    Order Deny,Allow
    Deny from all
</Files>
<FilesMatch "\.(jpg|jpeg|png|gif|webp)$">
    Order Allow,Deny
    Allow from all
</FilesMatch>
EOF

# 5. Crear archivo de configuración PHP
echo "⚙️ 5. Creando configuración PHP para uploads..."
cat > uploads/.user.ini << 'EOF'
; Configuración para uploads en Docker
upload_max_filesize = 10M
post_max_size = 10M
max_execution_time = 60
memory_limit = 256M
EOF

# 6. Crear imagen de prueba
echo "🖼️ 6. Creando imagen de prueba..."
cat > uploads/productos/test.html << 'EOF'
<!DOCTYPE html>
<html>
<head><title>Test Docker</title></head>
<body>
<h1>✅ Uploads funcionando en Docker</h1>
<p>Si ves este archivo, los uploads están configurados correctamente.</p>
<p>Fecha: <script>document.write(new Date())</script></p>
</body>
</html>
EOF

echo ""
echo "✅ CONFIGURACIÓN DOCKER COMPLETADA"
echo "=================================="
echo ""
echo "🔍 PRÓXIMOS PASOS:"
echo "1. Reinicia tu contenedor Docker:"
echo "   docker-compose down && docker-compose up -d"
echo ""
echo "2. Verifica en tu navegador:"
echo "   http://localhost:8080/docker-diagnostico.php"
echo ""
echo "3. Prueba subir una imagen:"
echo "   http://localhost:8080/admin/"
echo ""
echo "4. Si persiste el problema, ejecuta en tu contenedor:"
echo "   docker exec -it pinche-supplies-web bash"
echo "   ./fix-docker-images.sh"
echo ""
echo "🎯 ARCHIVOS IMPORTANTES:"
echo "- uploads/productos/     → Imágenes de productos"
echo "- uploads/.htaccess      → Configuración Apache"
echo "- uploads/.user.ini      → Configuración PHP"
echo ""