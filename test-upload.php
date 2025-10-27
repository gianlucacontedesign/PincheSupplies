<?php
header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }
    
    if (!isset($_FILES['test_image']) || $_FILES['test_image']['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('No se pudo subir el archivo');
    }
    
    $file = $_FILES['test_image'];
    $uploadDir = 'uploads/productos/';
    
    // Verificar directorio
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    
    // Generar nombre único
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'test-upload-' . time() . '.' . $extension;
    $uploadPath = $uploadDir . $filename;
    
    // Verificar tipo de archivo
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/svg+xml'];
    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception('Tipo de archivo no permitido');
    }
    
    // Mover archivo
    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        
        // Insertar en base de datos como producto de prueba
        require_once 'config/database.php';
        $database = new Database();
        $db = $database->getConnection();
        
        $stmt = $db->prepare("INSERT INTO productos (nombre, descripcion, precio, imagen, activo) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            'TEST UPLOAD - ' . $file['name'],
            'Imagen subida como prueba del sistema Docker',
            1.00,
            $uploadPath,
            1
        ]);
        
        $response = [
            'success' => true,
            'message' => 'Imagen subida correctamente',
            'filename' => $filename,
            'path' => $uploadPath,
            'url' => $uploadPath,
            'product_id' => $db->lastInsertId()
        ];
        
        // Redirigir en caso de no ser AJAX
        if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            header('Location: test-docker-images.php?success=1&file=' . urlencode($filename));
            exit;
        }
        
    } else {
        throw new Exception('Error al mover el archivo');
    }
    
} catch (Exception $e) {
    $response = [
        'success' => false,
        'message' => $e->getMessage()
    ];
    
    // Redirigir en caso de error y no ser AJAX
    if (!isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        header('Location: test-docker-images.php?error=' . urlencode($e->getMessage()));
        exit;
    }
}

// Si es AJAX, devolver JSON
if (isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    echo json_encode($response);
} else {
    // Si no es AJAX y llegamos aquí, mostrar resultado
    echo "<!DOCTYPE html>";
    echo "<html><head><title>Resultado Upload</title></head>";
    echo "<body>";
    if ($response['success']) {
        echo "<h2>✅ Upload Exitoso</h2>";
        echo "<p>Archivo: {$response['filename']}</p>";
        echo "<p>Ruta: {$response['path']}</p>";
        echo "<img src='{$response['url']}' style='max-width: 300px;'>";
        echo "<br><a href='test-docker-images.php'>← Volver</a>";
        echo "<br><a href='productos.php'>Ver en Productos</a>";
    } else {
        echo "<h2>❌ Error</h2>";
        echo "<p>{$response['message']}</p>";
        echo "<a href='test-docker-images.php'>← Volver</a>";
    }
    echo "</body></html>";
}
?>