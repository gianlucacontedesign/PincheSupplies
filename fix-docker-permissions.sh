#!/bin/bash

echo "🐳 DOCKER - Aplicando permisos extremos para Apache..."
echo "================================================="

# Crear estructura si no existe
mkdir -p uploads/productos

# Eliminar archivos existentes
rm -f uploads/productos/*.svg 2>/dev/null

# Crear nueva imagen con permisos más abiertos
cat > uploads/productos/test-permissive.svg << 'EOF'
<?xml version="1.0" encoding="UTF-8"?>
<svg width="300" height="200" xmlns="http://www.w3.org/2000/svg">
  <rect width="100%" height="100%" fill="#ffc107"/>
  <circle cx="150" cy="100" r="50" fill="#212529"/>
  <text x="150" y="105" font-family="Arial" font-size="14" fill="white" text-anchor="middle">PERMISIVO</text>
  <text x="150" y="125" font-family="Arial" font-size="12" fill="white" text-anchor="middle">DOCKER FIX</text>
  <text x="150" y="175" font-family="Arial" font-size="10" fill="#666" text-anchor="middle">Con permisos 644</text>
</svg>
EOF

# Aplicar permisos específicos
chmod 644 uploads/productos/test-permissive.svg
chmod 755 uploads/productos/
chmod 755 uploads/

# .htaccess ultra-permisivo
cat > uploads/.htaccess << 'EOF'
Options +Indexes +FollowSymLinks
AllowOverride None
Order allow,deny
Allow from all
Satisfy Any

<FilesMatch ".*">
    Order allow,deny
    Allow from all
    Satisfy Any
</FilesMatch>
EOF

chmod 644 uploads/.htaccess

echo "✅ Permisos aplicados:"
echo "   - uploads/: 755"
echo "   - uploads/productos/: 755" 
echo "   - uploads/.htaccess: 644"
echo "   - test-permissive.svg: 644"

echo ""
echo "📁 Estructura creada:"
find uploads -type f -exec ls -la {} \;

echo ""
echo "🎯 Ahora prueba: http://localhost:8080/uploads/productos/test-permissive.svg"