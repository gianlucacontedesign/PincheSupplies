<?php
/**
 * Procesador de Upload de Logo
 * Sube y redimensiona automáticamente el logo a 100px × 200px
 */

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }

    if (!isset($_FILES['logo']) || !isset($_POST['action']) || $_POST['action'] !== 'upload_logo') {
        throw new Exception('Datos incompletos');
    }

    $file = $_FILES['logo'];
    
    // Validar errores de subida
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Error al subir el archivo: ' . $file['error']);
    }

    // Validar tipo de archivo
    $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception('Tipo de archivo no permitido. Solo JPG, JPEG y PNG.');
    }

    // Validar tamaño
    if ($file['size'] > 5 * 1024 * 1024) { // 5MB
        throw new Exception('El archivo es muy grande. Máximo 5MB.');
    }

    // Crear directorio si no existe
    $uploadsDir = 'images';
    if (!is_dir($uploadsDir)) {
        mkdir($uploadsDir, 0755, true);
    }

    // Ruta final
    $finalPath = $uploadsDir . '/logo.jpg';
    
    // Procesar y redimensionar imagen
    $processResult = processAndResizeImage($file['tmp_name'], $finalPath, 200, 100);
    
    if (!$processResult['success']) {
        throw new Exception($processResult['message']);
    }

    echo json_encode([
        'success' => true,
        'message' => 'Logo subido y procesado exitosamente',
        'final_path' => $finalPath,
        'original_size' => $processResult['original_size'],
        'dimensions' => $processResult['final_dimensions'],
        'file_size' => formatBytes(filesize($finalPath))
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

function processAndResizeImage($sourcePath, $destPath, $maxWidth, $maxHeight) {
    try {
        // Obtener información de la imagen
        $imageInfo = getimagesize($sourcePath);
        if (!$imageInfo) {
            return ['success' => false, 'message' => 'No se puede leer la imagen'];
        }

        $originalWidth = $imageInfo[0];
        $originalHeight = $imageInfo[1];
        $imageType = $imageInfo[2];

        // Crear imagen desde el archivo según el tipo
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                $sourceImage = imagecreatefromjpeg($sourcePath);
                break;
            case IMAGETYPE_PNG:
                $sourceImage = imagecreatefrompng($sourcePath);
                break;
            default:
                return ['success' => false, 'message' => 'Tipo de imagen no soportado'];
        }

        if (!$sourceImage) {
            return ['success' => false, 'message' => 'Error al crear imagen desde archivo'];
        }

        // Calcular nuevas dimensiones manteniendo proporción
        $ratio = min($maxWidth / $originalWidth, $maxHeight / $originalHeight);
        $newWidth = intval($originalWidth * $ratio);
        $newHeight = intval($originalHeight * $ratio);

        // Crear nueva imagen redimensionada
        $newImage = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preservar transparencia para PNG
        if ($imageType == IMAGETYPE_PNG) {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
            $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
            imagefill($newImage, 0, 0, $transparent);
        }

        // Redimensionar
        imagecopyresampled(
            $newImage, $sourceImage,
            0, 0, 0, 0,
            $newWidth, $newHeight,
            $originalWidth, $originalHeight
        );

        // Guardar como JPEG con alta calidad
        $saved = imagejpeg($newImage, $destPath, 95);

        // Limpiar memoria
        imagedestroy($sourceImage);
        imagedestroy($newImage);

        if (!$saved) {
            return ['success' => false, 'message' => 'Error al guardar imagen redimensionada'];
        }

        return [
            'success' => true,
            'original_size' => "{$originalWidth}x{$originalHeight}",
            'final_dimensions' => "{$newWidth}x{$newHeight}",
            'compression_ratio' => round($ratio * 100, 1) . '%'
        ];

    } catch (Exception $e) {
        return ['success' => false, 'message' => 'Error procesando imagen: ' . $e->getMessage()];
    }
}

function formatBytes($size, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB');
    
    for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
        $size /= 1024;
    }
    
    return round($size, $precision) . ' ' . $units[$i];
}
?>