# 🚀 INSTALACIÓN RÁPIDA DOCKER

## 1. Instalar Docker Desktop
- Windows/Mac: https://www.docker.com/products/docker-desktop
- Linux: `curl -fsSL https://get.docker.com -o get-docker.sh && sudo sh get-docker.sh`

## 2. Ejecutar proyecto

### Windows:
```cmd
docker-start.bat
```

### Mac/Linux:
```bash
chmod +x docker-start.sh
./docker-start.sh
```

### Manual:
```bash
docker-compose up -d
```

## 3. Accesos
- 🌐 **Sitio:** http://localhost:8080
- 🛠️ **Admin:** http://localhost:8080/admin (admin/pinche123)
- 📊 **phpMyAdmin:** http://localhost:8081 (root/pinche123)
- 🧪 **Test:** http://localhost:8080/docker-test.php

## 4. Comandos útiles
```bash
docker-compose ps          # Ver estado
docker-compose logs web    # Ver logs
docker-compose stop        # Detener
docker-compose down        # Eliminar contenedores
```

## 5. Migrar desde XAMPP
1. Exportar BD desde phpMyAdmin XAMPP
2. Copiar archivos del proyecto aquí
3. Ejecutar `docker-start.sh/.bat`
4. Importar BD en phpMyAdmin Docker (localhost:8081)

¡Listo! 🎉