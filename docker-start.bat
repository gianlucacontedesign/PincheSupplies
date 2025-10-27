@echo off
REM Script para inicializar Pinche Supplies con Docker en Windows

echo 🐳 Iniciando Pinche Supplies con Docker...

REM Verificar si Docker está instalado
docker --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Docker no está instalado. Por favor instala Docker Desktop.
    pause
    exit /b 1
)

docker-compose --version >nul 2>&1
if %errorlevel% neq 0 (
    echo ❌ Docker Compose no está instalado.
    pause
    exit /b 1
)

echo ✅ Docker detectado correctamente

REM Construir e iniciar contenedores
echo 🏗️ Construyendo contenedores...
docker-compose build

echo 🚀 Iniciando servicios...
docker-compose up -d

echo ⏳ Esperando que los servicios estén listos...
timeout /t 10 /nobreak >nul

echo.
echo 🎉 ¡Pinche Supplies está listo!
echo.
echo 📱 Accesos:
echo    🌐 Sitio web:     http://localhost:8080
echo    🛠️ Admin panel:   http://localhost:8080/admin
echo    📊 phpMyAdmin:   http://localhost:8081
echo.
echo 🔑 Credenciales:
echo    Admin: admin / pinche123
echo    Base de datos: root / pinche123
echo.
echo 📋 Comandos útiles:
echo    docker-compose logs web    - Ver logs del sitio
echo    docker-compose logs db     - Ver logs de la base de datos
echo    docker-compose stop        - Detener servicios
echo    docker-compose down        - Detener y eliminar contenedores
echo.
pause