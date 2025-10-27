<?php
// Archivo de configuración de ejemplo
// Copiar como config.php y ajustar valores

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_NAME', 'pinche_supplies');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Configuración del sitio
define('SITE_NAME', 'Pinche Supplies');
define('SITE_URL', 'http://localhost/pinche-supplies');
define('SITE_EMAIL', 'info@pinchesupplies.com');
define('SITE_PHONE', '+54 11 4000-5000');

// Configuración de envíos
define('FREE_SHIPPING_MIN', 50000); // Monto mínimo para envío gratis
define('STANDARD_SHIPPING_COST', 5000); // Costo de envío estándar

// Configuración de WhatsApp
define('WHATSAPP_NUMBER', '5411400050000');

// Configuración de correo (para futuras implementaciones)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'tu_email@gmail.com');
define('SMTP_PASS', 'tu_password');

// Configuración de archivos
define('UPLOAD_PATH', 'uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'webp']);

// Configuración de sesión
ini_set('session.cookie_lifetime', 86400); // 24 horas
ini_set('session.gc_maxlifetime', 86400);

// Configuración de zona horaria
date_default_timezone_set('America/Argentina/Buenos_Aires');

// Configuración de desarrollo/producción
define('DEVELOPMENT_MODE', true);

if (DEVELOPMENT_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Configuración de cache
define('CACHE_ENABLED', !DEVELOPMENT_MODE);
define('CACHE_DURATION', 3600); // 1 hora

// URLs de redes sociales
define('FACEBOOK_URL', '#');
define('INSTAGRAM_URL', '#');
define('TWITTER_URL', '#');

// Configuración de paginación
define('PRODUCTS_PER_PAGE', 12);
define('MAX_RELATED_PRODUCTS', 4);

// Configuración de imágenes
define('DEFAULT_PRODUCT_IMAGE', 'images/products/default.jpg');
define('DEFAULT_CATEGORY_IMAGE', 'images/categories/default.jpg');

// Configuración de moneda
define('CURRENCY_SYMBOL', '$');
define('CURRENCY_CODE', 'ARS');

// Configuración de IVA
define('TAX_RATE', 21); // 21% IVA
define('INCLUDE_TAX_IN_PRICES', true);

?>

<!-- 
INSTRUCCIONES DE USO:

1. Copiar este archivo como 'config.php' en el mismo directorio
2. Ajustar los valores según tu configuración
3. En producción, cambiar DEVELOPMENT_MODE a false
4. Configurar correctamente las credenciales de base de datos
5. Ajustar las URLs del sitio
6. Configurar el número de WhatsApp

EJEMPLO DE config.php:

<?php
// Configuración de producción
define('DB_HOST', 'localhost');
define('DB_NAME', 'pinche_supplies_prod');
define('DB_USER', 'usuario_db');
define('DB_PASS', 'password_seguro');

define('SITE_URL', 'https://www.pinchesupplies.com');
define('DEVELOPMENT_MODE', false);

// ... resto de la configuración
?>
-->