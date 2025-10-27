<?php
/**
 * Aplicador Completo de Logo
 * Aplica images/logo.jpg en todo el sitio con configuración final
 */

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Método no permitido');
    }

    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    if (!$data || $data['action'] !== 'apply_complete_logo') {
        throw new Exception('Acción no válida');
    }

    $logoPath = $data['logo_path'] ?? 'images/logo.jpg';
    $logoWidth = $data['width'] ?? 200;
    $logoHeight = $data['height'] ?? 100;
    
    $archivosModificados = [];
    $configuraciones = [];
    
    // Verificar que el logo existe
    if (!file_exists($logoPath)) {
        throw new Exception("El archivo de logo '$logoPath' no existe. Por favor, sube el logo primero.");
    }

    // 1. Configurar CSS principal
    configurarCSSPrincipal($logoWidth, $logoHeight, $configuraciones, $archivosModificados);
    
    // 2. Actualizar todos los archivos PHP
    actualizarTodosLosPHP($logoPath, $configuraciones, $archivosModificados);
    
    // 3. Crear configuración global
    crearConfiguracionGlobal($logoPath, $logoWidth, $logoHeight, $configuraciones, $archivosModificados);
    
    // 4. Aplicar en archivos específicos que sabemos que existen
    aplicarEnArchivosEspecificos($logoPath, $configuraciones, $archivosModificados);

    echo json_encode([
        'success' => true,
        'message' => 'Logo aplicado exitosamente en todo el sitio',
        'archivos_modificados' => $archivosModificados,
        'configuraciones' => $configuraciones,
        'logo_info' => [
            'path' => $logoPath,
            'width' => $logoWidth,
            'height' => $logoHeight,
            'exists' => file_exists($logoPath),
            'size' => file_exists($logoPath) ? filesize($logoPath) : 0
        ]
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}

function configurarCSSPrincipal($width, $height, &$configuraciones, &$archivos) {
    $cssFiles = [
        'css/main-rosamonkey.css',
        'css/main.css'
    ];
    
    $logoCSS = generateLogoCSS($width, $height);
    
    foreach ($cssFiles as $cssFile) {
        if (file_exists($cssFile)) {
            $css = file_get_contents($cssFile);
            
            // Eliminar reglas anteriores del logo
            $css = preg_replace('/\/\*\s*Logo.*?\*\/.*?\.logo-image[^}]*}[^}]*}/s', '', $css);
            $css = preg_replace('/\.logo-image\s*{[^}]*}/s', '', $css);
            
            // Agregar nuevas reglas
            $css .= $logoCSS;
            
            file_put_contents($cssFile, $css);
            $configuraciones[] = "CSS actualizado: " . basename($cssFile);
            $archivos[] = $cssFile;
        }
    }
    
    // Crear CSS específico del logo
    $logoSpecificCSS = 'css/logo-aplicado.css';
    file_put_contents($logoSpecificCSS, $logoCSS);
    $configuraciones[] = "CSS específico creado: logo-aplicado.css";
    $archivos[] = $logoSpecificCSS;
}

function generateLogoCSS($width, $height) {
    return "
/* ==============================================
   LOGO FINAL CONFIGURADO - {$width}px × {$height}px
   ============================================== */

.logo-image,
img.logo-image,
.navbar-brand img,
.logo-section img {
    max-width: {$width}px !important;
    max-height: {$height}px !important;
    width: auto !important;
    height: auto !important;
    object-fit: contain !important;
    display: block;
    margin: 0 auto;
    
    /* Eliminar efectos blur */
    filter: none !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    -webkit-filter: none !important;
    
    /* Mejorar nitidez */
    image-rendering: auto !important;
    image-rendering: -webkit-optimize-contrast !important;
    image-rendering: crisp-edges;
    
    /* Transición suave */
    transition: transform 0.3s ease, opacity 0.3s ease;
}

.logo-image:hover,
img.logo-image:hover {
    transform: scale(1.05);
    opacity: 0.9;
    filter: none !important;
}

/* Contenedores del logo sin efectos */
.navbar-brand,
.logo-section,
.logo-container,
.header-container {
    filter: none !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
}

/* Responsivo */
@media (max-width: 768px) {
    .logo-image,
    img.logo-image {
        max-width: " . ($width * 0.8) . "px !important;
        max-height: " . ($height * 0.8) . "px !important;
    }
}

@media (max-width: 480px) {
    .logo-image,
    img.logo-image {
        max-width: " . ($width * 0.6) . "px !important;
        max-height: " . ($height * 0.6) . "px !important;
    }
}

/* Asegurar que el logo siempre se vea bien */
.logo-image,
img.logo-image {
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
}

";
}

function actualizarTodosLosPHP($logoPath, &$configuraciones, &$archivos) {
    // Buscar todos los archivos PHP en el directorio raíz
    $phpFiles = glob('*.php');
    
    // Agregar archivos en subdirectorios importantes
    $additionalFiles = [
        'includes/header.php',
        'includes/footer.php',
        'includes/navbar.php',
        'admin/index.php'
    ];
    
    foreach ($additionalFiles as $file) {
        if (file_exists($file)) {
            $phpFiles[] = $file;
        }
    }
    
    $logoTag = '<img src="' . $logoPath . '" alt="Pinche Supplies" class="logo-image">';
    
    $reemplazos = [
        // Texto que debe convertirse en logo
        '<h1>🎨 PINCHE SUPPLIES</h1>' => $logoTag,
        '<h1>Pinche <span>Supplies</span></h1>' => $logoTag,
        '<h1><i class="fas fa-tools"></i> PINCHE SUPPLIES</h1>' => $logoTag,
        '<h1>PINCHE SUPPLIES</h1>' => $logoTag,
        '<h1 class="mb-0">PINCHE SUPPLIES</h1>' => $logoTag,
        
        // En navbar
        '<i class="fas fa-tools text-danger"></i> PINCHE SUPPLIES' => $logoTag,
        'PINCHE SUPPLIES' => $logoTag,
        
        // Variaciones
        '<i class="fas fa-tools"></i> PINCHE SUPPLIES' => $logoTag,
        'Pinche Supplies' => $logoTag
    ];
    
    foreach ($phpFiles as $file) {
        if (file_exists($file)) {
            $content = file_get_contents($file);
            $originalContent = $content;
            
            // Aplicar reemplazos
            foreach ($reemplazos as $buscar => $reemplazar) {
                $content = str_replace($buscar, $reemplazar, $content);
            }
            
            // Actualizar logos existentes que puedan tener rutas incorrectas
            $content = preg_replace(
                '/<img[^>]*class="logo-image"[^>]*>/',
                $logoTag,
                $content
            );
            
            // Si hubo cambios, guardar
            if ($content !== $originalContent) {
                file_put_contents($file, $content);
                $configuraciones[] = "Logo aplicado en: " . basename($file);
                $archivos[] = $file;
            }
        }
    }
}

function crearConfiguracionGlobal($logoPath, $width, $height, &$configuraciones, &$archivos) {
    // Asegurar que existe el directorio config
    if (!is_dir('config')) {
        mkdir('config', 0755, true);
    }
    
    // Crear archivo de configuración PHP
    $configContent = "<?php
/**
 * Configuración Global del Logo
 * Generado automáticamente
 */

// Configuración del logo
define('LOGO_PATH', '$logoPath');
define('LOGO_WIDTH', $width);
define('LOGO_HEIGHT', $height);
define('LOGO_ALT_TEXT', 'Pinche Supplies');

// Función para obtener el tag HTML del logo
function getLogoHTML(\$class = 'logo-image') {
    return '<img src=\"' . LOGO_PATH . '\" alt=\"' . LOGO_ALT_TEXT . '\" class=\"' . \$class . '\">';
}

// Función para verificar si el logo existe
function logoExists() {
    return file_exists(LOGO_PATH);
}

// CSS inline del logo (para usar en emergencias)
function getLogoInlineCSS() {
    return 'max-width: ' . LOGO_WIDTH . 'px; max-height: ' . LOGO_HEIGHT . 'px; width: auto; height: auto; object-fit: contain; filter: none;';
}
?>";

    file_put_contents('config/logo-config.php', $configContent);
    $configuraciones[] = "Configuración global creada: config/logo-config.php";
    $archivos[] = 'config/logo-config.php';
    
    // Crear archivo de instrucciones
    $instructions = "
LOGO CONFIGURADO EXITOSAMENTE
=============================

📁 Archivo del logo: $logoPath
📏 Dimensiones: {$width}px × {$height}px
🎨 Clase CSS: .logo-image

PARA DESARROLLADORES:
====================

1. Incluir CSS del logo:
   <link rel=\"stylesheet\" href=\"css/logo-aplicado.css\">

2. Usar configuración PHP:
   <?php include_once 'config/logo-config.php'; ?>
   <?php echo getLogoHTML(); ?>

3. HTML directo:
   <img src=\"$logoPath\" alt=\"Pinche Supplies\" class=\"logo-image\">

ARCHIVOS MODIFICADOS:
===================
";

    foreach ($archivos as $archivo) {
        $instructions .= "• $archivo\n";
    }
    
    file_put_contents('LOGO-README.txt', $instructions);
    $configuraciones[] = "Instrucciones creadas: LOGO-README.txt";
    $archivos[] = 'LOGO-README.txt';
}

function aplicarEnArchivosEspecificos($logoPath, &$configuraciones, &$archivos) {
    // Archivos específicos que sabemos que deben tener el logo
    $archivosEspecificos = [
        'index.php' => [
            'buscar' => ['<h1>', '</h1>'],
            'contexto' => 'página principal'
        ],
        'includes/header.php' => [
            'buscar' => ['navbar-brand', 'PINCHE SUPPLIES'],
            'contexto' => 'header del sitio'
        ],
        'contacto.php' => [
            'buscar' => ['<h1>', 'PINCHE SUPPLIES'],
            'contexto' => 'página de contacto'
        ]
    ];
    
    $logoTag = '<img src="' . $logoPath . '" alt="Pinche Supplies" class="logo-image">';
    
    foreach ($archivosEspecificos as $archivo => $info) {
        if (file_exists($archivo)) {
            $content = file_get_contents($archivo);
            $modified = false;
            
            // Buscar patrones específicos y reemplazar
            if (strpos($content, 'PINCHE SUPPLIES') !== false && strpos($content, 'logo-image') === false) {
                $content = preg_replace(
                    '/<h1[^>]*>.*?PINCHE SUPPLIES.*?<\/h1>/i',
                    $logoTag,
                    $content
                );
                $modified = true;
            }
            
            if ($modified) {
                file_put_contents($archivo, $content);
                $configuraciones[] = "Logo específico aplicado en: " . $info['contexto'];
                $archivos[] = $archivo;
            }
        }
    }
}
?>