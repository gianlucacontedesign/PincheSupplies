# 🔧 SOLUCIÓN PARA PROBLEMAS DE DOCKER

## Problema Detectado
El error "There is no active transaction" indica que Docker no está ejecutándose correctamente o la base de datos no está disponible.

## Pasos para Resolver

### 1. ✅ Verificar Docker Desktop
```bash
# En PowerShell como administrador:
docker --version
docker ps
```

### 2. 🚀 Iniciar Docker Desktop
- Abrir Docker Desktop desde el menú de inicio
- Esperar a que aparezca "Docker Desktop is running" en la bandeja del sistema
- El ícono de Docker debe estar verde

### 3. 🐳 Verificar contenedores
```bash
# Ver todos los contenedores
docker ps -a

# Si no están ejecutándose, iniciarlos:
docker-compose up -d
# O si tienes Docker individual:
docker start nombre_contenedor_mysql
```

### 4. 📋 Verificar conectividad de base de datos
```bash
# Probar conexión directa
docker exec -it nombre_contenedor_mysql mysql -u root -p
```

### 5. 🔄 Reiniciar todo (si sigue fallando)
```bash
# Detener todo
docker-compose down

# Reiniciar
docker-compose up -d

# Esperar 30 segundos para que MySQL esté listo
```

## 🎯 Ejecutar el Configurador

### Opción A: Desde navegador
1. Ir a: `http://localhost/admin-new/setup.php`

### Opción B: Desde línea de comandos
```bash
cd /ruta/a/tu/proyecto/admin-new
php setup.php
```

## 🔍 Verificar que todo funciona
Después de la configuración exitosa:
1. Acceder al panel: `http://localhost/admin-new/`
2. Login: `admin` / `password`
3. ¡Listo para usar!

## ⚠️ Si persisten los errores
- Revisar logs de Docker: `docker logs nombre_contenedor`
- Verificar puerto 3306: `docker port nombre_contenedor`
- Reiniciar Docker Desktop completamente