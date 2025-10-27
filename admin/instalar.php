<?php
/**
 * SCRIPT DE INSTALACIÓN OPCIONAL
 * Prepara el panel admin para uso óptimo
 */

echo "🚀 INSTALADOR DEL PANEL ADMIN - PINCHE SUPPLIES\n";
echo "==============================================\n\n";

$steps = [];
$errors = [];

// Paso 1: Verificar permisos de directorios
echo "📁 Paso 1: Verificando permisos de directorios...\n";

$directories = [
    'uploads' => 'Subida de archivos',
    'uploads/productos' => 'Imágenes de productos', 
    'backups' => 'Backups de base de datos',
    'logs' => 'Logs del sistema',
    'config' => 'Archivos de configuración'
];

foreach ($directories as $dir => $description) {
    if (!is_dir($dir)) {
        if (mkdir($dir, 0777, true)) {
            echo "   ✅ Creado: $dir ($description)\n";
            $steps[] = "Directorio $dir creado";
        } else {
            echo "   ❌ Error creando: $dir\n";
            $errors[] = "No se pudo crear directorio $dir";
        }
    } else {
        if (is_writable($dir)) {
            echo "   ✅ Verificado: $dir ($description)\n";
            $steps[] = "Directorio $dir verificado";
        } else {
            echo "   ⚠️  Sin permisos de escritura: $dir\n";
            $errors[] = "Sin permisos de escritura en $dir";
        }
    }
}

// Paso 2: Crear archivos de configuración base
echo "\n⚙️ Paso 2: Creando configuración base...\n";

$configFile = 'config/configuracion.json';
if (!file_exists($configFile)) {
    $defaultConfig = [
        'nombre_sitio' => 'Pinche Supplies',
        'email_contacto' => 'admin@pinchesupplies.com',
        'telefono_contacto' => '',
        'direccion' => '',
        'moneda' => 'USD',
        'zona_horaria' => 'America/Mexico_City',
        'productos_por_pagina' => 12,
        'permitir_stock_negativo' => false,
        'notificar_stock_bajo' => true,
        'stock_minimo_alerta' => 5,
        'version_panel' => '1.0.0',
        'fecha_instalacion' => date('Y-m-d H:i:s')
    ];
    
    if (file_put_contents($configFile, json_encode($defaultConfig, JSON_PRETTY_PRINT))) {
        echo "   ✅ Configuración base creada\n";
        $steps[] = "Configuración base instalada";
    } else {
        echo "   ❌ Error creando configuración\n";
        $errors[] = "No se pudo crear configuración base";
    }
} else {
    echo "   ✅ Configuración existente verificada\n";
    $steps[] = "Configuración existente verificada";
}

// Paso 3: Verificar conexión a base de datos
echo "\n🔌 Paso 3: Verificando conexión a base de datos...\n";

try {
    require_once 'includes/database.php';
    $db = getDB();
    
    // Probar consulta simple
    $stmt = $db->query("SELECT 1");
    $stmt->fetch();
    
    echo "   ✅ Conexión a base de datos exitosa\n";
    $steps[] = "Conexión a BD verificada";
    
    // Verificar tablas principales
    $tablas = ['categorias', 'productos', 'pedidos'];
    foreach ($tablas as $tabla) {
        try {
            $stmt = $db->query("SELECT COUNT(*) FROM $tabla");
            $count = $stmt->fetch()[0];
            echo "   ✅ Tabla '$tabla': $count registros\n";
        } catch (Exception $e) {
            echo "   ⚠️  Tabla '$tabla': No existe o error\n";
        }
    }
    
} catch (Exception $e) {
    echo "   ❌ Error de conexión: " . $e->getMessage() . "\n";
    $errors[] = "Error de conexión a base de datos";
}

// Paso 4: Verificar extensiones PHP
echo "\n🐘 Paso 4: Verificando extensiones PHP...\n";

$extensiones = [
    'pdo' => 'Conexión a base de datos',
    'pdo_mysql' => 'Driver MySQL',
    'gd' => 'Procesamiento de imágenes',
    'json' => 'Manejo de JSON',
    'session' => 'Manejo de sesiones',
    'fileinfo' => 'Información de archivos'
];

