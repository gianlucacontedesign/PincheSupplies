#!/bin/bash

# Script para inicializar Pinche Supplies con Docker
echo "🐳 Iniciando Pinche Supplies con Docker..."

# Verificar si Docker está instalado
if ! command -v docker &> /dev/null; then
    echo "❌ Docker no está instalado. Por favor instala Docker Desktop."
    exit 1
fi

if ! command -v docker-compose &> /dev/null; then
    echo "❌ Docker Compose no está instalado."
    exit 1
fi

echo "✅ Docker detectado correctamente"

# Construir e iniciar contenedores
echo "🏗️  Construyendo contenedores..."
docker-compose build

echo "🚀 Iniciando servicios..."
docker-compose up -d

echo "⏳ Esperando que los servicios estén listos..."
sleep 10

echo ""
echo "🎉 ¡Pinche Supplies está listo!"
echo ""
echo "📱 Accesos:"
echo "   🌐 Sitio web:     http://localhost:8080"
echo "   🛠️  Admin panel:   http://localhost:8080/admin"
echo "   📊 phpMyAdmin:   http://localhost:8081"
echo ""
echo "🔑 Credenciales:"
echo "   Admin: admin / pinche123"
echo "   Base de datos: root / pinche123"
echo ""
echo "📋 Comandos útiles:"
echo "   docker-compose logs web    # Ver logs del sitio"
echo "   docker-compose logs db     # Ver logs de la base de datos"
echo "   docker-compose stop        # Detener servicios"
echo "   docker-compose down        # Detener y eliminar contenedores"
echo ""