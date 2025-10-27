<?php
// Archivo de instalación automática
// Ejecutar una sola vez para configurar la tienda

ini_set('display_errors', 1);
error_reporting(E_ALL);

echo "<h1>Instalador de Pinche Supplies</h1>";
echo "<p>Este script configurará automáticamente tu tienda web.</p>";

// Verificar PHP
if (version_compare(PHP_VERSION, '7.4.0') < 0) {
    die('<p style="color: red;">Error: Se requiere PHP 7.4 o superior. Versión actual: ' . PHP_VERSION . '</p>');
}

echo "<p style='color: green;'>✓ PHP " . PHP_VERSION . " - OK</p>";

// Verificar extensiones
$required_extensions = ['pdo', 'pdo_mysql', 'mbstring', 'json', 'session'];
foreach ($required_extensions as $ext) {
    if (!extension_loaded($ext)) {
        die("<p style='color: red;'>Error: Extensión PHP requerida no encontrada: {$ext}</p>");
    }
    echo "<p style='color: green;'>✓ Extensión {$ext} - OK</p>";
}

// Verificar permisos de archivos
$writable_dirs = ['uploads', 'cache'];
foreach ($writable_dirs as $dir) {
    if (!file_exists($dir)) {
        mkdir($dir, 0755, true);
    }
    if (!is_writable($dir)) {
        echo "<p style='color: orange;'>Advertencia: Directorio {$dir} no es escribible</p>";
    } else {
        echo "<p style='color: green;'>✓ Directorio {$dir} - OK</p>";
    }
}

// Crear directorios de imágenes
$image_dirs = [
    'images',
    'images/products',
    'images/categories',
    'images/banners',
    'uploads',
    'uploads/products',
    'cache'
];

foreach ($image_dirs as $dir) {
    if (!file_exists($dir)) {
        if (mkdir($dir, 0755, true)) {
            echo "<p style='color: green;'>✓ Directorio {$dir} creado</p>";
        } else {
            echo "<p style='color: red;'>Error: No se pudo crear {$dir}</p>";
        }
    } else {
        echo "<p style='color: blue;'>• Directorio {$dir} ya existe</p>";
    }
}

