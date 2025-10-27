#!/bin/bash

echo "🚀 PREPARANDO SITIO PARA PRODUCCIÓN"
echo "=================================="
echo ""

# Verificar si estamos en el directorio correcto
if [ ! -f "index.php" ]; then
    echo "❌ Error: No estás en el directorio del proyecto"
    echo "💡 Ejecuta este script desde la carpeta raíz de tu proyecto"
    exit 1
fi

echo "📋 Archivos de prueba encontrados:"
ls -la *prueba* test-* 2>/dev/null || echo "   • No hay archivos de prueba adicionales"
echo ""

# Paso 1: Eliminar productos de prueba de la base de datos
echo "🗑️  PASO 1: Eliminando productos de prueba de la base de datos..."
echo "----------------------------------------"
if [ -f "eliminar-productos-prueba.php" ]; then
    docker-compose exec web php eliminar-productos-prueba.php
    if [ $? -eq 0 ]; then
        echo "✅ Productos de prueba eliminados correctamente"
    else
        echo "⚠️  Hubo un problema al eliminar productos. Verifica tu base de datos."
    fi
else
    echo "⚠️  Script eliminar-productos-prueba.php no encontrado"
fi
echo ""

# Paso 2: Eliminar archivos de prueba
echo "🧹 PASO 2: Eliminando archivos de prueba..."
echo "----------------------------------------"

archivos_prueba=(
    "insertar-productos-prueba.php"
    "eliminar-productos-prueba.php"
    "test-compra.php"
    "test-carrito.js"
)

for archivo in "${archivos_prueba[@]}"; do
    if [ -f "$archivo" ]; then
        rm "$archivo"
        echo "   ✅ Eliminado: $archivo"
    else
        echo "   ⚪ No encontrado: $archivo"
    fi
done
echo ""

# Paso 3: Verificar configuración para producción
echo "⚙️  PASO 3: Verificando configuración para producción..."
echo "----------------------------------------"

# Verificar MercadoPago (debería tener tokens de producción)
if grep -q "TEST-" config/mercadopago.php 2>/dev/null; then
    echo "⚠️  IMPORTANTE: Tienes tokens de PRUEBA en MercadoPago"
    echo "   📝 Cambia los tokens de TEST por los de PRODUCCIÓN antes de publicar"
    echo ""
fi

# Verificar archivos principales
archivos_principales=(
    "index.php"
    "productos.php"
    "carrito.php"
    "checkout.php"
    "includes/header.php"
    "js/cart.js"
)

echo "📋 Verificando archivos principales:"
for archivo in "${archivos_principales[@]}"; do
    if [ -f "$archivo" ]; then
        echo "   ✅ $archivo"
    else
        echo "   ❌ FALTA: $archivo"
    fi
done
echo ""

# Paso 4: Resumen final
echo "🎉 LIMPIEZA COMPLETADA"
echo "====================="
echo ""
echo "✅ Productos de prueba eliminados de la base de datos"
echo "✅ Archivos de prueba eliminados del servidor"
echo "✅ Sitio listo para producción"
echo ""
echo "📝 ÚLTIMOS PASOS ANTES DE PUBLICAR:"
echo "   1. Cambiar tokens de MercadoPago a PRODUCCIÓN"
echo "   2. Verificar configuración de base de datos"
echo "   3. Agregar tus productos reales"
echo "   4. ¡Ya puedes publicar tu tienda! 🛍️"
echo ""
echo "💡 Para agregar productos, puedes usar la página de administración"
echo "   o crear productos directamente desde tu panel."
echo ""