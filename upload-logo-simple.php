<?php
/**
 * 🚀 Script simplificado para subir logos
 */

// Evitar cualquier output antes del JSON
ob_start();
error_reporting(0);

try {
    // Crear directorio si no existe
    if (!is_dir('assets')) mkdir('assets', 0755);
    if (!is_dir('assets/images')) mkdir('assets/images', 0755);
    
    // Verificar que llegó un archivo
    if (!isset($_FILES['logo'])) {
        throw new Exception('No se recibió archivo');
    }
    
    $file = $_FILES['logo'];
    
    // Verificar errores básicos
    if ($file['error'] !== 0) {
        throw new Exception('Error al subir archivo: ' . $file['error']);
    }
    
    // Verificar tamaño (max 10MB)
    if ($file['size'] > 10000000) {
        throw new Exception('Archivo muy grande (máximo 10MB)');
    }
    
    // Verificar que es imagen
    $info = getimagesize($file['tmp_name']);
    if (!$info) {
        throw new Exception('El archivo no es una imagen válida');
    }
    
    // Obtener extensión
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
        throw new Exception('Formato no válido. Solo JPG, PNG, GIF, WebP');
    }
    
    // Mover archivo
    $target = 'assets/images/logo.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new Exception('Error al guardar archivo');
    }
    
    // También crear una copia como logo.png para compatibilidad
    if ($ext !== 'png') {
        copy($target, 'assets/images/logo.png');
    }
    
    // Limpiar buffer y enviar respuesta
    ob_clean();
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Logo subido correctamente',
        'filename' => $target,
        'size' => $info[0] . 'x' . $info[1]
    ]);
    
} catch (Exception $e) {
    ob_clean();
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>