// Formulario de configuración
if (!isset($_POST['install'])) {
?>
<form method="POST" style="max-width: 600px; margin: 20px 0;">
    <h2>Configuración de Base de Datos</h2>
    
    <p>
        <label>Host de Base de Datos:</label><br>
        <input type="text" name="db_host" value="localhost" required style="width: 100%; padding: 8px;">
    </p>
    
    <p>
        <label>Nombre de Base de Datos:</label><br>
        <input type="text" name="db_name" value="pinche_supplies" required style="width: 100%; padding: 8px;">
    </p>
    
    <p>
        <label>Usuario de Base de Datos:</label><br>
        <input type="text" name="db_user" value="root" required style="width: 100%; padding: 8px;">
    </p>
    
    <p>
        <label>Contraseña de Base de Datos:</label><br>
        <input type="password" name="db_pass" style="width: 100%; padding: 8px;">
    </p>
    
    <h2>Configuración del Sitio</h2>
    
    <p>
        <label>URL del Sitio:</label><br>
        <input type="url" name="site_url" value="<?php echo 'http' . (isset($_SERVER['HTTPS']) ? 's' : '') . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']); ?>" required style="width: 100%; padding: 8px;">
    </p>
    
    <p>
        <label>Email de Contacto:</label><br>
        <input type="email" name="site_email" value="info@pinchesupplies.com" required style="width: 100%; padding: 8px;">
    </p>
    
    <p>
        <label>Teléfono (con código de país):</label><br>
        <input type="text" name="site_phone" value="+54 11 4000-5000" required style="width: 100%; padding: 8px;">
    </p>
    
    <p>
        <label>Número de WhatsApp (solo números):</label><br>
        <input type="text" name="whatsapp" value="5411400050000" required style="width: 100%; padding: 8px;">
    </p>
    
    <h2>Usuario Administrador</h2>
    
    <p>
        <label>Email del Admin:</label><br>
        <input type="email" name="admin_email" value="admin@pinchesupplies.com" required style="width: 100%; padding: 8px;">
    </p>
    
    <p>
        <label>Contraseña del Admin:</label><br>
        <input type="password" name="admin_pass" value="admin123456" required style="width: 100%; padding: 8px;">
    </p>
    
    <p style="margin-top: 30px;">
        <button type="submit" name="install" style="background: #2c3e50; color: white; padding: 15px 30px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">
            🚀 Instalar Pinche Supplies
        </button>
    </p>
</form>

<div style="background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0;">
    <h3>Instrucciones:</h3>
    <ol>
        <li>Asegúrate de haber creado la base de datos MySQL</li>
        <li>Completa todos los campos del formulario</li>
        <li>Haz clic en "Instalar" para comenzar la configuración</li>
        <li>El sistema creará las tablas y datos de ejemplo automáticamente</li>
        <li>Una vez completado, elimina este archivo (install.php) por seguridad</li>
    </ol>
</div>

<?php
} else {
    // Procesar instalación
    $config = [
        'db_host' => $_POST['db_host'],
        'db_name' => $_POST['db_name'],
        'db_user' => $_POST['db_user'],
        'db_pass' => $_POST['db_pass'],
        'site_url' => rtrim($_POST['site_url'], '/'),
        'site_email' => $_POST['site_email'],
        'site_phone' => $_POST['site_phone'],
        'whatsapp' => $_POST['whatsapp'],
        'admin_email' => $_POST['admin_email'],
        'admin_pass' => password_hash($_POST['admin_pass'], PASSWORD_DEFAULT)
    ];
    
    try {
        // Conectar a la base de datos
        $pdo = new PDO(
            "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4",
            $config['db_user'],
            $config['db_pass'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        
        echo "<p style='color: green;'>✓ Conexión a la base de datos exitosa</p>";
        
        // Leer y ejecutar el schema SQL
        if (file_exists('database/schema.sql')) {
            $sql = file_get_contents('database/schema.sql');
            $pdo->exec($sql);
            echo "<p style='color: green;'>✓ Tablas de base de datos creadas</p>";
        }
        
        // Actualizar usuario administrador
        $stmt = $pdo->prepare("UPDATE usuarios SET email = ?, password = ? WHERE rol = 'admin'");
        $stmt->execute([$config['admin_email'], $config['admin_pass']]);
        echo "<p style='color: green;'>✓ Usuario administrador configurado</p>";
        
        // Actualizar configuraciones
        $configuraciones = [
            ['contacto_email', $config['site_email']],
            ['contacto_telefono', $config['site_phone']],
            ['whatsapp_numero', $config['whatsapp']],
            ['sitio_url', $config['site_url']]
        ];
        
        foreach ($configuraciones as $conf) {
            $stmt = $pdo->prepare("UPDATE configuracion SET valor = ? WHERE clave = ?");
            $stmt->execute([$conf[1], $conf[0]]);
        }
        
        echo "<p style='color: green;'>✓ Configuraciones actualizadas</p>";
        
        // Crear archivo de configuración
        $config_content = "<?php\n";
        $config_content .= "// Configuración generada automáticamente\n";
        $config_content .= "define('DB_HOST', '{$config['db_host']}');\n";
        $config_content .= "define('DB_NAME', '{$config['db_name']}');\n";
        $config_content .= "define('DB_USER', '{$config['db_user']}');\n";
        $config_content .= "define('DB_PASS', '{$config['db_pass']}');\n";
        $config_content .= "define('SITE_URL', '{$config['site_url']}');\n";
        $config_content .= "define('DEVELOPMENT_MODE', true);\n";
        $config_content .= "date_default_timezone_set('America/Argentina/Buenos_Aires');\n";
        $config_content .= "?>";
        
        if (file_put_contents('config/config.php', $config_content)) {
            echo "<p style='color: green;'>✓ Archivo de configuración creado</p>";
        }
        
        echo "<div style='background: #d5f4e6; border: 1px solid #27ae60; padding: 20px; border-radius: 8px; margin: 20px 0;'>";
        echo "<h2 style='color: #27ae60; margin-top: 0;'>✓ ¡Instalación Completada Exitosamente!</h2>";
        echo "<p><strong>Tu tienda Pinche Supplies está lista para usar.</strong></p>";
        echo "<ul>";
        echo "<li><strong>URL del sitio:</strong> <a href='{$config['site_url']}'>{$config['site_url']}</a></li>";
        echo "<li><strong>Panel de admin:</strong> <a href='{$config['site_url']}/admin/'>Acceder</a></li>";
        echo "<li><strong>Email admin:</strong> {$config['admin_email']}</li>";
        echo "<li><strong>Contraseña admin:</strong> {$_POST['admin_pass']}</li>";
        echo "</ul>";
        echo "<p style='color: #e74c3c; font-weight: bold;'>IMPORTANTE: Elimina este archivo (install.php) por seguridad.</p>";
        echo "<p><a href='{$config['site_url']}' style='background: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Ver tu tienda →</a></p>";
        echo "</div>";
        
    } catch (Exception $e) {
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }
}
?>