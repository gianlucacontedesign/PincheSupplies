<?php
/**
 * Script para eliminar efectos de blur del logo
 * Pinche Supplies - Eliminador de Blur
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
    
    if (!$data || $data['action'] !== 'remove_blur') {
        throw new Exception('Acción no válida');
    }

    $cambiosRealizados = [];
    
    // 1. Eliminar efectos blur del CSS principal
    $cssFile = 'css/main-rosamonkey.css';
    if (file_exists($cssFile)) {
        $css = file_get_contents($cssFile);
        $cssOriginal = $css;
        
        // Agregar reglas específicas para eliminar blur del logo
        $newLogoRules = "\n\n/* Reglas específicas para logo sin blur */\n";
        $newLogoRules .= ".logo-image {\n";
        $newLogoRules .= "    filter: none !important;\n";
        $newLogoRules .= "    backdrop-filter: none !important;\n";
        $newLogoRules .= "    -webkit-backdrop-filter: none !important;\n";
        $newLogoRules .= "    -webkit-filter: none !important;\n";
        $newLogoRules .= "    max-height: 60px !important;\n";
        $newLogoRules .= "    max-width: 200px !important;\n";
        $newLogoRules .= "    height: auto !important;\n";
        $newLogoRules .= "    width: auto !important;\n";
        $newLogoRules .= "    object-fit: contain;\n";
        $newLogoRules .= "    transition: all 0.3s ease;\n";
        $newLogoRules .= "    display: block;\n";
        $newLogoRules .= "    image-rendering: -webkit-optimize-contrast;\n";
        $newLogoRules .= "    image-rendering: crisp-edges;\n";
        $newLogoRules .= "}\n\n";
        
        $newLogoRules .= ".logo-image:hover {\n";
        $newLogoRules .= "    transform: scale(1.05);\n";
        $newLogoRules .= "    opacity: 1 !important;\n";
        $newLogoRules .= "    filter: none !important;\n";
        $newLogoRules .= "}\n\n";
        
        // Eliminar cualquier regla glass aplicada al contenedor del logo
        $newLogoRules .= ".navbar-brand,\n";
        $newLogoRules .= ".logo-section,\n";
        $newLogoRules .= ".logo-container {\n";
        $newLogoRules .= "    filter: none !important;\n";
        $newLogoRules .= "    backdrop-filter: none !important;\n";
        $newLogoRules .= "    -webkit-backdrop-filter: none !important;\n";
        $newLogoRules .= "}\n\n";
        
        // Buscar y eliminar reglas específicas de blur para logo si existen
        $css = preg_replace('/\.logo-image[^{]*{\s*[^}]*filter[^}]*}/', '', $css);
        $css = preg_replace('/\.logo-image[^{]*{\s*[^}]*backdrop-filter[^}]*}/', '', $css);
        
        // Agregar las nuevas reglas al final
        $css .= $newLogoRules;
        
        // Guardar el archivo CSS actualizado
        if (file_put_contents($cssFile, $css)) {
            $cambiosRealizados[] = "CSS actualizado: reglas de blur eliminadas";
        }
    }
    
    // 2. Verificar archivos adicionales de CSS que puedan afectar el logo
    $additionalCssFiles = [
        'css/main.css',
        'css/responsive.css'
    ];
    
    foreach ($additionalCssFiles as $file) {
        if (file_exists($file)) {
            $css = file_get_contents($file);
            $originalCss = $css;
            
            // Eliminar reglas blur para logo
            $css = preg_replace('/\.logo[^{]*{\s*[^}]*filter[^}]*}/', '', $css);
            $css = preg_replace('/\.logo[^{]*{\s*[^}]*backdrop-filter[^}]*}/', '', $css);
            
            if ($css !== $originalCss) {
                file_put_contents($file, $css);
                $cambiosRealizados[] = "Actualizado: " . basename($file);
            }
        }
    }
    
    // 3. Crear reglas adicionales de respaldo
    $backupCssFile = 'css/logo-no-blur.css';
    $backupCss = "/* Reglas específicas para eliminar blur del logo */\n";
    $backupCss .= ".logo-image,\n";
    $backupCss .= "img.logo-image,\n"; 
    $backupCss .= ".navbar-brand img,\n";
    $backupCss .= ".logo-section img {\n";
    $backupCss .= "    filter: none !important;\n";
    $backupCss .= "    backdrop-filter: none !important;\n";
    $backupCss .= "    -webkit-backdrop-filter: none !important;\n";
    $backupCss .= "    -webkit-filter: none !important;\n";
    $backupCss .= "    image-rendering: auto !important;\n";
    $backupCss .= "    image-rendering: -webkit-optimize-contrast !important;\n";
    $backupCss .= "}\n\n";
    
    $backupCss .= "/* Asegurar que contenedores del logo no tengan blur */\n";
    $backupCss .= ".navbar-brand,\n";
    $backupCss .= ".logo-section,\n";
    $backupCss .= ".header-container,\n";
    $backupCss .= ".logo-container {\n";
    $backupCss .= "    filter: none !important;\n";
    $backupCss .= "    backdrop-filter: none !important;\n";
    $backupCss .= "    -webkit-backdrop-filter: none !important;\n";
    $backupCss .= "}\n";
    
    if (file_put_contents($backupCssFile, $backupCss)) {
        $cambiosRealizados[] = "Creado archivo de respaldo: logo-no-blur.css";
    }
    
    // 4. Instrucciones para incluir el CSS de respaldo
    $instructionsFile = 'instrucciones-blur.html';
    $instructions = '<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Instrucciones - Logo Sin Blur</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 40px auto; padding: 20px; }
        .code { background: #f5f5f5; padding: 10px; border-radius: 5px; font-family: monospace; }
        .success { color: #16a34a; font-weight: bold; }
    </style>
</head>
<body>
    <h1>🎨 Logo Sin Efecto Borroso - Configuración Completa</h1>
    
    <div class="success">✅ Se ha eliminado el efecto blur del logo automáticamente.</div>
    
    <h2>📋 Si aún ves algún efecto borroso:</h2>
    
    <h3>Opción 1: Incluir CSS adicional</h3>
    <p>Agrega esta línea en el &lt;head&gt; de tus archivos PHP:</p>
    <div class="code">
        &lt;link rel="stylesheet" href="css/logo-no-blur.css"&gt;
    </div>
    
    <h3>Opción 2: Limpiar caché del navegador</h3>
    <p>Presiona <strong>Ctrl + F5</strong> (Windows) o <strong>Cmd + Shift + R</strong> (Mac) para recargar sin caché.</p>
    
    <h3>Opción 3: Verificar otras reglas CSS</h3>
    <p>Si persiste el problema, revisa si hay otras reglas CSS que puedan estar aplicando blur.</p>
    
    <h2>🔧 Cambios realizados:</h2>
    <ul>';
    
    foreach ($cambiosRealizados as $cambio) {
        $instructions .= "<li>$cambio</li>";
    }
    
    $instructions .= '
    </ul>
    
    <p><em>Los cambios se han aplicado automáticamente. Recarga tu sitio web para ver el logo sin efecto borroso.</em></p>
</body>
</html>';
    
    file_put_contents($instructionsFile, $instructions);
    $cambiosRealizados[] = "Creadas instrucciones en: instrucciones-blur.html";
    
    // Respuesta de éxito
    echo json_encode([
        'success' => true,
        'message' => 'El efecto borroso ha sido eliminado del logo. Se realizaron ' . count($cambiosRealizados) . ' cambios.',
        'cambios' => $cambiosRealizados
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>