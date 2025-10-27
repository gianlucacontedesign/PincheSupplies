<?php
session_start();
require_once '../config/database.php';

// Check admin authentication
if (!isset($_SESSION['admin_logged'])) {
    header('Location: index.php');
    exit;
}

$database = new Database();
$db = $database->getConnection();

if ($_POST && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file'];
    
    if ($file['error'] === UPLOAD_ERR_OK) {
        $handle = fopen($file['tmp_name'], 'r');
        
        // Skip header row
        fgetcsv($handle);
        
        $imported = 0;
        $errors = [];
        
        while (($data = fgetcsv($handle)) !== FALSE) {
            try {
                $stmt = $db->prepare("INSERT INTO products (name, description, price, category_id, image_url, stock, featured) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([
                    $data[0], // name
                    $data[1], // description
                    $data[2], // price
                    $data[3] ?: null, // category_id
                    $data[4], // image_url
                    $data[5] ?: 0, // stock
                    $data[6] ?: 0  // featured
                ]);
                $imported++;
            } catch (Exception $e) {
                $errors[] = "Error en fila: " . implode(',', $data) . " - " . $e->getMessage();
            }
        }
        
        fclose($handle);
        
        $success = "Importados $imported productos exitosamente";
        if (!empty($errors)) {
            $success .= ". Errores: " . count($errors);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Importar Productos - Pinche Supplies</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .admin-header {
            background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);
            color: white;
            padding: 1rem 0;
        }
        .btn-pinche {
            background: #dc2626;
            border-color: #dc2626;
            color: white;
        }
    </style>
</head>
<body class="bg-light">
    <div class="admin-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <h2>📄 Importar Productos</h2>
                <a href="index.php" class="btn btn-outline-light">Volver</a>
            </div>
        </div>
    </div>

    <div class="container mt-4">
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php endif; ?>

        <?php if (isset($errors) && !empty($errors)): ?>
            <div class="alert alert-warning">
                <h6>Errores encontrados:</h6>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header">
                <h5>Importar desde CSV</h5>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="csv_file" class="form-label">Archivo CSV</label>
                        <input type="file" class="form-control" id="csv_file" name="csv_file" accept=".csv" required>
                        <div class="form-text">
                            El archivo debe tener las siguientes columnas en este orden:<br>
                            <code>nombre, descripcion, precio, categoria_id, imagen_url, stock, destacado</code>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-pinche">
                        📂 Importar Productos
                    </button>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-header">
                <h5>Formato del archivo CSV</h5>
            </div>
            <div class="card-body">
                <p>Tu archivo CSV debe tener esta estructura:</p>
                <pre class="bg-light p-3 rounded">
nombre,descripcion,precio,categoria_id,imagen_url,stock,destacado
"Taladro Industrial","Taladro de alta potencia para uso profesional",299.99,1,"images/taladro.jpg",10,1
"Martillo","Martillo de acero forjado",45.50,1,"images/martillo.jpg",25,0
"Destornillador Set","Set de 12 destornilladores variados",29.99,2,"images/destornilladores.jpg",15,0</pre>
                
                <div class="alert alert-info">
                    <strong>Notas importantes:</strong>
                    <ul class="mb-0">
                        <li><strong>categoria_id:</strong> Debe ser un ID válido de categoría existente, o deja vacío</li>
                        <li><strong>destacado:</strong> 1 para destacado, 0 para normal</li>
                        <li><strong>stock:</strong> Número entero (deja vacío para 0)</li>
                        <li><strong>precio:</strong> Formato decimal con punto (ej: 29.99)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>
</html>