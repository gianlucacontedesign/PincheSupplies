<?php
// Test de conexión para Docker
echo "<h2>🐳 Test de Pinche Supplies en Docker</h2>";

// Test 1: PHP
echo "<h3>1. PHP</h3>";
echo "Versión PHP: " . phpversion() . "<br>";
echo "Extensiones instaladas:<br>";
$extensions = ['pdo', 'pdo_mysql', 'mysqli', 'gd', 'zip'];
foreach ($extensions as $ext) {
    echo "- $ext: " . (extension_loaded($ext) ? '✅' : '❌') . "<br>";
}

// Test 2: Variables de entorno
echo "<h3>2. Variables de entorno</h3>";
$env_vars = ['DB_HOST', 'DB_NAME', 'DB_USER', 'DB_PASSWORD'];
foreach ($env_vars as $var) {
    $value = $_ENV[$var] ?? 'No definida';
    echo "$var: $value<br>";
}

// Test 3: Base de datos
echo "<h3>3. Conexión a base de datos</h3>";
try {
    require_once 'config/database.php';
    $database = new Database();
    $conn = $database->getConnection();
    
    if ($conn) {
        echo "✅ Conexión exitosa a MySQL<br>";
        
        // Verificar tablas
        $stmt = $conn->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "Tablas encontradas: " . count($tables) . "<br>";
        foreach ($tables as $table) {
            echo "- $table<br>";
        }
        
        // Contar productos
        if (in_array('products', $tables)) {
            $stmt = $conn->query("SELECT COUNT(*) FROM products");
            $count = $stmt->fetchColumn();
            echo "Productos en base de datos: $count<br>";
        }
        
    } else {
        echo "❌ Error en conexión a base de datos<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// Test 4: Archivos importantes
echo "<h3>4. Archivos del proyecto</h3>";
$files = [
    'index.php',
    'productos.php', 
    'carrito.php',
    'admin/index.php',
    'config/database.php',
    'database/schema.sql'
];

foreach ($files as $file) {
    echo "$file: " . (file_exists($file) ? '✅' : '❌') . "<br>";
}

// Test 5: Permisos de escritura
echo "<h3>5. Permisos</h3>";
$writable_dirs = ['images/', 'admin/'];
foreach ($writable_dirs as $dir) {
    if (is_dir($dir)) {
        echo "$dir: " . (is_writable($dir) ? '✅ Escribible' : '❌ No escribible') . "<br>";
    } else {
        echo "$dir: ❌ No existe<br>";
    }
}

echo "<h3>🎉 Si ves ✅ en todo, ¡Docker funciona perfectamente!</h3>";

echo "<br><a href='index.php' style='background: #dc2626; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Ir al sitio web</a>";
echo " <a href='admin/' style='background: #1a1a1a; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-left: 10px;'>Panel Admin</a>";
?>