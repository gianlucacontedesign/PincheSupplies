<?php
session_start();
require_once '../config/database.php';

// Verificar autenticación
if (!isset($_SESSION['admin_logged'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit;
}

// Verificar si se subió un archivo
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== 0) {
    echo json_encode(['success' => false, 'error' => 'No se subió ningún archivo o hubo un error']);
    exit;
}

$file = $_FILES['image'];

// Validar tipo de archivo
$allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
if (!in_array($file['type'], $allowed_types)) {
    echo json_encode(['success' => false, 'error' => 'Tipo de archivo no permitido. Solo se permiten: JPG, PNG, GIF, WEBP']);
    exit;
}

// Validar tamaño (máximo 5MB)
$max_size = 5 * 1024 * 1024; // 5MB
if ($file['size'] > $max_size) {
    echo json_encode(['success' => false, 'error' => 'El archivo es demasiado grande. Máximo 5MB']);
    exit;
}

// Crear directorio si no existe
$upload_dir = '../images/products/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Generar nombre único para el archivo
$file_extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
$new_filename = uniqid('product_') . '_' . time() . '.' . $file_extension;
$upload_path = $upload_dir . $new_filename;

// Mover archivo subido
if (move_uploaded_file($file['tmp_name'], $upload_path)) {
    // Optimizar imagen (redimensionar si es muy grande)
    optimizeImage($upload_path, $file_extension);
    
    $relative_path = 'images/products/' . $new_filename;
    echo json_encode([
        'success' => true, 
        'url' => $relative_path,
        'filename' => $new_filename
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Error al subir el archivo']);
}

function optimizeImage($file_path, $extension) {
    $max_width = 800;
    $max_height = 600;
    $quality = 85;
    
    switch ($extension) {
        case 'jpg':
        case 'jpeg':
            $image = imagecreatefromjpeg($file_path);
            break;
        case 'png':
            $image = imagecreatefrompng($file_path);
            break;
        case 'gif':
            $image = imagecreatefromgif($file_path);
            break;
        case 'webp':
            $image = imagecreatefromwebp($file_path);
            break;
        default:
            return;
    }
    
    if (!$image) return;
    
    $width = imagesx($image);
    $height = imagesy($image);
    
    // Calcular nuevas dimensiones manteniendo proporción
    if ($width > $max_width || $height > $max_height) {
        $ratio = min($max_width / $width, $max_height / $height);
        $new_width = round($width * $ratio);
        $new_height = round($height * $ratio);
        
        // Crear nueva imagen redimensionada
        $new_image = imagecreatetruecolor($new_width, $new_height);
        
        // Mantener transparencia para PNG
        if ($extension === 'png') {
            imagealphablending($new_image, false);
            imagesavealpha($new_image, true);
        }
        
        imagecopyresampled($new_image, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
        
        // Guardar imagen optimizada
        switch ($extension) {
            case 'jpg':
            case 'jpeg':
                imagejpeg($new_image, $file_path, $quality);
                break;
            case 'png':
                imagepng($new_image, $file_path, 8);
                break;
            case 'gif':
                imagegif($new_image, $file_path);
                break;
            case 'webp':
                imagewebp($new_image, $file_path, $quality);
                break;
        }
        
        imagedestroy($new_image);
    }
    
    imagedestroy($image);
}
?>