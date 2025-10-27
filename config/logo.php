<?php
// Configuración del logo - Generada automáticamente
define('LOGO_PATH', 'images/logo.jpg');
define('LOGO_WIDTH', 200);
define('LOGO_HEIGHT', 100);
define('LOGO_ALT_TEXT', 'Pinche Supplies');

// Función para obtener el tag del logo
function getLogoTag() {
    return '<img src="' . LOGO_PATH . '" alt="' . LOGO_ALT_TEXT . '" class="logo-image">';
}
?>