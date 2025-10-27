<?php
/**
 * FUNCIONES COMUNES DEL PANEL ADMIN
 * Utilidades y helpers para todo el sistema
 */

/**
 * Formatear bytes a formato legible
 */
function formatBytes($size, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    
    for ($i = 0; $size > 1024 && $i < count($units) - 1; $i++) {
        $size /= 1024;
    }
    
    return round($size, $precision) . ' ' . $units[$i];
}

/**
 * Formatear fecha en español
 */
function formatDate($date, $format = 'd/m/Y H:i') {
    if (!$date) return 'N/A';
    
    $timestamp = is_numeric($date) ? $date : strtotime($date);
    return date($format, $timestamp);
}

/**
 * Limpiar y validar entrada de texto
 */
function cleanInput($input) {
    return trim(strip_tags($input));
}

/**
 * Validar email
 */
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Generar slug amigable para URLs
 */
function createSlug($text) {
    $text = strtolower($text);
    $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
    $text = preg_replace('/[\s-]+/', '-', $text);
    return trim($text, '-');
}

/**
 * Validar imagen subida
 */
function validateImage($file) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowedTypes)) {
        return 'Tipo de archivo no permitido. Solo JPG, PNG, GIF y WebP.';
    }
    
    if ($file['size'] > $maxSize) {
        return 'El archivo es demasiado grande. Máximo 5MB.';
    }
    
    return true;
}

/**
 * Redimensionar imagen (requiere GD)
 */
function resizeImage($source, $destination, $maxWidth = 800, $maxHeight = 600) {
    if (!extension_loaded('gd')) {
        return false;
    }
    
    $imageInfo = getimagesize($source);
    if (!$imageInfo) return false;
    
    list($width, $height, $type) = $imageInfo;
    
    // Calcular nuevas dimensiones
    $ratio = min($maxWidth / $width, $maxHeight / $height);
    $newWidth = $width * $ratio;
    $newHeight = $height * $ratio;
    
    // Crear imagen según el tipo
    switch ($type) {
        case IMAGETYPE_JPEG:
            $sourceImage = imagecreatefromjpeg($source);
            break;
        case IMAGETYPE_PNG:
            $sourceImage = imagecreatefrompng($source);
            break;
        case IMAGETYPE_GIF:
            $sourceImage = imagecreatefromgif($source);
            break;
        default:
            return false;
    }
    
    // Crear nueva imagen
    $destImage = imagecreatetruecolor($newWidth, $newHeight);
    
    // Preservar transparencia para PNG y GIF
    if ($type == IMAGETYPE_PNG || $type == IMAGETYPE_GIF) {
        imagealphablending($destImage, false);
        imagesavealpha($destImage, true);
        $transparent = imagecolorallocatealpha($destImage, 255, 255, 255, 127);
        imagefilledrectangle($destImage, 0, 0, $newWidth, $newHeight, $transparent);
    }
    
    // Redimensionar
    imagecopyresampled($destImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    
    // Guardar según el tipo
    switch ($type) {
        case IMAGETYPE_JPEG:
            imagejpeg($destImage, $destination, 85);
            break;
        case IMAGETYPE_PNG:
            imagepng($destImage, $destination);
            break;
        case IMAGETYPE_GIF:
            imagegif($destImage, $destination);
            break;
    }
    
    // Limpiar memoria
    imagedestroy($sourceImage);
    imagedestroy($destImage);
    
    return true;
}

/**
 * Generar número de pedido único
 */
function generateOrderNumber() {
    return 'ORD-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
}

/**
 * Formatear precio con moneda
 */
function formatPrice($price, $currency = '$') {
    return $currency . number_format($price, 2);
}

/**
 * Obtener color para estado de pedido
 */
function getStatusColor($status) {
    $colors = [
        'pendiente' => 'warning',
        'procesando' => 'info',
        'enviado' => 'primary',
        'entregado' => 'success',
        'cancelado' => 'danger'
    ];
    
    return $colors[$status] ?? 'secondary';
}

/**
 * Generar contraseña aleatoria
 */
function generatePassword($length = 8) {
    $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $password = '';
    
    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[rand(0, strlen($characters) - 1)];
    }
    
    return $password;
}

/**
 * Log de actividades del sistema
 */
function logActivity($action, $details = '') {
    $logFile = 'logs/activity.log';
    
    if (!is_dir('logs')) {
        mkdir('logs', 0777, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $user = getCurrentUser()['username'] ?? 'unknown';
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    
    $logEntry = "[{$timestamp}] User: {$user} | IP: {$ip} | Action: {$action} | Details: {$details}\n";
    
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

/**
 * Sanitizar entrada para SQL (aunque usemos prepared statements)
 */
function sanitizeForDB($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Verificar si un string es JSON válido
 */
function isValidJSON($string) {
    json_decode($string);
    return json_last_error() === JSON_ERROR_NONE;
}

/**
 * Obtener configuración del sistema
 */
function getConfig($key = null) {
    static $config = null;
    
    if ($config === null) {
        $configFile = 'config/configuracion.json';
        if (file_exists($configFile)) {
            $config = json_decode(file_get_contents($configFile), true) ?? [];
        } else {
            $config = [];
        }
    }
    
    if ($key) {
        return $config[$key] ?? null;
    }
    
    return $config;
}

/**
 * Enviar notificación (placeholder para futuras implementaciones)
 */
function sendNotification($type, $message, $recipient = null) {
    // Aquí se puede implementar envío de emails, SMS, etc.
    logActivity("notification_sent", "Type: {$type} | Message: {$message} | Recipient: {$recipient}");
    return true;
}

/**
 * Verificar permisos de archivo/directorio
 */
function checkPermissions($path) {
    if (!file_exists($path)) {
        return ['exists' => false];
    }
    
    return [
        'exists' => true,
        'readable' => is_readable($path),
        'writable' => is_writable($path),
        'executable' => is_executable($path)
    ];
}

/**
 * Obtener información del sistema
 */
function getSystemInfo() {
    return [
        'php_version' => PHP_VERSION,
        'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
        'document_root' => $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown',
        'memory_limit' => ini_get('memory_limit'),
        'max_execution_time' => ini_get('max_execution_time'),
        'upload_max_filesize' => ini_get('upload_max_filesize'),
        'post_max_size' => ini_get('post_max_size'),
        'extensions' => [
            'gd' => extension_loaded('gd'),
            'curl' => extension_loaded('curl'),
            'zip' => extension_loaded('zip'),
            'json' => extension_loaded('json')
        ]
    ];
}
?>