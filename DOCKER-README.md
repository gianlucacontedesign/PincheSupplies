# 🐳 Guía de Instalación Docker - Pinche Supplies

## 📋 Pre-requisitos

### 1. Instalar Docker Desktop

**Windows/Mac:**
- Descarga Docker Desktop desde: https://www.docker.com/products/docker-desktop
- Ejecuta el instalador y sigue las instrucciones
- Reinicia tu computadora cuando se requiera
- Abre Docker Desktop y acepta los términos de uso

**Linux (Ubuntu/Debian):**
```bash
# Instalar Docker
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh

# Instalar Docker Compose
sudo apt-get update
sudo apt-get install docker-compose-plugin

# Agregar usuario al grupo docker
sudo usermod -aG docker $USER
# Cerrar sesión y volver a iniciar
```

### 2. Verificar instalación
```bash
docker --version
docker-compose --version
```

## 🚀 Instalación del proyecto

### Opción 1: Script automático

**Windows:**
```cmd
# Doble clic en docker-start.bat
# O desde cmd:
docker-start.bat
```

**Mac/Linux:**
```bash
# Dar permisos de ejecución
chmod +x docker-start.sh

# Ejecutar
./docker-start.sh
```

### Opción 2: Manual

```bash
# 1. Construir los contenedores
docker-compose build

# 2. Iniciar los servicios
docker-compose up -d

# 3. Ver el estado
docker-compose ps
```

## 🌐 Acceder al proyecto

| Servicio | URL | Credenciales |
|----------|-----|-------------|
| **Sitio web** | http://localhost:8080 | - |
| **Admin panel** | http://localhost:8080/admin | admin / pinche123 |
| **phpMyAdmin** | http://localhost:8081 | root / pinche123 |

## 📊 Comandos útiles

### Gestión de contenedores
```bash
# Ver estado de servicios
docker-compose ps

# Ver logs en tiempo real
docker-compose logs -f web
docker-compose logs -f db

# Detener servicios
docker-compose stop

# Iniciar servicios detenidos
docker-compose start

# Detener y eliminar contenedores
docker-compose down

# Reconstruir e iniciar
docker-compose up --build -d
```

### Acceso a contenedores
```bash
# Conectar al contenedor web (PHP)
docker-compose exec web bash

# Conectar a MySQL
docker-compose exec db mysql -u root -p

# Ejecutar comandos PHP
docker-compose exec web php -v
```

### Base de datos
```bash
# Backup de base de datos
docker-compose exec db mysqldump -u root -ppinche123 pinche_supplies > backup.sql

# Restaurar base de datos
docker-compose exec -T db mysql -u root -ppinche123 pinche_supplies < backup.sql

# Resetear base de datos
docker-compose exec db mysql -u root -ppinche123 -e "DROP DATABASE pinche_supplies; CREATE DATABASE pinche_supplies;"
docker-compose exec -T db mysql -u root -ppinche123 pinche_supplies < database/schema.sql
```

## 🔧 Configuración avanzada

### Cambiar puertos (si hay conflictos)
Edita `docker-compose.yml`:
```yaml
services:
  web:
    ports:
      - "8080:80"  # Cambiar 8080 por otro puerto
  
  phpmyadmin:
    ports:
      - "8081:80"  # Cambiar 8081 por otro puerto
```

### Variables de entorno
Crea un archivo `.env`:
```env
DB_HOST=db
DB_NAME=pinche_supplies
DB_USER=root
DB_PASSWORD=tu_password_seguro
MYSQL_ROOT_PASSWORD=tu_password_seguro
```

## 🛠️ Solución de problemas

### Error: puerto en uso
```bash
# Ver qué procesos usan los puertos
netstat -tulpn | grep :8080

# Cambiar puerto en docker-compose.yml
# O detener el proceso que usa el puerto
```

### Error: permisos de archivos
```bash
# Arreglar permisos (Linux/Mac)
sudo chown -R $USER:$USER .
chmod -R 755 .
```

### Limpiar Docker (si hay problemas)
```bash
# Eliminar contenedores, redes, volúmenes no usados
docker system prune -a

# Eliminar solo este proyecto
docker-compose down --volumes --remove-orphans
```

### Logs de errores
```bash
# Ver logs detallados
docker-compose logs web
docker-compose logs db

# Seguir logs en tiempo real
docker-compose logs -f
```

## 📁 Estructura del proyecto con Docker

```
pinche-supplies/
├── 📄 docker-compose.yml     # Configuración principal
├── 📄 Dockerfile             # Imagen PHP personalizada
├── 📄 apache-config.conf     # Configuración Apache
├── 🟢 docker-start.sh        # Script inicio (Linux/Mac)
├── 🔵 docker-start.bat       # Script inicio (Windows)
├── 📁 config/
│   └── database.php          # Configuración DB (actualizada para Docker)
├── 📁 admin/                 # Panel de administración
├── 📁 database/
│   └── schema.sql            # Esquema inicial de BD
└── 📁 assets/                # CSS, JS, imágenes
```

## 🎯 Ventajas de usar Docker

✅ **Sin conflictos de puertos** con otros programas
✅ **Entorno aislado** y limpio
✅ **Funciona igual** en Windows, Mac y Linux
✅ **Fácil compartir** con otros desarrolladores
✅ **Rollback rápido** si algo falla
✅ **Múltiples proyectos** sin interferencias

## 🔄 Migración desde XAMPP

1. **Backup de base de datos** desde phpMyAdmin de XAMPP
2. **Copiar archivos** del proyecto a esta carpeta
3. **Ejecutar** `docker-start.sh` o `docker-start.bat`
4. **Importar base de datos** en phpMyAdmin de Docker
5. **Listo!** Tu proyecto funciona en Docker

¡Ahora tienes un entorno de desarrollo profesional y portable! 🚀