foreach ($extensiones as $ext => $description) {
    if (extension_loaded($ext)) {
        echo "   ✅ $ext: $description\n";
        $steps[] = "Extensión $ext disponible";
    } else {
        echo "   ❌ $ext: $description (FALTANTE)\n";
        $errors[] = "Extensión PHP $ext no disponible";
    }
}

// Paso 5: Crear archivo de logs inicial
echo "\n📋 Paso 5: Configurando sistema de logs...\n";

$logFile = 'logs/activity.log';
$logContent = "[" . date('Y-m-d H:i:s') . "] INSTALACIÓN: Panel admin instalado exitosamente\n";

if (file_put_contents($logFile, $logContent)) {
    echo "   ✅ Sistema de logs configurado\n";
    $steps[] = "Sistema de logs iniciado";
} else {
    echo "   ❌ Error configurando logs\n";
    $errors[] = "No se pudo configurar sistema de logs";
}

// Paso 6: Verificar configuración de seguridad
echo "\n🔒 Paso 6: Verificando configuración de seguridad...\n";

if (file_exists('.htaccess')) {
    echo "   ✅ Archivo .htaccess presente\n";
    $steps[] = "Configuración de seguridad presente";
} else {
    echo "   ⚠️  Archivo .htaccess no encontrado\n";
    $errors[] = "Sin configuración de seguridad Apache";
}

// Verificar configuración de sesiones
if (ini_get('session.cookie_httponly')) {
    echo "   ✅ Cookies HTTP-only habilitadas\n";
} else {
    echo "   ⚠️  Cookies HTTP-only no configuradas\n";
}

// Paso 7: Crear .gitignore si no existe
echo "\n📝 Paso 7: Configurando control de versiones...\n";

$gitignoreContent = "# Panel Admin - Archivos a ignorar
config/configuracion.json
logs/*.log
backups/*.sql
uploads/*
!uploads/.gitkeep
!uploads/productos/.gitkeep
*.tmp
.DS_Store
Thumbs.db
";

if (!file_exists('.gitignore')) {
    if (file_put_contents('.gitignore', $gitignoreContent)) {
        echo "   ✅ Archivo .gitignore creado\n";
        $steps[] = ".gitignore configurado";
    }
} else {
    echo "   ✅ Archivo .gitignore existente\n";
}

// Resumen final
echo "\n" . str_repeat("=", 50) . "\n";
echo "📊 RESUMEN DE INSTALACIÓN\n";
echo str_repeat("=", 50) . "\n";

echo "\n✅ PASOS COMPLETADOS (" . count($steps) . "):\n";
foreach ($steps as $step) {
    echo "   • $step\n";
}

if (!empty($errors)) {
    echo "\n⚠️ PROBLEMAS ENCONTRADOS (" . count($errors) . "):\n";
    foreach ($errors as $error) {
        echo "   • $error\n";
    }
    
    echo "\n🔧 RECOMENDACIONES:\n";
    echo "   1. Verificar permisos de archivos y directorios\n";
    echo "   2. Instalar extensiones PHP faltantes\n";
    echo "   3. Configurar servidor web correctamente\n";
    echo "   4. Verificar configuración de Docker\n";
} else {
    echo "\n🎉 ¡INSTALACIÓN PERFECTA!\n";
    echo "   No se encontraron problemas.\n";
}

echo "\n🚀 PRÓXIMOS PASOS:\n";
echo "   1. Acceder al panel: http://localhost/admin-new/\n";
echo "   2. Login: admin / password\n";
echo "   3. Cambiar contraseña por defecto\n";
echo "   4. Configurar parámetros en configuracion.php\n";
echo "   5. ¡Comenzar a gestionar tu tienda!\n";

echo "\n📚 DOCUMENTACIÓN:\n";
echo "   • README completo: PANEL-COMPLETO-README.md\n";
echo "   • Guía rápida: INICIO-INMEDIATO.md\n";
echo "   • Estado final: ESTADO-FINAL.md\n";

echo "\n" . str_repeat("=", 50) . "\n";
echo "Panel Admin para Pinche Supplies - Instalación completada\n";
echo "Desarrollado para resolver el problema de categorías automáticas\n";
echo str_repeat("=", 50) . "\n";
?>