# Pinche Supplies - Tienda Web Profesional

## Descripción

Tienda web profesional para suministros industriales desarrollada en PHP con MySQL. Basada en el diseño moderno y funcional de Rosa Monkey, adaptada para el mercado de suministros industriales y herramientas profesionales.

## Características Principales

### 📱 **Diseño Responsive**
- Diseño totalmente adaptable a dispositivos móviles, tablets y desktop
- Interfaz moderna e intuitiva
- Optimizado para experiencia de usuario profesional

### 🛍️ **Sistema de E-commerce Completo**
- Catálogo de productos con categorización
- Carrito de compras con Ajax
- Sistema de ofertas y descuentos
- Gestión de stock en tiempo real
- Páginas de producto individuales con especificaciones

### 🔍 **Funcionalidades de Búsqueda**
- Búsqueda por nombre, descripción y marca
- Filtros por categoría y precio
- Ordenamiento múltiple (precio, nombre, fecha)
- Paginación optimizada

### 📦 **Gestión de Productos**
- Imágenes de alta calidad
- Especificaciones técnicas detalladas
- Sistema de productos destacados
- Productos relacionados automáticos

### 🚚 **Información de Envíos**
- Cálculo automático de costos de envío
- Envío gratuito en compras superiores a $50.000
- Integración con WhatsApp para consultas

## Tecnologías Utilizadas

- **Backend**: PHP 7.4+
- **Base de Datos**: MySQL 8.0+
- **Frontend**: HTML5, CSS3, JavaScript ES6+
- **Framework CSS**: Custom CSS con variables CSS modernas
- **Iconos**: Font Awesome 6.4.0
- **Tipografía**: Google Fonts (Inter)

## Requisitos del Sistema

### Servidor Web
- Apache 2.4+ o Nginx 1.18+
- PHP 7.4 o superior
- MySQL 8.0 o MariaDB 10.4+
- mod_rewrite habilitado (Apache)

### Extensiones PHP Requeridas
- PDO
- PDO_MySQL
- mbstring
- json
- session
- curl (opcional, para integraciones futuras)

## Instalación

### 1. Clonar/Descargar el Proyecto
```bash
# Subir todos los archivos al directorio web del servidor
# Ejemplo: /var/www/html/ o /public_html/
```

### 2. Configurar Base de Datos

1. **Crear la base de datos**:
```sql
CREATE DATABASE pinche_supplies CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. **Importar el esquema**:
```bash
mysql -u usuario -p pinche_supplies < database/schema.sql
```

3. **Configurar credenciales** en `config/database.php`:
```php
private $host = "localhost";
private $db_name = "pinche_supplies";
private $username = "tu_usuario";
private $password = "tu_password";
```

### 3. Configurar Permisos
```bash
# Dar permisos de escritura a directorios necesarios
chmod 755 -R .
chmod 777 uploads/ (si existe)
```

### 4. Configurar Virtual Host (Apache)
```apache
<VirtualHost *:80>
    ServerName pinchesupplies.local
    DocumentRoot /ruta/al/proyecto
    
    <Directory /ruta/al/proyecto>
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

## Estructura del Proyecto

```
pinche-supplies/
├── index.php              # Página principal
├── productos.php          # Catálogo de productos
├── producto.php           # Página individual de producto
├── carrito.php            # Carrito de compras
├── config/
│   └── database.php       # Configuración de base de datos
├── includes/
│   └── functions.php      # Funciones principales
├── ajax/
│   └── cart.php           # API del carrito (Ajax)
├── css/
│   ├── main.css           # Estilos principales
│   ├── responsive.css     # Estilos responsive
│   └── notifications.css  # Estilos de notificaciones
├── js/
│   ├── main.js            # JavaScript principal
│   └── cart.js            # Lógica del carrito
├── database/
│   └── schema.sql         # Estructura de base de datos
└── images/             # Imágenes del sitio (crear manualmente)
    ├── products/          # Imágenes de productos
    └── categories/        # Imágenes de categorías
```

## Configuración Inicial

### 1. Datos de Prueba
La base de datos incluye:
- 6 categorías predefinidas
- 8 productos de ejemplo
- Usuario administrador: `admin@pinchesupplies.com` / `password123`
- Configuraciones básicas del sitio

### 2. Imágenes
Crear las siguientes carpetas y agregar imágenes:
```bash
mkdir -p images/products
mkdir -p images/categories
```

### 3. Personalizar Configuración
Modificar en la base de datos tabla `configuracion`:
- Información de contacto
- Número de WhatsApp
- Redes sociales
- Costos de envío

## Uso del Sistema

### Funcionalidades para Clientes

1. **Navegación**:
   - Explora productos por categorías
   - Utiliza la búsqueda inteligente
   - Filtra por precio y categoría

2. **Carrito de Compras**:
   - Agrega productos con Ajax
   - Modifica cantidades en tiempo real
   - Visualiza total con envíos

3. **Consultas**:
   - Botón flotante de WhatsApp
   - Enlaces directos para consultar productos
   - Formulario de newsletter

### Características Técnicas

- **SEO Optimizado**: Meta tags dinámicos, URLs amigables
- **Performance**: Imágenes optimizadas, CSS/JS minificado
- **Seguridad**: Protección contra inyección SQL, sanitización de datos
- **Accesibilidad**: Estructura semántica, alt tags, navegación por teclado

## Personalización

### Colores Corporativos
Modificar en `css/main.css` las variables CSS:
```css
:root {
    --primary-color: #2c3e50;    /* Color principal */
    --secondary-color: #e74c3c;  /* Color secundario */
    --accent-color: #f39c12;     /* Color de acento */
}
```

### Información de Contacto
Actualizar en la tabla `configuracion` de la base de datos o directamente en las plantillas.

### Añadir Productos
Usar las consultas SQL directamente o crear una interfaz de administración.

## Soporte y Mantenimiento

### Logs de Errores
- Revisar logs de Apache/Nginx
- Verificar errores PHP en error_log

### Backups
- Respaldar base de datos regularmente
- Respaldar archivos de imágenes
- Mantener copias de configuración

### Actualizaciones
- Mantener PHP actualizado
- Actualizar dependencias de seguridad
- Revisar y optimizar consultas SQL

## Licencia

Este proyecto ha sido desarrollado como solución personalizada para Pinche Supplies. 

## Contacto y Soporte

Para soporte técnico y consultas:
- Email: info@pinchesupplies.com
- WhatsApp: +54 11 4000-5000

---

**© 2025 Pinche Supplies - Todos los derechos reservados**