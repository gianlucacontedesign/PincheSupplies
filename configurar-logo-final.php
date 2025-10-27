<?php
/**
 * Configurador Final de Logo
 * Configura images/logo.jpg con tamaño 100px × 200px en todo el sitio
 */

header('Content-Type: application/json');

try {
    // Verificar que sea una petición POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }

    // Leer datos de entrada
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data || $data['action'] !== 'configure_logo') {
        throw new Exception('Acción no válida');
    }

    $logoPath = $data['path'] ?? 'images/logo.jpg';
    $logoWidth = $data['width'] ?? 200;
    $logoHeight = $data['height'] ?? 100;
    
    $cambiosRealizados = [];
    $archivosModificados = [];
    
    // Verificar si el logo existe
    if (!file_exists($logoPath)) {
        echo json_encode([
            'success' => false,
            'warning' => true,
            'message' => "El archivo $logoPath no existe. Por favor, sube tu logo en esa ubicación y vuelve a ejecutar.",
            'cambios' => ['Configuración CSS preparada para cuando subas el logo']
        ]);
        
        // Aún así, configuramos el CSS para cuando el usuario suba el logo
        configurarCSS($logoWidth, $logoHeight, $cambiosRealizados, $archivosModificados);
        return;
    }

    // 1. Configurar CSS con el tamaño exacto
    configurarCSS($logoWidth, $logoHeight, $cambiosRealizados, $archivosModificados);
    
    // 2. Actualizar todos los archivos PHP para usar la ruta correcta
    actualizarArchivosPHP($logoPath, $cambiosRealizados, $archivosModificados);
    
    // 3. Crear archivo CSS específico para el logo
    crearCSSEspecifico($logoPath, $logoWidth, $logoHeight, $cambiosRealizados, $archivosModificados);
    
    // 4. Actualizar archivos de configuración de logo existentes
    actualizarConfiguracionLogo($logoPath, $logoWidth, $logoHeight, $cambiosRealizados, $archivosModificados);
    
    echo json_encode([
        'success' => true,
        'message' => 'Logo configurado exitosamente en todo el sitio',
        'cambios' => $cambiosRealizados,
        'archivos_modificados' => $archivosModificados,
        'logo_info' => [
            'path' => $logoPath,
            'width' => $logoWidth,
            'height' => $logoHeight
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

function configurarCSS($width, $height, &$cambios, &$archivos) {
    // Actualizar CSS principal
    $cssFile = 'css/main-rosamonkey.css';
    if (file_exists($cssFile)) {
        $css = file_get_contents($cssFile);
        
        // Buscar y reemplazar reglas existentes del logo o agregar nuevas
        $logoCSS = "\n\n/* Logo Final - Configuración Exacta */\n";
        $logoCSS .= ".logo-image {\n";
        $logoCSS .= "    max-width: {$width}px !important;\n";
        $logoCSS .= "    max-height: {$height}px !important;\n";
        $logoCSS .= "    width: auto !important;\n";
        $logoCSS .= "    height: auto !important;\n";
        $logoCSS .= "    object-fit: contain;\n";
        $logoCSS .= "    display: block;\n";
        $logoCSS .= "    transition: all 0.3s ease;\n";
        $logoCSS .= "    filter: none !important;\n";
        $logoCSS .= "    backdrop-filter: none !important;\n";
        $logoCSS .= "    -webkit-backdrop-filter: none !important;\n";
        $logoCSS .= "    image-rendering: auto;\n";
        $logoCSS .= "    image-rendering: -webkit-optimize-contrast;\n";
        $logoCSS .= "}\n\n";
        
        $logoCSS .= ".logo-image:hover {\n";
        $logoCSS .= "    transform: scale(1.05);\n";
        $logoCSS .= "    opacity: 0.9;\n";
        $logoCSS .= "    filter: none !important;\n";
        $logoCSS .= "}\n\n";
        
        // Media queries para responsividad
        $logoCSS .= "/* Logo responsivo */\n";
        $logoCSS .= "@media (max-width: 768px) {\n";
        $logoCSS .= "    .logo-image {\n";
        $logoCSS .= "        max-width: " . ($width * 0.8) . "px !important;\n";
        $logoCSS .= "        max-height: " . ($height * 0.8) . "px !important;\n";
        $logoCSS .= "    }\n";
        $logoCSS .= "}\n\n";
        
        $logoCSS .= "@media (max-width: 480px) {\n";
        $logoCSS .= "    .logo-image {\n";
        $logoCSS .= "        max-width: " . ($width * 0.6) . "px !important;\n";
        $logoCSS .= "        max-height: " . ($height * 0.6) . "px !important;\n";
        $logoCSS .= "    }\n";
        $logoCSS .= "}\n\n";
        
        // Contenedores del logo sin blur
        $logoCSS .= "/* Contenedores del logo sin efectos */\n";
        $logoCSS .= ".navbar-brand,\n";
        $logoCSS .= ".logo-section,\n";
        $logoCSS .= ".logo-container,\n";
        $logoCSS .= ".header-container {\n";
        $logoCSS .= "    filter: none !important;\n";
        $logoCSS .= "    backdrop-filter: none !important;\n";
        $logoCSS .= "    -webkit-backdrop-filter: none !important;\n";
        $logoCSS .= "}\n";
        
        // Eliminar reglas anteriores del logo
        $css = preg_replace('/\/\* Logo.*?\*\/.*?\.logo-image[^}]*}[^}]*}/s', '', $css);
        $css = preg_replace('/\.logo-image\s*{[^}]*}/s', '', $css);
        
        // Agregar nuevas reglas
        $css .= $logoCSS;
        
        if (file_put_contents($cssFile, $css)) {
            $cambios[] = "CSS principal actualizado con tamaño exacto: {$width}px × {$height}px";
            $archivos[] = $cssFile;
        }
    }
}

function actualizarArchivosPHP($logoPath, &$cambios, &$archivos) {
    // Lista de archivos a buscar y actualizar
    $phpFiles = [
        'index.php',
        'productos.php', 
        'carrito.php',
        'contacto.php',
        'servicios.php',
        'sobre-nosotros.php',
        'producto.php',
        'includes/header.php',
        'includes/footer.php'
    ];
    
    $logoTag = '<img src="' . $logoPath . '" alt="Pinche Supplies" class="logo-image">';
    
    // Patrones a reemplazar con el logo
    $reemplazos = [
        // Títulos de texto
        '<h1>🎨 PINCHE SUPPLIES</h1>' => $logoTag,
        '<h1>Pinche <span>Supplies</span></h1>' => $logoTag,
        '<h1><i class="fas fa-tools"></i> PINCHE SUPPLIES</h1>' => $logoTag,
        '<h1>PINCHE SUPPLIES</h1>' => $logoTag,
        
        // En navbar
        '<i class="fas fa-tools text-danger"></i> PINCHE SUPPLIES' => $logoTag,
        'PINCHE SUPPLIES' => $logoTag,
        
        // Variaciones con iconos
        '<i class="fas fa-tools"></i> PINCHE SUPPLIES' => $logoTag,
    ];
    
    foreach ($phpFiles as $file) {
        if (file_exists($file)) {
            $content = file_get_contents($file);
            $originalContent = $content;
            
            foreach ($reemplazos as $buscar => $reemplazar) {
                $content = str_replace($buscar, $reemplazar, $content);
            }
            
            // También reemplazar cualquier logo anterior que pueda estar mal configurado
            $content = preg_replace('/<img[^>]*class="logo-image"[^>]*>/', $logoTag, $content);
            
            if ($content !== $originalContent) {
                file_put_contents($file, $content);
                $cambios[] = "Actualizado logo en: " . basename($file);
                $archivos[] = $file;
            }
        }
    }
}

function crearCSSEspecifico($logoPath, $width, $height, &$cambios, &$archivos) {
    $cssEspecifico = "/* Configuración específica del logo - {$logoPath} */\n\n";
    $cssEspecifico .= "/* Logo principal */\n";
    $cssEspecifico .= ".logo-image,\n";
    $cssEspecifico .= "img.logo-image {\n";
    $cssEspecifico .= "    max-width: {$width}px !important;\n";
    $cssEspecifico .= "    max-height: {$height}px !important;\n";
    $cssEspecifico .= "    width: auto !important;\n";
    $cssEspecifico .= "    height: auto !important;\n";
    $cssEspecifico .= "    object-fit: contain !important;\n";
    $cssEspecifico .= "    display: block;\n";
    $cssEspecifico .= "    margin: 0 auto;\n";
    $cssEspecifico .= "    filter: none !important;\n";
    $cssEspecifico .= "    backdrop-filter: none !important;\n";
    $cssEspecifico .= "    -webkit-backdrop-filter: none !important;\n";
    $cssEspecifico .= "    -webkit-filter: none !important;\n";
    $cssEspecifico .= "    image-rendering: auto !important;\n";
    $cssEspecifico .= "    transition: transform 0.3s ease;\n";
    $cssEspecifico .= "}\n\n";
    
    $cssEspecifico .= "/* Hover effect */\n";
    $cssEspecifico .= ".logo-image:hover {\n";
    $cssEspecifico .= "    transform: scale(1.05);\n";
    $cssEspecifico .= "    opacity: 0.9;\n";
    $cssEspecifico .= "}\n\n";
    
    $cssEspecifico .= "/* Contenedores sin efectos */\n";
    $cssEspecifico .= ".navbar-brand,\n";
    $cssEspecifico .= ".logo-section,\n";
    $cssEspecifico .= ".logo-container {\n";
    $cssEspecifico .= "    filter: none !important;\n";
    $cssEspecifico .= "    backdrop-filter: none !important;\n";
    $cssEspecifico .= "    -webkit-backdrop-filter: none !important;\n";
    $cssEspecifico .= "}\n\n";
    
    $cssEspecifico .= "/* Responsivo */\n";
    $cssEspecifico .= "@media (max-width: 768px) {\n";
    $cssEspecifico .= "    .logo-image {\n";
    $cssEspecifico .= "        max-width: " . ($width * 0.8) . "px !important;\n";
    $cssEspecifico .= "        max-height: " . ($height * 0.8) . "px !important;\n";
    $cssEspecifico .= "    }\n";
    $cssEspecifico .= "}\n\n";
    
    $cssEspecifico .= "@media (max-width: 480px) {\n";
    $cssEspecifico .= "    .logo-image {\n";
    $cssEspecifico .= "        max-width: " . ($width * 0.6) . "px !important;\n";
    $cssEspecifico .= "        max-height: " . ($height * 0.6) . "px !important;\n";
    $cssEspecifico .= "    }\n";
    $cssEspecifico .= "}\n";
    
    $filename = 'css/logo-final.css';
    if (file_put_contents($filename, $cssEspecifico)) {
        $cambios[] = "Creado CSS específico del logo: " . basename($filename);
        $archivos[] = $filename;
    }
}

function actualizarConfiguracionLogo($logoPath, $width, $height, &$cambios, &$archivos) {
    // Actualizar apply-logo.php si existe
    if (file_exists('apply-logo.php')) {
        $content = file_get_contents('apply-logo.php');
        
        // Actualizar la ruta del logo
        $content = preg_replace('/\$logoPath\s*=\s*["\'][^"\']*["\'];/', '$logoPath = "' . $logoPath . '";', $content);
        
        file_put_contents('apply-logo.php', $content);
        $cambios[] = "Actualizada configuración en apply-logo.php";
        $archivos[] = 'apply-logo.php';
    }
    
    // Crear archivo de configuración
    $config = "<?php\n";
    $config .= "// Configuración del logo - Generada automáticamente\n";
    $config .= "define('LOGO_PATH', '$logoPath');\n";
    $config .= "define('LOGO_WIDTH', $width);\n";
    $config .= "define('LOGO_HEIGHT', $height);\n";
    $config .= "define('LOGO_ALT_TEXT', 'Pinche Supplies');\n";
    $config .= "\n";
    $config .= "// Función para obtener el tag del logo\n";
    $config .= "function getLogoTag() {\n";
    $config .= "    return '<img src=\"' . LOGO_PATH . '\" alt=\"' . LOGO_ALT_TEXT . '\" class=\"logo-image\">';\n";
    $config .= "}\n";
    $config .= "?>";
    
    if (file_put_contents('config/logo.php', $config)) {
        $cambios[] = "Creada configuración en config/logo.php";
        $archivos[] = 'config/logo.php';
    }
    
    // Crear instrucciones para incluir el CSS
    $instructions = '<!-- Incluir CSS del logo en el <head> de tus archivos -->' . "\n";
    $instructions .= '<link rel="stylesheet" href="css/logo-final.css">' . "\n\n";
    $instructions .= '<!-- O usar PHP para incluir automáticamente -->' . "\n";
    $instructions .= '<?php' . "\n";
    $instructions .= 'if (file_exists("config/logo.php")) {' . "\n";
    $instructions .= '    include_once "config/logo.php";' . "\n";
    $instructions .= '    echo "<link rel=\"stylesheet\" href=\"css/logo-final.css\">";' . "\n";
    $instructions .= '}' . "\n";
    $instructions .= '?>';
    
    file_put_contents('instrucciones-logo.txt', $instructions);
    $cambios[] = "Creadas instrucciones en instrucciones-logo.txt";
    $archivos[] = 'instrucciones-logo.txt';
}
?>