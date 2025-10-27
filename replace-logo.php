<?php
/**
 * 🔄 Script para reemplazar texto del logo con imagen en todos los archivos
 * Ejecutar después de procesar la imagen del logo
 */

function updateLogoInFiles($logoPath = 'assets/images/logo.webp') {
    // Lista de archivos que contienen el logo
    $files = [
        'index.php',
        'productos.php',
        'producto.php',
        'carrito.php',
        'checkout.php',
        'servicios.php',
        'sobre-nosotros.php',
        'profile.php',
        'login.php',
        'register.php'
    ];
    
    // Patrones a buscar y reemplazar
    $patterns = [
        // Patrón 1: Título con emoji
        [
            'search' => '<h1>🎨 PINCHE SUPPLIES</h1>',
            'replace' => '<img src="' . $logoPath . '" alt="Pinche Supplies" class="logo-image">'
        ],
        // Patrón 2: Título simple
        [
            'search' => '<h1>Pinche <span>Supplies</span></h1>',
            'replace' => '<img src="' . $logoPath . '" alt="Pinche Supplies" class="logo-image">'
        ],
        // Patrón 3: Con ícono
        [
            'search' => '<h1><i class="fas fa-tools"></i> PINCHE SUPPLIES</h1>',
            'replace' => '<img src="' . $logoPath . '" alt="Pinche Supplies" class="logo-image">'
        ]
    ];
    
    $updatedFiles = [];
    $errors = [];
    
    foreach ($files as $file) {
        if (!file_exists($file)) {
            continue;
        }
        
        try {
            $content = file_get_contents($file);
            $originalContent = $content;
            $changed = false;
            
            foreach ($patterns as $pattern) {
                if (strpos($content, $pattern['search']) !== false) {
                    $content = str_replace($pattern['search'], $pattern['replace'], $content);
                    $changed = true;
                    echo "✅ Reemplazado en $file: {$pattern['search']}\n";
                }
            }
            
            if ($changed) {
                file_put_contents($file, $content);
                $updatedFiles[] = $file;
                echo "💾 Guardado: $file\n";
            }
            
        } catch (Exception $e) {
            $errors[] = "Error en $file: " . $e->getMessage();
            echo "❌ Error en $file: " . $e->getMessage() . "\n";
        }
    }
    
    return [
        'updated_files' => $updatedFiles,
        'errors' => $errors
    ];
}

function addLogoStyles() {
    $cssFile = 'assets/css/main-rosamonkey.css';
    
    if (!file_exists($cssFile)) {
        echo "❌ Archivo CSS no encontrado: $cssFile\n";
        return false;
    }
    
    $logoStyles = "
/* 🎨 Logo Styles - Agregado automáticamente */
.logo-section {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
}

.logo-image {
    max-width: 280px;
    max-height: 100px;
    height: auto;
    width: auto;
    object-fit: contain;
    transition: transform 0.3s ease;
}

.logo-image:hover {
    transform: scale(1.05);
}

@media (max-width: 768px) {
    .logo-image {
        max-width: 200px;
        max-height: 70px;
    }
}

@media (max-width: 480px) {
    .logo-image {
        max-width: 160px;
        max-height: 60px;
    }
    
    .logo-section {
        align-items: center;
        text-align: center;
    }
}
";
    
    $currentCSS = file_get_contents($cssFile);
    
    // Verificar si ya están los estilos
    if (strpos($currentCSS, '.logo-image') === false) {
        $newCSS = $currentCSS . "\n" . $logoStyles;
        file_put_contents($cssFile, $newCSS);
        echo "✅ Estilos del logo agregados a $cssFile\n";
        return true;
    } else {
        echo "ℹ️  Los estilos del logo ya existen en $cssFile\n";
        return true;
    }
}

function processFullLogoReplacement($sourceImagePath) {
    echo "🚀 Iniciando reemplazo completo del logo...\n";
    echo "=".str_repeat("=", 50)."\n";
    
    // Paso 1: Procesar imagen
    echo "1️⃣ Procesando imagen...\n";
    require_once 'resize-logo.php';
    $processedLogo = processLogo($sourceImagePath);
    
    if (!$processedLogo) {
        echo "❌ Error procesando la imagen. Abortando.\n";
        return false;
    }
    
    // Paso 2: Agregar estilos CSS
    echo "\n2️⃣ Agregando estilos CSS...\n";
    addLogoStyles();
    
    // Paso 3: Reemplazar en archivos
    echo "\n3️⃣ Actualizando archivos HTML...\n";
    $result = updateLogoInFiles('assets/images/logo.webp');
    
    echo "\n=".str_repeat("=", 50)."\n";
    echo "🎉 ¡Reemplazo de logo completado!\n";
    echo "📁 Archivos actualizados: " . count($result['updated_files']) . "\n";
    
    if (!empty($result['updated_files'])) {
        echo "✅ Archivos modificados:\n";
        foreach ($result['updated_files'] as $file) {
            echo "   - $file\n";
        }
    }
    
    if (!empty($result['errors'])) {
        echo "⚠️  Errores encontrados:\n";
        foreach ($result['errors'] as $error) {
            echo "   - $error\n";
        }
    }
    
    echo "\n🌐 ¡Tu logo ya está instalado! Recarga el sitio web para verlo.\n";
    
    return true;
}

// Si se ejecuta directamente
if (isset($argv[1])) {
    $sourceImage = $argv[1];
    processFullLogoReplacement($sourceImage);
}

// Función para usar desde web
if (isset($_GET['action']) && $_GET['action'] === 'replace_logo') {
    if (file_exists('assets/images/logo.webp')) {
        echo "<h1>🔄 Aplicando logo a todo el sitio...</h1>";
        echo "<pre>";
        $result = updateLogoInFiles('assets/images/logo.webp');
        addLogoStyles();
        echo "</pre>";
        echo "<h2>✅ ¡Completado!</h2>";
        echo "<a href='index.php'>Ver sitio web</a>";
    } else {
        echo "<h1>❌ Error</h1>";
        echo "<p>No se encontró el logo procesado. Primero debes subir y procesar la imagen.</p>";
    }
}
?>