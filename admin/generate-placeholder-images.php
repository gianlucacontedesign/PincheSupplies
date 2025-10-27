<?php
// Script para generar imágenes placeholder para productos de tatuajes
echo "<h2>🎨 Generando Imágenes Placeholder para Productos</h2>";

// Crear directorio si no existe
$dir = '../images/products/';
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

// Lista de productos con sus colores de fondo
$products = [
    'bishop-v6.jpg' => ['color' => '#2c3e50', 'text' => 'BISHOP V6\nMÁQUINA ROTATIVA'],
    'critical-cx2.jpg' => ['color' => '#e74c3c', 'text' => 'CRITICAL CX-2\nFUENTE DIGITAL'],
    'cable-rca.jpg' => ['color' => '#f39c12', 'text' => 'CABLE RCA\nPREMIUM'],
    'eternal-black.jpg' => ['color' => '#1a1a1a', 'text' => 'ETERNAL INK\nBLACK 30ML'],
    'worldfamous-set.jpg' => ['color' => '#8e44ad', 'text' => 'WORLD FAMOUS\nSET 12 COLORES'],
    'skincandy-red.jpg' => ['color' => '#c0392b', 'text' => 'SKIN CANDY\nRED 30ML'],
    'cheyenne-5rl.jpg' => ['color' => '#27ae60', 'text' => 'CHEYENNE 5RL\nCJA 50 AGUJAS'],
    'aguja-7m1.jpg' => ['color' => '#2980b9', 'text' => 'AGUJAS 7M1\nMAGNUM x50'],
    'aguja-3rl.jpg' => ['color' => '#16a085', 'text' => 'AGUJAS 3RL\nLINER x50'],
    'cartucho-5rl.jpg' => ['color' => '#d35400', 'text' => 'CARTUCHO 5RL\nSAFETY x20'],
    'cartucho-7m1.jpg' => ['color' => '#7f8c8d', 'text' => 'CARTUCHO 7M1\nREVOLUTION'],
    'grip-disposable.jpg' => ['color' => '#95a5a6', 'text' => 'GRIPS\nDISPOSABLES x100'],
    'tubo-5rt.jpg' => ['color' => '#34495e', 'text' => 'TUBO ACERO\n5RT INOXIDABLE'],
    'tattoo-goo.jpg' => ['color' => '#e67e22', 'text' => 'TATTOO GOO\nVASELINA 75G'],
    'bepanthen.jpg' => ['color' => '#3498db', 'text' => 'BEPANTHEN\nCICAT. CREMA'],
    'film-protector.jpg' => ['color' => '#9b59b6', 'text' => 'FILM PROTECTOR\nROLLO 15CM'],
    'green-soap.jpg' => ['color' => '#2ecc71', 'text' => 'GREEN SOAP\nCONCENT. 500ML'],
    'alcohol.jpg' => ['color' => '#ecf0f1', 'text' => 'ALCOHOL 70%\nDESINFECTANTE'],
    'lampara-led.jpg' => ['color' => '#f1c40f', 'text' => 'LÁMPARA LED\nBRAZO ARTICUL.'],
    'stencil-spirit.jpg' => ['color' => '#e74c3c', 'text' => 'STENCIL SPIRIT\nMASTER x100'],
    'mommas-purple.jpg' => ['color' => '#9b59b6', 'text' => 'MOMMA\'S PURPLE\nTINTA STENCIL'],
    'camilla-hidraulica.jpg' => ['color' => '#34495e', 'text' => 'CAMILLA\nHIDRÁULICA'],
    'silla-tattoo.jpg' => ['color' => '#2c3e50', 'text' => 'SILLA GIRATORIA\nTATTOO']
];

$created = 0;
$errors = 0;

foreach ($products as $filename => $data) {
    $filepath = $dir . $filename;
    
    // Solo crear si no existe
    if (!file_exists($filepath)) {
        if (createPlaceholderImage($filepath, $data['color'], $data['text'])) {
            echo "✅ Creada: {$filename}<br>";
            $created++;
        } else {
            echo "❌ Error creando: {$filename}<br>";
            $errors++;
        }
    } else {
        echo "⏭️ Ya existe: {$filename}<br>";
    }
}

echo "<br><div style='background: #d4edda; border: 1px solid #c3e6cb; color: #155724; padding: 15px; border-radius: 5px; margin: 20px 0;'>";
echo "<strong>📊 Resumen:</strong><br>";
echo "• Imágenes creadas: {$created}<br>";
echo "• Errores: {$errors}<br>";
echo "• Total productos: " . count($products) . "<br>";
echo "</div>";

echo "<div style='text-align: center; margin: 30px 0;'>";
echo "<a href='../admin/' style='background: #dc2626; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; margin-right: 10px;'>🛠️ Ir al Panel Admin</a>";
echo " <a href='../' style='background: #1a1a1a; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold;'>🎨 Ver Tienda</a>";
echo "</div>";

function createPlaceholderImage($filepath, $color, $text) {
    $width = 400;
    $height = 300;
    
    // Crear imagen
    $image = imagecreatetruecolor($width, $height);
    
    // Convertir color hex a RGB
    $rgb = hexToRgb($color);
    $bg_color = imagecolorallocate($image, $rgb['r'], $rgb['g'], $rgb['b']);
    $text_color = imagecolorallocate($image, 255, 255, 255);
    $shadow_color = imagecolorallocate($image, 0, 0, 0);
    
    // Rellenar fondo
    imagefill($image, 0, 0, $bg_color);
    
    // Agregar gradiente sutil
    for ($i = 0; $i < $height; $i++) {
        $alpha = 20 * ($i / $height);
        $gradient_color = imagecolorallocatealpha($image, 0, 0, 0, $alpha);
        imageline($image, 0, $i, $width, $i, $gradient_color);
    }
    
    // Configurar texto
    $font_size = 16;
    $lines = explode('\n', $text);
    
    // Calcular posición del texto
    $total_height = count($lines) * ($font_size + 10);
    $start_y = ($height - $total_height) / 2 + $font_size;
    
    // Dibujar cada línea
    foreach ($lines as $i => $line) {
        $text_width = strlen($line) * ($font_size * 0.6);
        $x = ($width - $text_width) / 2;
        $y = $start_y + ($i * ($font_size + 10));
        
        // Sombra del texto
        imagestring($image, 5, $x + 1, $y + 1, $line, $shadow_color);
        // Texto principal
        imagestring($image, 5, $x, $y, $line, $text_color);
    }
    
    // Agregar marca de agua
    $watermark = "PINCHE SUPPLIES";
    $wm_size = 3;
    $wm_color = imagecolorallocatealpha($image, 255, 255, 255, 100);
    $wm_width = strlen($watermark) * ($wm_size * 2);
    $wm_x = $width - $wm_width - 10;
    $wm_y = $height - 20;
    imagestring($image, $wm_size, $wm_x, $wm_y, $watermark, $wm_color);
    
    // Guardar imagen
    $result = imagejpeg($image, $filepath, 85);
    imagedestroy($image);
    
    return $result;
}

function hexToRgb($hex) {
    $hex = str_replace('#', '', $hex);
    return [
        'r' => hexdec(substr($hex, 0, 2)),
        'g' => hexdec(substr($hex, 2, 2)),
        'b' => hexdec(substr($hex, 4, 2))
    ];
}
?>

<style>
body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background: #f8f9fa;
}
h2 {
    color: #343a40;
    text-align: center;
    margin-bottom: 30px;
}
</style>