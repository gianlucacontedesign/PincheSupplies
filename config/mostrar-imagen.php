<?php
// Servir imágenes desde cualquier ubicación - Solución Docker Universal
header('Access-Control-Allow-Origin: *');
header('Cache-Control: no-cache');

$file = $_GET['file'] ?? '';
$file = basename($file); // Seguridad - solo nombre del archivo

// Ubicaciones posibles donde buscar la imagen
$locations = [
    'uploads/productos/' . $file,
    'admin/uploads/productos/' . $file,
    'images/productos/' . $file,
    'assets/productos/' . $file,
    $file // Directorio raíz
];

$found = false;
$imagePath = '';

foreach ($locations as $location) {
    if (file_exists($location) && is_file($location)) {
        $imagePath = $location;
        $found = true;
        break;
    }
}

if ($found) {
    // Determinar tipo MIME
    $ext = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
    $mimeTypes = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg', 
        'png' => 'image/png',
        'gif' => 'image/gif',
        'svg' => 'image/svg+xml',
        'webp' => 'image/webp'
    ];
    
    $mimeType = $mimeTypes[$ext] ?? 'application/octet-stream';
    
    header('Content-Type: ' . $mimeType);
    header('Content-Length: ' . filesize($imagePath));
    
    readfile($imagePath);
} else {
    // Generar imagen de error dinámica
    header('Content-Type: image/svg+xml');
    echo '<?xml version="1.0" encoding="UTF-8"?>
    <svg width="300" height="200" xmlns="http://www.w3.org/2000/svg">
      <rect width="100%" height="100%" fill="#dc3545"/>
      <text x="150" y="100" font-family="Arial" font-size="14" fill="white" text-anchor="middle">IMAGEN NO ENCONTRADA</text>
      <text x="150" y="125" font-family="Arial" font-size="12" fill="white" text-anchor="middle">' . htmlspecialchars($file) . '</text>
      <text x="150" y="175" font-family="Arial" font-size="10" fill="#ffcccc" text-anchor="middle">Docker Fix - ' . date('H:i:s') . '</text>
    </svg>';
}
?>