<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Panel Admin - Base de Datos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/main.css" rel="stylesheet">
    <style>
        .test-container { 
            max-width: 800px; 
            margin: 50px auto; 
            padding: 20px; 
        }
        .status-ok { color: #28a745; }
        .status-error { color: #dc3545; }
        .code-block {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 4px;
            padding: 15px;
            margin: 10px 0;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="test-container">
        <h1>🔧 Diagnóstico Panel Admin</h1>
        
        <?php
        try {
            // Probar conexión con la nueva configuración
            require_once 'includes/database.php';
            
            echo '<div class="alert alert-info">';
            echo '<h4>🔍 Probando conexión a base de datos...</h4>';
            
            $db = getDB();
            echo '<p class="status-ok">✅ Conexión exitosa a SQLite</p>';
            
            // Verificar tablas existentes
            echo '<h5>📋 Tablas disponibles:</h5>';
            $tables = $db->query("SELECT name FROM sqlite_master WHERE type='table' ORDER BY name")->fetchAll();
            
            if (empty($tables)) {
                echo '<p class="status-error">❌ No se encontraron tablas</p>';
            } else {
                echo '<ul>';
                foreach ($tables as $table) {
                    $count = $db->query("SELECT COUNT(*) as total FROM " . $table['name'])->fetch()['total'];
                    echo "<li><strong>{$table['name']}</strong>: {$count} registros</li>";
                }
                echo '</ul>';
            }
            
            // Verificar tabla categorías específicamente
            echo '<h5>📂 Estructura de categorías:</h5>';
            try {
                $categorias = $db->query("SELECT id, nombre, parent_id FROM categorias ORDER BY COALESCE(parent_id, id), id")->fetchAll();
                
                if (empty($categorias)) {
                    echo '<p class="status-error">❌ No hay categorías en la base de datos</p>';
                } else {
                    echo '<div class="code-block">';
                    $principales = [];
                    $subcategorias = [];
                    
                    foreach ($categorias as $cat) {
                        if ($cat['parent_id'] === null) {
                            $principales[$cat['id']] = $cat;
                        } else {
                            $subcategorias[$cat['parent_id']][] = $cat;
                        }
                    }
                    
                    foreach ($principales as $principal) {
                        echo "📁 {$principal['nombre']} (ID: {$principal['id']})<br>";
                        if (isset($subcategorias[$principal['id']])) {
                            foreach ($subcategorias[$principal['id']] as $sub) {
                                echo "&nbsp;&nbsp;&nbsp;&nbsp;📄 {$sub['nombre']} (ID: {$sub['id']})<br>";
                            }
                        }
                    }
                    echo '</div>';
                }
            } catch (Exception $e) {
                echo '<p class="status-error">❌ Error leyendo categorías: ' . $e->getMessage() . '</p>';
            }
            
            // Crear tablas faltantes si es necesario
            echo '<h5>🔧 Verificando/Creando tablas necesarias:</h5>';
            
            // Tabla productos
            try {
                $db->exec("
                    CREATE TABLE IF NOT EXISTS productos (
                        id INTEGER PRIMARY KEY AUTOINCREMENT,
                        nombre TEXT NOT NULL,
                        descripcion TEXT,
                        precio DECIMAL(10,2) NOT NULL,
                        precio_oferta DECIMAL(10,2),
                        en_oferta INTEGER DEFAULT 0,
                        categoria_id INTEGER,
                        imagen TEXT,
                        stock INTEGER DEFAULT 0,
                        activo INTEGER DEFAULT 1,
                        creado_at DATETIME DEFAULT CURRENT_TIMESTAMP
                    )
                ");
                echo '<p class="status-ok">✅ Tabla productos verificada/creada</p>';
            } catch (Exception $e) {
                echo '<p class="status-error">❌ Error con tabla productos: ' . $e->getMessage() . '</p>';
            }
            
            // Tabla usuarios
            try {
                $db->exec("
                    CREATE TABLE IF NOT EXISTS usuarios (
                        id INTEGER PRIMARY KEY AUTOINCREMENT,
                        nombre TEXT NOT NULL,
                        email TEXT UNIQUE NOT NULL,
                        password TEXT NOT NULL,
                        rol TEXT DEFAULT 'user',
                        activo INTEGER DEFAULT 1,
                        creado_at DATETIME DEFAULT CURRENT_TIMESTAMP
                    )
                ");
                echo '<p class="status-ok">✅ Tabla usuarios verificada/creada</p>';
                
                // Verificar si existe usuario admin
                $admin_count = $db->query("SELECT COUNT(*) FROM usuarios WHERE rol = 'admin'")->fetchColumn();
                if ($admin_count == 0) {
                    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
                    $db->exec("INSERT INTO usuarios (nombre, email, password, rol) VALUES ('Admin', 'admin@pinchesupplies.com', '$admin_password', 'admin')");
                    echo '<p class="status-ok">✅ Usuario admin creado (email: admin@pinchesupplies.com, password: admin123)</p>';
                } else {
                    echo '<p class="status-ok">✅ Usuario admin ya existe</p>';
                }
                
            } catch (Exception $e) {
                echo '<p class="status-error">❌ Error con tabla usuarios: ' . $e->getMessage() . '</p>';
            }
            
            echo '</div>';
            
            echo '<div class="alert alert-success">';
            echo '<h4>🎉 Diagnóstico Completado</h4>';
            echo '<p>La base de datos del panel admin debería estar funcionando correctamente ahora.</p>';
            echo '<p><strong>Próximo paso:</strong> <a href="categorias.php" class="btn btn-primary">Ir al Panel de Categorías</a></p>';
            echo '</div>';
            
        } catch (Exception $e) {
            echo '<div class="alert alert-danger">';
            echo '<h4>❌ Error de Conexión</h4>';
            echo '<p>Error: ' . $e->getMessage() . '</p>';
            echo '<div class="code-block">' . $e->getTraceAsString() . '</div>';
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>